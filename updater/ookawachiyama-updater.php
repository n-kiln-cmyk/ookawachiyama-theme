<?php
/**
 * Plugin Name: 大川内山テーマ 自動更新
 * Description: GitHub の配布ファイルを確認し、テーマ「ookawachiyama」のフォルダだけを更新する。表示が壊れたら前の版に自動で戻す。
 * Version: 1.0.0
 *
 * 置き場所: wp-content/mu-plugins/
 * 止め方:   このファイルを消す（またはファイル名の先頭に _ を付けて拡張子を .txt にする）
 *
 * 触る場所は次の2つだけ。このファイル自身は GitHub からは書き換わらない。
 *   wp-content/themes/ookawachiyama/
 *   wp-content/upgrade/ookawachiyama-*（作業用と控え）
 */
if (!defined('ABSPATH')) exit;

final class OK_Theme_Updater {
	const THEME  = 'ookawachiyama';
	const SOURCE = 'https://raw.githubusercontent.com/n-kiln-cmyk/ookawachiyama-theme/main/dist/'; // 配布元は固定
	const HOOK   = 'ok_theme_update';
	const LOG    = 'ok_theme_update_log';
	const BAD    = 'ok_theme_update_bad';
	const MAX    = 20971520; // 20MB
	const EXT    = ['php', 'css', 'js', 'json', 'svg', 'jpg', 'jpeg', 'png', 'webp', 'txt', 'md'];
	const NEED   = ['style.css', 'functions.php', 'index.php', 'header.php', 'footer.php', 'front-page.php'];

	static function boot() {
		add_filter('cron_schedules', function ($s) { $s['ok_5min'] = ['interval' => 300, 'display' => '5分ごと']; return $s; });
		add_action('init', function () { if (!wp_next_scheduled(self::HOOK)) wp_schedule_event(time() + 60, 'ok_5min', self::HOOK); });
		add_action(self::HOOK, [__CLASS__, 'run']);
		// 反映されたかを外から確かめるための目印（版の番号だけ）
		add_action('wp_head', function () { echo "\n<meta name=\"ok-theme\" content=\"" . esc_attr(wp_get_theme(self::THEME)->get('Version')) . "\">\n"; });
	}

	static function run() {
		$cur = self::version();
		$res = wp_remote_get(self::SOURCE . 'release.json', ['timeout' => 15, 'redirection' => 0]);
		if (is_wp_error($res) || 200 !== wp_remote_retrieve_response_code($res)) return;
		$rel = json_decode(wp_remote_retrieve_body($res), true);
		$ver = is_array($rel) ? (string) ($rel['version'] ?? '') : '';
		$sha = is_array($rel) ? strtolower((string) ($rel['sha256'] ?? '')) : '';
		if (!preg_match('/^\d+\.\d+\.\d+$/', $ver) || !preg_match('/^[0-9a-f]{64}$/', $sha)) return;
		if (!version_compare($ver, $cur, '>') || get_option(self::BAD) === $sha) return;

		// 同時に2つ走らせない（10分で解除）
		$lock = (int) get_option('ok_theme_update_lock');
		if ($lock && $lock > time() - 600) return;
		if ($lock) delete_option('ok_theme_update_lock');
		if (!add_option('ok_theme_update_lock', time(), '', false)) return;
		try {
			self::apply($cur, $ver, $sha);
		} catch (\Throwable $e) {
			self::log("$ver 失敗: " . $e->getMessage());
		} finally {
			delete_option('ok_theme_update_lock');
		}
	}

	private static function apply($cur, $ver, $sha) {
		if (get_stylesheet() !== self::THEME) throw new \RuntimeException('使用中のテーマが違う');
		$live = get_theme_root(self::THEME) . '/' . self::THEME;
		$root = WP_CONTENT_DIR . '/upgrade';
		if (is_link($live) || is_link($root)) throw new \RuntimeException('フォルダがリンクになっている');
		if (!is_dir($root) && !wp_mkdir_p($root)) throw new \RuntimeException('作業フォルダを作れない');
		$zip = "$root/ookawachiyama-new.zip"; $new = "$root/ookawachiyama-new"; $old = "$root/ookawachiyama-prev";

		$res = wp_remote_get(self::SOURCE . self::THEME . "-$ver.zip", ['timeout' => 60, 'redirection' => 0, 'limit_response_size' => self::MAX + 1]);
		if (is_wp_error($res)) throw new \RuntimeException($res->get_error_message());
		$body = wp_remote_retrieve_body($res);
		if (200 !== wp_remote_retrieve_response_code($res) || strlen($body) > self::MAX) throw new \RuntimeException('取得できない');
		if (!hash_equals($sha, hash('sha256', $body))) throw new \RuntimeException('ファイルが一致しない');

		self::rm($new); @unlink($zip);
		if (false === file_put_contents($zip, $body)) throw new \RuntimeException('保存できない');
		try {
			self::extract($zip, $new);
			self::check($new, $ver);
		} catch (\Throwable $e) {
			self::rm($new); @unlink($zip); update_option(self::BAD, $sha, false);
			throw $e;
		}
		@unlink($zip);

		// 更新前から表示が落ちているときは、更新のせいか判断できないので見送る
		if (!self::healthy($cur)) { self::rm($new); throw new \RuntimeException('更新前の表示を確認できないため見送り'); }

		self::rm($old);
		if (!rename($live, $old)) { self::rm($new); throw new \RuntimeException('控えを取れない'); }
		if (!rename($new, $live)) { rename($old, $live); throw new \RuntimeException('入れ替えできない'); }
		self::flush($live);
		// 古いPHPのキャッシュで「正常」と誤判定しないよう、切り替わるまで待ってから確かめる
		sleep(min(60, max(2, (int) ini_get('opcache.revalidate_freq'))) + 2);
		if (self::healthy($ver)) { self::log("$cur → $ver 更新"); return; }

		// 表示が壊れた → 前の版に戻す
		update_option(self::BAD, $sha, false);
		self::rm($new);
		if (!rename($live, $new) || !rename($old, $live)) throw new \RuntimeException('自動で戻せなかった');
		self::flush($live); self::rm($new);
		throw new \RuntimeException("表示を確認できず $cur に戻した");
	}

