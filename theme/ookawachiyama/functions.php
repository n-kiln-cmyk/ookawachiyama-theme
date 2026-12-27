<?php
/** Ookawachiyama theme */
add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form','gallery','caption','style','script']);
	register_nav_menus(['global' => 'グローバル（ハンバーガー内・フッター）']);
});

add_action('wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get('Version');
	wp_enqueue_style('ookawachiyama', get_stylesheet_uri(), [], $v);
	wp_enqueue_script('ookawachiyama', get_theme_file_uri('assets/site.js'), [], $v, true);
});

// ACF のフィールド定義をテーマ内 acf-json で管理（管理画面で編集すると自動で書き戻される）
add_filter('acf/settings/save_json', fn() => get_stylesheet_directory() . '/acf-json');
add_filter('acf/settings/load_json', function ($paths) { $paths[] = get_stylesheet_directory() . '/acf-json'; return $paths; });

// 窯元一覧：全件・読み仮名のあいうえお順
add_action('pre_get_posts', function ($q) {
	if (is_admin() || !$q->is_main_query() || !$q->is_post_type_archive('pottery')) return;
	$q->set('posts_per_page', -1);
	$q->set('meta_key', 'kana');
	$q->set('orderby', 'meta_value');
	$q->set('order', 'ASC');
	$q->set('meta_query', [['relation' => 'OR',
		['key' => 'status', 'value' => '非公開', 'compare' => '!='],
		['key' => 'status', 'compare' => 'NOT EXISTS']]]);
});

// ACF 未有効でも落ちないための取得ヘルパー
function ok_field($name, $id = null) {
	return function_exists('get_field') ? get_field($name, $id) : get_post_meta($id ?: get_the_ID(), $name, true);
}

add_filter('body_class', function ($c) { if (is_front_page()) $c[] = 'is-front'; return $c; });

// 管理画面の窯元一覧に「読み」列
add_filter('manage_pottery_posts_columns', fn($c) => array_slice($c, 0, 2) + ['kana' => '読み'] + $c);
add_action('manage_pottery_posts_custom_column', function ($col, $id) { if ($col === 'kana') echo esc_html(get_post_meta($id, 'kana', true)); }, 10, 2);

// 展示場住所に〒と市名を付ける（乙→848-0025、丙→848-0026）
function ok_full_address($a) {
	if (!$a) return '';
	$zip = strpos($a, '丙') !== false ? '848-0026' : '848-0025';
	return '〒' . $zip . ' 佐賀県伊万里市' . $a;
}
// 地図リンク：緯度経度があればそれを優先
function ok_map_url($id) {
	$lat = ok_field('lat', $id); $lng = ok_field('lng', $id);
	$q = ($lat && $lng) ? $lat . ',' . $lng : ok_full_address(ok_field('showroom_address', $id));
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($q);
}

// トップページの値（未入力なら既定文）
function ok_front($name, $default = '') {
	$id = (int) get_option('page_on_front');
	$v = $id ? ok_field($name, $id) : '';
	return ($v === '' || $v === null || $v === false) ? $default : $v;
}

// 外国語表示：Google 翻訳のページ翻訳（公開サイトでのみ動く）
function ok_en_url($lang = 'en') {
	$host = parse_url(home_url(), PHP_URL_HOST);
	$path = isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '/';
	return 'https://' . str_replace('.', '-', str_replace('-', '--', $host)) . '.translate.goog' . $path . '?_x_tr_sl=ja&_x_tr_tl=' . $lang . '&_x_tr_hl=' . $lang;
}

