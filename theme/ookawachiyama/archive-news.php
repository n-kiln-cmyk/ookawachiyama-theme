<?php get_header();
$terms = get_terms(['taxonomy' => 'news_cat', 'hide_empty' => true]);
$current = is_tax('news_cat') ? get_queried_object_id() : 0;
$all = get_post_type_archive_link('news'); ?>
<div class="wrap" style="max-width:960px">
  <p class="eyebrow">NEWS</p>
  <h1 class="h1">お知らせ</h1>
  <nav class="tabs" aria-label="カテゴリー">
    <a href="<?php echo esc_url($all); ?>" <?php if (!$current) echo 'aria-current="page"'; ?>>すべて</a>
    <?php if (!is_wp_error($terms)) foreach ($terms as $t) : ?><a href="<?php echo esc_url(get_term_link($t)); ?>" <?php if ($current === $t->term_id) echo 'aria-current="page"'; ?>><?php echo esc_html($t->name); ?></a><?php endforeach; ?>
  </nav>
  <div class="news-list" style="margin-top:40px">
  <?php while (have_posts()) : the_post(); $c = ok_news_cat(get_the_ID()); ?>
    <a href="<?php the_permalink(); ?>"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('Y.m.d') . ($c ? '　　' . $c->name : '')); ?></time><span><?php the_title(); ?></span></a>
  <?php endwhile; ?>
  </div>
  <div class="pager"><?php echo paginate_links(['prev_text' => '←', 'next_text' => '→']); ?></div>
</div>
<div style="height:120px"></div>
<?php get_footer();