	/** zip を1件ずつ調べて取り出す。テーマのフォルダの外を指すものが1つでもあれば全体を拒否 */
	private static function extract($file, $to) {
		$z = new \ZipArchive();
		if (true !== $z->open($file)) throw new \RuntimeException('zipを開けない');
		try {
			$total = 0; $files = [];
			for ($i = 0; $i < $z->numFiles; $i++) {
				$st = $z->statIndex($i); $n = (string) $st['name'];
				if (0 !== strpos($n, self::THEME . '/') || false !== strpos($n, '\\') || preg_match('#(^|/)\.|//|[\x00-\x1f:]#', $n)) throw new \RuntimeException("許可していない場所: $n");
				$attr = 0; $os = 0;
				if ($z->getExternalAttributesIndex($i, $os, $attr) && 0120000 === (($attr >> 16) & 0170000)) throw new \RuntimeException("リンクは不可: $n");
				if ('/' === substr($n, -1)) continue;
				if (!in_array(strtolower(pathinfo($n, PATHINFO_EXTENSION)), self::EXT, true)) throw new \RuntimeException("許可していない種類: $n");
				if (($total += $st['size']) > self::MAX * 3) throw new \RuntimeException('大きすぎる');
				$files[$i] = substr($n, strlen(self::THEME) + 1);
			}
			foreach ($files as $i => $rel) {
				$path = "$to/$rel"; $data = $z->getFromIndex($i);
				if (false === $data || !wp_mkdir_p(dirname($path)) || strlen($data) !== file_put_contents($path, $data)) throw new \RuntimeException("取り出せない: $rel");
				chmod($path, 0644);
			}
		} finally { $z->close(); }
	}

	private static function check($dir, $ver) {
		foreach (self::NEED as $f) if (!is_file("$dir/$f")) throw new \RuntimeException("必要なファイルがない: $f");
		$h = get_file_data("$dir/style.css", ['v' => 'Version', 'n' => 'Theme Name']);
		if ($h['v'] !== $ver) throw new \RuntimeException('版の番号が合わない');
		foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)) as $f) {
			if ('php' !== strtolower($f->getExtension())) continue;
			try { token_get_all(file_get_contents($f->getPathname()), TOKEN_PARSE); }
			catch (\ParseError $e) { throw new \RuntimeException('文法エラー: ' . $f->getFilename() . ' ' . $e->getLine() . '行'); }
		}
	}

	/** トップ・窯元一覧・年中行事・お知らせが、最後まで正しい版で表示されるか */
	private static function healthy($ver) {
		$urls = [home_url('/')];
		foreach (['pottery', 'annual-events', 'news'] as $t) if ($u = get_post_type_archive_link($t)) $urls[] = $u;
		foreach ($urls as $u) {
			$ok = false;
			for ($i = 0; $i < 3 && !$ok; $i++) {
				if ($i) sleep(3);
				$r = wp_remote_get(add_query_arg('okcheck', wp_rand(), $u), ['timeout' => 20]);
				if (is_wp_error($r) || 200 !== wp_remote_retrieve_response_code($r)) continue;
				$b = wp_remote_retrieve_body($r);
				$ok = false !== strpos($b, 'name="ok-theme" content="' . $ver . '"') && false !== stripos($b, '</html>');
			}
			if (!$ok) return false;
		}
		return true;
	}

	private static function version() {
		$h = get_file_data(get_theme_root(self::THEME) . '/' . self::THEME . '/style.css', ['v' => 'Version']);
		return $h['v'] ?: '0.0.0';
	}

	private static function flush($dir) {
		clearstatcache();
		if (function_exists('opcache_invalidate')) foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)) as $f) {
			if ('php' === $f->getExtension()) @opcache_invalidate($f->getPathname(), true);
		}
		wp_clean_themes_cache();
	}

	/** 消せるのは upgrade/ の中の自分の作業フォルダだけ */
	private static function rm($dir) {
		if (!in_array($dir, [WP_CONTENT_DIR . '/upgrade/ookawachiyama-new', WP_CONTENT_DIR . '/upgrade/ookawachiyama-prev'], true) || is_link($dir) || !is_dir($dir)) return;
		foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST) as $f) {
			($f->isDir() && !$f->isLink()) ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
		}
		@rmdir($dir);
	}

	private static function log($m) {
		$l = (array) get_option(self::LOG, []);
		array_unshift($l, wp_date('Y-m-d H:i') . ' ' . $m);
		update_option(self::LOG, array_slice($l, 0, 30), false);
	}
}
OK_Theme_Updater::boot();
