<?php get_header();
$hero = ok_front('hero_image'); $video = ok_front('hero_video');
$events = ok_upcoming_events(1);
$kilns = get_posts(['post_type' => 'pottery', 'numberposts' => -1, 'fields' => 'ids', 'meta_query' => [['key' => 'status', 'value' => '掲載中']]]);
$events_url = get_post_type_archive_link('annual-events') ?: home_url('/annual-events/');
$news_url = get_post_type_archive_link('news') ?: home_url('/news-list/'); ?>

<section class="hero">
  <?php if ($hero) echo wp_get_attachment_image($hero, 'full', false, ['alt' => '', 'class' => 'hero-poster no-lazyload', 'data-skip-lazy' => '1', 'fetchpriority' => 'high', 'loading' => 'eager', 'decoding' => 'async', 'sizes' => '100vw']); ?>
  <?php $video_sp = ok_front('hero_video_sp'); if ($video || $video_sp) : ?><video class="hero-video" data-pc="<?php echo esc_url($video ?: $video_sp); ?>" data-sp="<?php echo esc_url($video_sp ?: $video); ?>" autoplay muted loop playsinline preload="none"></video>
  <script>(function(v){var m=matchMedia('(max-width: 767px)');v.addEventListener('playing',function(){v.classList.add('is-playing');});function set(){var u=m.matches?v.dataset.sp:v.dataset.pc;if(v.getAttribute('src')!==u){v.src=u;v.play&&v.play().catch(function(){});}}var c=navigator.connection;if(c&&(c.saveData||/2g/.test(c.effectiveType||'')))return;function start(){set();m.addEventListener('change',set);}if(document.readyState==='complete')setTimeout(start,1000);else addEventListener('load',function(){setTimeout(start,1000);});})(document.currentScript.previousElementSibling);</script>
  <?php endif; ?>
  <h1><img class="no-lazyload" data-skip-lazy="1" fetchpriority="high" src="<?php echo esc_url(get_theme_file_uri('assets/logo-white.svg')); ?>" alt="鍋島藩窯 伊万里大川内山" width="222" height="474"></h1>
  <p class="scroll">SCROLL</p>
</section>

<div class="wrap intro">
  <p class="v"><?php echo nl2br(esc_html(ok_front('intro_heading', "秘窯の里\n大川内山"))); ?></p>
  <div class="t"><?php echo wpautop(esc_html(ok_front('intro_text', "伊万里市の大川内山は、延宝3年（1675年）から廃藩置県（1871年）まで鍋島藩御用窯が置かれ、将軍家や諸大名、朝廷等への献上品として、日本磁器の最高峰と称される「鍋島」を生産してきました。\n\nいまも山あいの町に窯元が軒を連ね、藩窯で培われた技を受け継いでいます。"))); ?></div>
</div>

<?php if ($events) : $first = array_shift($events); ?>
<section class="sec"><div class="wrap">
  <p class="eyebrow">NEXT EVENT</p><h2 class="h2">次の行事</h2>
  <div class="next">
    <a href="<?php echo esc_url(ok_event_link($first->ID)); ?>"><?php echo ok_event_visual($first->ID); ?></a>
    <div>
      <p class="date"><?php echo esc_html(ok_event_dates($first->ID)); ?><?php if ($fee = ok_field('organizer_fee', $first->ID)) echo '　／　' . esc_html(preg_replace('#^.*[／/]#u', '', $fee)); ?></p>
      <p class="name"><?php echo esc_html(get_the_title($first)); ?></p>
      <div style="margin-top:24px"><a class="more" href="<?php echo esc_url(ok_event_link($first->ID)); ?>"><?php echo ok_field('external_url', $first->ID) ? '公式サイトへ' : '詳しく見る'; ?>　→</a></div>
    </div>
  </div>
  <div style="margin-top:32px"><a class="more" href="<?php echo esc_url($events_url); ?>">年中行事を見る　→</a></div>
</div></section>
<?php endif; ?>