// 年中行事：開催日でこれからの順に（終了日が今日以降）
function ok_upcoming_events($n = 4) {
	$today = current_time('Ymd');
	$q = new WP_Query(['post_type' => 'annual-events', 'post_status' => 'publish', 'posts_per_page' => $n, 'meta_key' => 'start_date', 'orderby' => 'meta_value', 'order' => 'ASC',
		'meta_query' => [['key' => 'end_date', 'value' => $today, 'compare' => '>=', 'type' => 'NUMERIC']]]);
	$posts = $q->posts;
	if (count($posts) < $n) { // 今年の分が終わった行事も、開始月順で後ろに並べる
		$rest = get_posts(['post_type' => 'annual-events', 'post_status' => 'publish', 'numberposts' => $n, 'meta_query' => [['key' => 'start_date', 'value' => '', 'compare' => '!=']], 'exclude' => wp_list_pluck($posts, 'ID'), 'meta_key' => 'start_date', 'orderby' => 'meta_value', 'order' => 'ASC']);
		$posts = array_slice(array_merge($posts, $rest), 0, $n);
	}
	return $posts;
}
function ok_event_link($id) { return ok_field('external_url', $id) ?: get_permalink($id); }
function ok_event_dates($id) {
	$s = ok_field('start_date', $id); $e = ok_field('end_date', $id);
	if (!$s) return (string) ok_field('usual_period', $id);
	$w = ['日','月','火','水','木','金','土'];
	$fmt = function ($d, $withYear) use ($w) { $t = strtotime($d); return ($withYear ? date('Y年', $t) : '') . date('n月j日', $t) . '（' . $w[date('w', $t)] . '）'; };
	if (!$e || $e === $s) return $fmt($s, true);
	return $fmt($s, true) . '〜' . $fmt($e, substr($s, 0, 4) !== substr($e, 0, 4));
}
// 行事カード：広報フォーマット or 画像
function ok_event_visual($id, $size = 'large') {
	$img = get_the_post_thumbnail_url($id, $size);
	if (ok_field('card_style', $id) === 'format' && ok_field('format_title', $id)) {
		return '<div class="fmt" style="background:' . esc_attr(ok_field('format_bg', $id) ?: '#eee') . '">'
			. ($img ? '<img class="fmt-ph" src="' . esc_url($img) . '" alt="">' : '')
			. '<img class="fmt-ttl" src="' . esc_url(ok_field('format_title', $id)) . '" alt="' . esc_attr(get_the_title($id)) . '"></div>';
	}
	return $img ? '<img class="ev-img" src="' . esc_url($img) . '" alt="' . esc_attr(get_the_title($id)) . '">' : '<div class="ev-img"></div>';
}

// 季節（開始月から）
function ok_season($id) {
	$m = (int) substr((string) ok_field('start_date', $id), 4, 2);
	if (!$m) return (string) ok_field('season', $id);
	return [12 => '冬', 1 => '冬', 2 => '冬', 3 => '春', 4 => '春', 5 => '春', 6 => '夏', 7 => '夏', 8 => '夏'][$m] ?? '秋';
}
// 年中行事一覧：開始月で春から順に（4月始まり）
add_action('pre_get_posts', function ($q) {
	if (is_admin() || !$q->is_main_query() || !$q->is_post_type_archive('annual-events')) return;
	$q->set('posts_per_page', -1);
	$q->set('post_status', 'publish'); // ログイン中でも非公開・下書きは出さない
});
function ok_sort_by_season(array $posts) {
	usort($posts, function ($a, $b) {
		$k = function ($p) {
			$d = (string) ok_field('start_date', $p->ID);
			if ($d) return sprintf('%02d%s', ((int) substr($d, 4, 2) + 8) % 12, substr($d, 6, 2));
			return ['春' => '01', '夏' => '04', '秋' => '07', '冬' => '09'][ok_season($p->ID)] ?? '99';
		};
		return strcmp($k($a), $k($b));
	});
	return $posts;
}

// お知らせのカテゴリー
add_action('init', function () {
	register_taxonomy('news_cat', ['news', 'blog'], [
		'label' => 'カテゴリー', 'hierarchical' => true, 'public' => true, 'show_admin_column' => true, 'show_in_rest' => true,
		'rewrite' => ['slug' => 'news-category'],
	]);
	if (!get_option('ok_news_terms_v1')) {
		foreach (['イベント' => 'event', '営業案内' => 'info', '募集' => 'recruit', 'ブログ' => 'blog', 'その他' => 'other'] as $name => $slug)
			if (!term_exists($slug, 'news_cat')) wp_insert_term($name, 'news_cat', ['slug' => $slug]);
		update_option('ok_news_terms_v1', 1);
	}
});
function ok_news_cat($id) { $t = get_the_terms($id, 'news_cat'); return ($t && !is_wp_error($t)) ? $t[0] : null; }

add_action('pre_get_posts', function ($q) {
	if (is_admin() || !$q->is_main_query()) return;
	if ($q->is_post_type_archive('news') || $q->is_tax('news_cat')) $q->set('posts_per_page', 20);
});

