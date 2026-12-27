<?php get_header();
$posts = ok_sort_by_season($wp_query->posts);
$next = ok_upcoming_events(1); $next = $next ? $next[0] : null; ?>
<div class="wrap">
  <p class="eyebrow">EVENTS</p>
  <h1 class="h1">年中行事</h1>
  <p style="margin:24px 0 0;max-width:720px">大川内山では季節ごとに、鍋島藩窯の歴史と窯元の営みにふれる行事を行っています。</p>

  <?php if ($next) : ?>
  <section class="next" style="margin-top:64px;padding-top:40px;border-top:1px solid var(--navy)">
    <a href="<?php echo esc_url(ok_event_link($next->ID)); ?>"><?php echo ok_event_visual($next->ID); ?></a>
    <div>
      <p class="eyebrow">次の行事</p>
      <p class="name"><?php echo esc_html(get_the_title($next)); ?></p>
      <p class="date" style="margin-top:12px"><?php echo esc_html(implode('　／　', array_filter([ok_event_dates($next->ID), ok_field('venue', $next->ID), preg_replace('#^.*[／/]#u', '', (string) ok_field('organizer_fee', $next->ID))]))); ?></p>
      <div style="margin-top:24px"><a class="more" href="<?php echo esc_url(ok_event_link($next->ID)); ?>"><?php echo ok_field('external_url', $next->ID) ? '公式サイトへ' : '詳しく見る'; ?>　→</a></div>
    </div>
  </section>
  <?php endif; ?>

  <section style="margin-top:96px">
    <h2 class="h2" style="font-size:24px">一年の行事</h2>
    <div style="margin-top:24px;border-top:1px solid var(--navy)">
    <?php foreach ($posts as $p) : $id = $p->ID; $ext = ok_field('external_url', $id); ?>
      <a class="ev-line" href="<?php echo esc_url(ok_event_link($id)); ?>">
        <div class="ev-txt">
          <span class="ssn"><?php echo esc_html(ok_season($id)); ?></span>
          <div>
            <span class="n"><?php echo esc_html(get_the_title($id)); ?></span>
            <span class="d"><?php echo esc_html(ok_event_dates($id)); ?></span>
            <?php if ($l = ok_field('lead', $id)) : ?><span class="l"><?php echo esc_html($l); ?></span><?php endif; ?>
            <?php if ($ext) : ?><span class="l" style="color:var(--navy)">公式サイト　→</span><?php endif; ?>
          </div>
        </div>
        <div class="ev-vis"><?php echo ok_event_visual($id, 'medium_large'); ?></div>
      </a>
    <?php endforeach; ?>
    </div>
  </section>
</div>
<div style="height:120px"></div>
<?php get_footer();
