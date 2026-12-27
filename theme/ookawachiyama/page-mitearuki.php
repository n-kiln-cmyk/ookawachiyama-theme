<?php
/**
 * 観光情報（固定ページ「mitearuki」専用）。史跡・藩窯公園・文化財は各投稿から自動で並ぶ。
 */
get_header(); the_post();
$groups = [
	['history-walk', '史跡をめぐる', 'HISTORIC SITES'],
	['hanyopark', '鍋島藩窯公園', 'HANYO PARK'],
	['cultural-property', '文化財', 'CULTURAL PROPERTIES'],
];
function ok_spot_text($p) {
	$t = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes($p->post_content))));
	return mb_strimwidth($t, 0, 120, '…');
} ?>
<article class="wrap mitearuki">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　観光情報</p>
  <p class="eyebrow" style="margin-top:32px">SIGHTSEEING</p>
  <h1 class="h1">観光情報</h1>
  <p class="lead">大川内山は、狭い谷間に窯元や藩窯公園が集まり、歩いて一巡できる町です。奇岩の山並みと窯の煙突がつくる景色は、雨上がりの霧の中でひときわ趣を増します。</p>

  <nav class="mi-nav" aria-label="このページの内容">
    <?php foreach ($groups as $g) echo '<a href="#' . esc_attr($g[0]) . '">' . esc_html($g[1]) . '</a>'; ?>
    <a href="#cafe">喫茶・食事</a><a href="#experience">体験・見学</a>
  </nav>

  <?php foreach ($groups as $g) :
    $posts = get_posts(['post_type' => $g[0], 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC']);
    if (!$posts) continue; ?>
  <section class="mi-sec" id="<?php echo esc_attr($g[0]); ?>">
    <p class="eyebrow"><?php echo esc_html($g[2]); ?></p><h2 class="h2"><?php echo esc_html($g[1]); ?></h2>
    <div class="spots">
      <?php foreach ($posts as $p) : ?>
      <a class="spot" href="<?php echo esc_url(get_permalink($p)); ?>">
        <?php echo has_post_thumbnail($p) ? get_the_post_thumbnail($p, 'medium_large', ['alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 640px) 120px, 200px']) : '<span class="noimg"></span>'; ?>
        <span class="t"><?php echo esc_html(get_the_title($p)); ?></span>
        <span class="d"><?php echo esc_html(ok_spot_text($p)); ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endforeach; ?>

  <section class="mi-sec" id="cafe">
    <p class="eyebrow">CAFE</p><h2 class="h2">喫茶・食事</h2>
    <p class="note">伊万里焼・鍋島焼の器で、ひと休みできます。</p>
    <dl class="spec mi-list">
      <div><dt>伊万里鍋島焼会館</dt><dd>大川内町乙1806　<a href="tel:0955237293">0955-23-7293</a></dd></div>
      <div><dt>喫茶こせん</dt><dd>鍋島虎仙窯のギャラリーに併設　大川内町乙1823-1　<a href="tel:0955223095">0955-22-3095</a></dd></div>
      <div><dt>うつわと喫茶 陶筥</dt><dd>瀬兵窯の直営店に併設　大川内町乙1982　<a href="tel:0955232278">0955-23-2278</a></dd></div>
    </dl>
    <p class="note">営業時間・定休日は各店にお問い合わせください。</p>
  </section>

  <section class="mi-sec" id="experience">
    <p class="eyebrow">EXPERIENCE</p><h2 class="h2">体験・見学</h2>
    <dl class="spec mi-list">
      <div><dt>絵付け体験</dt><dd>伊万里・有田焼伝統産業会館　大川内町丙221-2　<a href="tel:0955226333">0955-22-6333</a>　10名以上は要予約<br><a class="more sm" href="https://imari-toujiki.or.jp/painting-workshop/" target="_blank" rel="noopener">詳細・料金　→</a></dd></div>
      <div><dt>ろくろ体験</dt><dd>鍋島藩窯百撰　要予約（2名以上）　<a href="tel:09057442114">090-5744-2114</a><br><a class="more sm" href="https://nabeshimahanyo-hyakusen.jp/rokuro/" target="_blank" rel="noopener">詳細・予約　→</a></dd></div>
      <div><dt>工場見学</dt><dd>畑萬陶苑　平日のみ・要予約　<a href="tel:0955232784">0955-23-2784</a></dd></div>
      <div><dt>町歩きツアー</dt><dd>ガイドと窯元を巡る約2時間のツアー（リクエスト制）<br><a class="more sm" href="https://unalabs.jp/tourism/gsim01/" target="_blank" rel="noopener">詳細・お申し込み　→</a></dd></div>
    </dl>
    <p style="margin-top:24px"><a class="more" href="<?php echo esc_url(home_url('/experience/')); ?>">体験・見学の詳しい案内　→</a></p>
  </section>

  <div class="hist-next">
    <a class="more" href="<?php echo esc_url(get_post_type_archive_link('pottery') ?: home_url('/pottery/')); ?>">窯元一覧へ　→</a>
    <a class="more" href="<?php echo esc_url(home_url('/access/')); ?>">アクセス　→</a>
  </div>
</article>
<div style="height:120px"></div>
<?php get_footer();