// 旧URLの転送（301）
add_action('template_redirect', function () {
	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	$path = preg_replace('#^wp1/#', '', $path);
	if (is_404() && preg_match('#^blog/([^/]+)$#', $path, $m)) { // ブログ → お知らせへ統合
		$p = get_page_by_path(urldecode($m[1]), OBJECT, 'news');
		if ($p) { wp_safe_redirect(get_permalink($p), 301); exit; }
	}
	$map = ['news-list' => 'news', 'kamamoto-intro' => 'pottery'];
	if (isset($map[$path]) && ($to = get_post_type_archive_link($map[$path]))) { wp_safe_redirect($to, 301); exit; }
	// 旧サイトの残りページ・404の多いURL → 新しいページへ（2026-12 アクセス解析より）
	$old = [
		'404.html'               => '/',
		'en'                     => '/',
		'imari-nabeshima'        => '/history/',
		'food'                   => '/mitearuki/#cafe',
		'cafe-kosen'             => '/mitearuki/#cafe',
		'basecamp-imari'         => '/mitearuki/#cafe',
		'hanyo-park'             => '/mitearuki/#hanyopark',
		'ookawachi-event'        => '/annual-events/',
		'imari-aritayaki-kaikan' => '/experience/#etsuke',
	];
	$key = urldecode($path);
	if (isset($old[$key])) { wp_safe_redirect(home_url($old[$key]), 301); exit; }
}, 1);

// お知らせ・ブログの投稿タイプ（旧テーマ側で登録されていたため、新テーマで引き継ぐ）
add_action('init', function () {
	if (!post_type_exists('news')) register_post_type('news', [
		'label' => 'お知らせ', 'public' => true, 'has_archive' => 'news', 'rewrite' => ['slug' => 'news', 'with_front' => false],
		'supports' => ['title', 'editor', 'thumbnail', 'revisions'], 'show_in_rest' => true, 'menu_position' => 5, 'menu_icon' => 'dashicons-megaphone',
	]);
	if (!post_type_exists('blog')) register_post_type('blog', [
		'label' => 'ブログ（旧）', 'public' => true, 'has_archive' => false, 'rewrite' => ['slug' => 'blog', 'with_front' => false],
		'supports' => ['title', 'editor', 'thumbnail'], 'show_in_rest' => true, 'menu_position' => 6,
	]);
}, 5);

// メニュー未設定のときの既定メニュー（外観 → メニューで「グローバル」に割り当てるとそちらが優先）
function ok_default_menu($args) {
	$items = [
		'鍋島藩窯の歴史' => home_url('/history/'),
		'窯元紹介' => get_post_type_archive_link('pottery') ?: home_url('/pottery/'),
		'年中行事' => get_post_type_archive_link('annual-events') ?: home_url('/annual-events/'),
		'観光情報' => home_url('/mitearuki/'),
		'お知らせ' => get_post_type_archive_link('news') ?: home_url('/news/'),
		'アクセス' => home_url('/access/'),
		'お問い合わせ' => home_url('/contact/'),
	];
	$cls = !empty($args['menu_class']) ? ' class="' . esc_attr($args['menu_class']) . '"' : '';
	$out = '<ul' . $cls . '>';
	foreach ($items as $label => $url) $out .= '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
	$out .= '</ul>';
	if (!isset($args['echo']) || $args['echo']) { echo $out; return; }
	return $out;
}

// 窯元マップ（Leaflet＋OpenStreetMap、APIキー不要）
add_action('wp_enqueue_scripts', function () {
	if (!is_post_type_archive('pottery')) return;
	// 地図の部品はテーマ内に置き、地図が画面に近づいてから読み込む（最初の表示を待たせない）
	$dir = get_theme_file_uri('assets/leaflet/');
	wp_add_inline_script('ookawachiyama', 'window.okLeaflet=' . wp_json_encode(['css' => $dir . 'leaflet.css?ver=1.9.4', 'js' => $dir . 'leaflet.js?ver=1.9.4']) . ';', 'before');
	wp_add_inline_script('ookawachiyama', <<<'JS'
(function () {
  var el = document.getElementById('kiln-map'); if (!el) return;
  function load() {
    var css = document.createElement('link'), js = document.createElement('script'), n = 2;
    var done = function () { if (!--n && window.L) draw(); };
    css.rel = 'stylesheet'; css.href = okLeaflet.css; css.onload = css.onerror = done;
    js.src = okLeaflet.js; js.onload = done;
    document.head.appendChild(css); document.head.appendChild(js);
  }
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { if (es.some(function (e) { return e.isIntersecting; })) { io.disconnect(); load(); } }, { rootMargin: '800px 0px' });
    io.observe(el);
  } else load();
  function draw() {
  var pins = JSON.parse(el.dataset.pins || '[]'); if (!pins.length) return;
  var map = L.map(el, { scrollWheelZoom: false });
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
  var b = [];
  pins.forEach(function (p) {
    var a = document.createElement('a'); a.href = p.u; a.textContent = p.n;
    L.circleMarker([p.lat, p.lng], { radius: 7, color: '#fff', weight: 2, fillColor: '#0f4164', fillOpacity: 1 }).addTo(map).bindPopup(a);
    b.push([p.lat, p.lng]);
  });
  // 離れたピン（工場など）に引っぱられないよう、中心付近の窯元だけで最初の表示範囲を決める
  var med = function (a) { a = a.slice().sort(function (x, y) { return x - y; }); return a[Math.floor(a.length / 2)]; };
  var cl = med(b.map(function (x) { return x[0]; })), cg = med(b.map(function (x) { return x[1]; }));
  var near = b.filter(function (x) { return Math.abs(x[0] - cl) < 0.006 && Math.abs(x[1] - cg) < 0.006; });
  map.fitBounds(near.length ? near : b, { padding: [24, 24], maxZoom: 18 });
  }
})();
JS
	);
});