<?php $news = get_posts(['post_type' => 'news', 'numberposts' => 3]); if ($news) : ?>
<section class="sec"><div class="wrap split">
  <div style="flex:0 0 240px"><p class="eyebrow">NEWS</p><h2 class="h2">お知らせ</h2><div style="margin-top:24px"><a class="more" href="<?php echo esc_url($news_url); ?>">一覧へ　→</a></div></div>
  <div class="news-list" style="flex:1 1 480px">
    <?php foreach ($news as $n) : ?><a href="<?php echo esc_url(get_permalink($n)); ?>"><time datetime="<?php echo esc_attr(get_the_date('c', $n)); ?>"><?php echo esc_html(get_the_date('Y.m.d', $n)); ?></time><span><?php echo esc_html(get_the_title($n)); ?></span></a><?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<section class="band"><div class="wrap split" style="padding:96px 24px;align-items:center">
  <div><p class="eyebrow" style="color:#b9c6d4">KILNS</p><h2 class="h2">窯元紹介</h2>
    <p style="margin:28px 0 0;line-height:2.2;color:#e4eaf1">鍋島藩窯の技を受け継ぐ<?php echo count($kilns) ?: ''; ?>軒の窯元が、山あいの町に軒を連ねています。</p>
    <a class="more" style="margin-top:24px;color:#fff" href="<?php echo esc_url(get_post_type_archive_link('pottery')); ?>">窯元一覧へ　→</a></div>
  <div class="ph3"><?php shuffle($kilns); $shown = 0;
    foreach ($kilns as $k) { if ($shown >= 3 || !has_post_thumbnail($k)) continue; echo '<a href="' . esc_url(get_permalink($k)) . '">' . get_the_post_thumbnail($k, 'medium_large', ['alt' => get_the_title($k)]) . '</a>'; $shown++; }
    for (; $shown < 3; $shown++) echo '<div></div>'; ?></div>
</div></section>

<?php if (ok_front('tour_show', 1)) : ?>
<section class="sec" style="border-top:0"><div class="wrap" style="max-width:760px">
  <div><p class="eyebrow">GUIDED TOUR</p><h2 class="h2"><?php echo esc_html(ok_front('tour_title', '窯元を巡る町歩き')); ?></h2>
    <p style="margin:28px 0 0;line-height:2.2"><?php echo nl2br(esc_html(ok_front('tour_text', 'ガイドとともに大川内山の町並みを歩き、窯元の工房を訪ねる約2時間のツアーです。「鍋島染付」「色鍋島」「鍋島青磁」の制作の現場を見学し、途中、鍋島焼の器で珈琲または紅茶をお楽しみいただけます。'))); ?></p>
    <div style="margin-top:24px"><a class="more" href="<?php echo esc_url(ok_front('tour_url', 'https://unalabs.jp/tourism/gsim01/')); ?>" target="_blank" rel="noopener">詳細・お申し込み　→</a></div>
    <p style="margin:16px 0 0;font-size:12px;line-height:1.9;color:var(--sub)"><?php echo esc_html(ok_front('tour_credit', '企画・実施：伊万里鍋島焼協同組合　／　販売：株式会社UNAラボラトリーズ')); ?></p></div>
</div></section>
<?php endif; ?>

<section class="sec"><div class="wrap split" style="padding-bottom:24px">
  <div><p class="eyebrow">ACCESS</p><h2 class="h2">アクセス</h2>
    <dl class="spec">
      <div><dt>駐車場</dt><dd><?php echo esc_html(ok_front('access_parking', '無料（約250台）')); ?></dd></div>
      <div><dt>路線バス</dt><dd><?php echo nl2br(esc_html(ok_front('access_bus', "西肥バス 伊万里駅前行　おおよそ2時間に1本\n大川内山発の最終 16:33（平日・土日祝とも）"))); ?></dd></div>
    </dl>
    <div style="margin-top:24px"><a class="more" href="<?php echo esc_url(home_url('/access/')); ?>">アクセスの詳細　→</a></div></div>
  <iframe class="map" loading="lazy" title="伊万里鍋島焼会館の地図" data-src="https://www.google.com/maps?q=<?php echo rawurlencode('伊万里鍋島焼会館 佐賀県伊万里市大川内町乙1806'); ?>&output=embed"></iframe>
</div></section>

<?php get_footer();
