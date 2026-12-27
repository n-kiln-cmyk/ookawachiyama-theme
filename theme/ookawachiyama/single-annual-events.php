<?php get_header(); the_post(); $id = get_the_ID();
$year = substr((string) ok_field('start_date', $id), 0, 4);
$plans = [];
for ($n = 1; $n <= 6; $n++) { $t = ok_field("plan_{$n}_title", $id); $b = ok_field("plan_{$n}_text", $id); if ($t || $b) $plans[] = [$t, $b]; }
$photos = array_filter(array_map(fn($n) => ok_field('photo_' . $n, $id), range(1, 6)));
$news = get_posts(['post_type' => 'news', 'numberposts' => 5, 'meta_query' => [['key' => 'related_event', 'value' => $id]]]);
$maru = ['①','②','③','④','⑤','⑥']; ?>
<div class="wrap">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　<a href="<?php echo esc_url(get_post_type_archive_link('annual-events') ?: home_url('/annual-events/')); ?>">年中行事</a>　／　<?php the_title(); ?></p>
  <h1 class="h1" style="margin-top:24px"><?php the_title(); ?></h1>
  <div style="margin-top:40px;max-width:960px"><?php echo ok_event_visual($id, 'full'); ?></div>
  <p class="date" style="margin:20px 0 0;font-size:13px;letter-spacing:.1em;color:var(--sub)"><?php echo esc_html(implode('　／　', array_filter([ok_season($id), ok_field('since', $id), ok_event_dates($id)]))); ?></p>

  <section class="split" style="margin-top:96px">
    <div><h2 class="h2" style="font-size:24px"><?php echo esc_html(preg_replace('/^鍋島藩窯\s*/u', '', get_the_title())); ?>とは</h2>
      <div style="margin-top:20px"><?php echo wpautop(esc_html(ok_field('overview', $id))); ?></div></div>
    <div><h2 class="h2" style="font-size:24px"><?php echo esc_html($year ? $year . '年の開催' : '開催情報'); ?></h2>
      <dl class="spec" style="margin-top:20px">
        <?php foreach (['会期' => ok_event_dates($id), '時間' => ok_field('hours', $id), '会場' => ok_field('venue', $id), '主催・参加費' => ok_field('organizer_fee', $id)] as $k => $v) if ($v) echo '<div><dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd></div>'; ?>
      </dl>
      <?php if ($u = ok_field('external_url', $id)) : ?><div style="margin-top:24px"><a class="more" href="<?php echo esc_url($u); ?>" target="_blank" rel="noopener">公式サイト　→</a></div><?php endif; ?>
    </div>
  </section>

  <?php if ($plans) : ?><section class="sec" style="margin-top:96px"><h2 class="h2" style="font-size:24px">企画内容</h2>
    <div class="plans"><?php foreach ($plans as $i => $pl) : ?><div><p class="pt"><?php echo esc_html($maru[$i] . ' ' . $pl[0]); ?></p><?php echo wpautop(esc_html($pl[1])); ?></div><?php endforeach; ?></div>
  </section><?php endif; ?>

  <?php if ($photos) : ?><section class="sec"><h2 class="h2" style="font-size:24px">写真</h2>
    <div class="gallery" style="margin-top:32px"><?php foreach ($photos as $ph) echo wp_get_attachment_image($ph, 'medium_large'); ?></div>
  </section><?php endif; ?>

  <?php if ($news) : ?><section class="sec"><h2 class="h2" style="font-size:24px">関連するお知らせ</h2>
    <div class="news-list" style="margin-top:32px"><?php foreach ($news as $n) : ?><a href="<?php echo esc_url(get_permalink($n)); ?>"><time><?php echo esc_html(get_the_date('Y.m.d', $n)); ?></time><span><?php echo esc_html(get_the_title($n)); ?></span></a><?php endforeach; ?></div>
  </section><?php endif; ?>

  <div style="margin:96px 0 120px"><a class="more" href="<?php echo esc_url(get_post_type_archive_link('annual-events') ?: home_url('/annual-events/')); ?>">←　年中行事へ戻る</a></div>
</div>
<?php get_footer();