// 窯元の編集画面：地図でピンを動かして緯度・経度を入れる
add_action('admin_enqueue_scripts', function ($hook) {
	if (!in_array($hook, ['post.php', 'post-new.php'], true) || get_post_type() !== 'pottery') return;
	wp_enqueue_style('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', [], '1.9.4');
	wp_enqueue_script('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], '1.9.4', true);
	wp_add_inline_script('leaflet', <<<'JS'
(function () {
  function init() {
    var lat = document.querySelector('[data-name="lat"] input'), lng = document.querySelector('[data-name="lng"] input');
    if (!lat || !lng || !window.L) return;
    var box = document.createElement('div');
    box.innerHTML = '<p style="margin:8px 0">ピンをドラッグするか、地図をクリックすると緯度・経度が入ります（展示場の建物に合わせる）。「写真」に切り替えると屋根が見えます。</p><div id="ok-picker" style="height:420px"></div>';
    lng.closest('.acf-field').after(box);
    var c = [parseFloat(lat.value) || 33.2345, parseFloat(lng.value) || 129.8925];
    var map = L.map('ok-picker', { maxZoom: 21 }).setView(c, 19);
    var std = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 21, maxNativeZoom: 19, attribution: '© OpenStreetMap' });
    var photo = L.tileLayer('https://cyberjapandata.gsi.go.jp/xyz/seamlessphoto/{z}/{x}/{y}.jpg', { maxZoom: 21, maxNativeZoom: 18, attribution: '国土地理院' });
    photo.addTo(map);
    L.control.layers({ '写真': photo, '地図': std }).addTo(map);
    var m = L.marker(c, { draggable: true }).addTo(map);
    function set(p) { lat.value = p.lat.toFixed(6); lng.value = p.lng.toFixed(6); lat.dispatchEvent(new Event('change')); }
    m.on('dragend', function () { set(m.getLatLng()); });
    map.on('click', function (e) { m.setLatLng(e.latlng); set(e.latlng); });
    // 地図タブを開いたときに描画し直す
    document.addEventListener('click', function () { setTimeout(function () { map.invalidateSize(); }, 50); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
JS
	);
});
require_once get_theme_file_path('inc-kiln-map-admin.php');


// ---- 表示速度 ----
// 絵文字スクリプトを読み込まない
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
// Contact Form 7 と reCAPTCHA は、フォームのあるページだけで読み込む
function ok_has_form() {
	if (!is_singular()) return false;
	$c = (string) get_post_field('post_content', get_queried_object_id());
	return has_shortcode($c, 'contact-form-7') || has_shortcode($c, 'contact-form') || false !== strpos($c, 'wpcf7');
}
add_filter('wpcf7_load_js', fn($v) => $v && ok_has_form());
add_filter('wpcf7_load_css', fn($v) => $v && ok_has_form());
add_action('wp_enqueue_scripts', function () {
	if (ok_has_form()) return;
	foreach (['google-recaptcha', 'wpcf7-recaptcha'] as $h) { wp_dequeue_script($h); wp_deregister_script($h); }
}, 100);

// 旧ページビルダーの記号だけが残り、中身を表示できない投稿は出さない（投稿そのものは残っている）
add_action('template_redirect', function () {
	$broken = [5354 => '/news/', 5791 => '/annual-events/']; // キッチンカー募集2026、秋祭り2026の出店申込
	$id = is_singular() && !is_preview() ? get_queried_object_id() : 0;
	if (isset($broken[$id]) && false !== strpos((string) get_post_field('post_content', $id), '[weluka')) { wp_safe_redirect(home_url($broken[$id]), 302); exit; }
}, 1);

// 検索結果に出る説明文（一覧ページにはSEO用の入力欄がないため、テーマ側で出す）
add_action('wp_head', function () {
	$d = '';
	if (is_post_type_archive('pottery')) {
		$n = (int) $GLOBALS['wp_query']->post_count;
		$d = '伊万里市大川内山の窯元' . ($n ? $n . '軒' : '') . 'の一覧です。鍋島藩窯の技を受け継ぐ窯元の営業時間・定休日・公式サイト・ショップを、窯元マップとともにご案内します。';
	} elseif (is_post_type_archive('annual-events')) {
		$d = '伊万里市大川内山の年中行事のご案内です。春の窯元市、夏の風鈴市、秋の鍋島藩窯秋祭り、冬のキャンドルクリスマスなど、一年の行事の日程と内容を掲載しています。';
	}
	if ($d) echo '<meta name="description" content="' . esc_attr($d) . '">' . "\n";
}, 1);

// 年末年始の休館のお知らせ（2026–2027）を一度だけ投稿する。以後は管理画面で普通の投稿として直せる
add_action('init', function () {
	if (!post_type_exists('news') || get_option('ok_post_newyear2027')) return;
	// 同時アクセスでの二重投稿を防ぐ（add_option は重複時も成功を返すことがあるため、INSERT IGNORE で先着1件だけ通す）
	global $wpdb;
	$got = $wpdb->query("INSERT IGNORE INTO `$wpdb->options` (`option_name`, `option_value`, `autoload`) VALUES ('ok_post_newyear2027', 'start', 'on')");
	wp_cache_delete('notoptions', 'options'); wp_cache_delete('alloptions', 'options');
	if (1 !== (int) $got) return;
	$admin = get_users(['role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID']);
	$body = '<p>伊万里鍋島焼会館は、下記の期間を休館いたします。</p>' . "\n"
		. '<p>休館期間：2026年12月29日（火）〜2027年1月3日（日）<br>営業開始：2027年1月4日（月）9:00</p>' . "\n"
		. '<p>窯元の年末年始の営業は、各窯元により異なります。お出かけの前に、各窯元へお問い合わせください。<br><a href="' . esc_url(home_url('/pottery/')) . '">窯元一覧 →</a></p>' . "\n"
		. '<p>大川内山の町並みは、休館中も散策いただけます。<br>本年も大川内山へお越しいただき、ありがとうございました。</p>';
	$id = wp_insert_post(['post_type' => 'news', 'post_status' => 'publish', 'post_name' => 'newyear-2027', 'post_author' => $admin ? (int) $admin[0] : 1,
		'post_title' => '2026–2027年 年末年始の休館のお知らせ', 'post_content' => $body]);
	if ($id && !is_wp_error($id)) {
		if (taxonomy_exists('news_cat') && ($t = get_term_by('slug', 'info', 'news_cat'))) wp_set_object_terms($id, [(int) $t->term_id], 'news_cat');
		update_option('ok_post_newyear2027', $id);
	}
}, 99);

// 過去の「年末年始の営業のお知らせ」には、新しい案内への1行を先頭に出す
add_filter('the_content', function ($c) {
	if (!is_singular('news') || !in_the_loop() || !is_main_query() || get_the_title() !== '年末年始の営業のお知らせ' || (int) get_the_date('Y') > 2025) return $c;
	$id = (int) get_option('ok_post_newyear2027');
	if (!$id || get_post_status($id) !== 'publish') return $c;
	return '<p>過去のお知らせです。2026–2027年の休館日は<a href="' . esc_url(get_permalink($id)) . '">こちら</a></p>' . $c;
}, 20);

// 休業中のオンラインショップ。ここにある店は、一覧・窯元ページでリンクを出さず「休業中」と案内する。再開したら行を消す
function ok_shop_closed($url) {
	$closed = ['ranzandaigo.theshop.jp' => 'https://ranzandaigo.theshop.jp/blog/2026/10/02/183711']; // 巒山窯・福岡大五窯（2026.10.2 発表、再開未定）
	return $closed[(string) wp_parse_url((string) $url, PHP_URL_HOST)] ?? '';
}

// 市川冬山窯のショップ欄が空なら、公式のオンラインストア案内（器／香炉・美術品の2店の入口）を一度だけ入れる。以後は管理画面の「ショップ」欄で直せる
add_action('init', function () {
	if (get_option('ok_shop_touzan') || !post_type_exists('pottery') || !($p = get_page_by_path('touzan', OBJECT, 'pottery'))) return;
	if (!ok_field('shop_url', $p->ID)) {
		$u = 'https://touzan.jp/onlinestore/';
		if (function_exists('update_field')) update_field('field_ok_shop', $u, $p->ID); else update_post_meta($p->ID, 'shop_url', $u);
	}
	update_option('ok_shop_touzan', 1);
}, 99);
