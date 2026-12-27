<?php get_header(); the_post(); $id = get_the_ID(); $c = ok_news_cat($id);
$ev = ok_field('related_event', $id); $back = get_post_type_archive_link('news'); ?>
<article class="wrap" style="max-width:760px">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　<a href="<?php echo esc_url($back); ?>">お知らせ</a></p>
  <p style="margin:32px 0 0;font-size:13px;letter-spacing:.08em;color:var(--sub)"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time><?php if ($c) echo '　　<a href="' . esc_url(get_term_link($c)) . '">' . esc_html($c->name) . '</a>'; ?></p>
  <h1 class="h1" style="font-size:30px;line-height:1.6;letter-spacing:.08em"><?php the_title(); ?></h1>
  <div class="entry"><?php the_content(); ?></div>
  <?php if ($ev && get_post_status($ev) === 'publish') : ?>
  <div style="margin-top:64px;padding-top:24px;border-top:1px solid var(--line)"><p class="eyebrow">関連する行事</p>
    <a class="more" style="margin-top:8px" href="<?php echo esc_url(ok_event_link($ev)); ?>"><?php echo esc_html(get_the_title($ev)); ?>　→</a></div>
  <?php endif; ?>
  <div style="margin:96px 0 120px"><a class="more" href="<?php echo esc_url($back); ?>">←　お知らせ一覧へ戻る</a></div>
</article>
<?php get_footer();
