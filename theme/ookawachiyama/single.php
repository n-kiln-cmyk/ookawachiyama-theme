<?php get_header(); the_post();
$parents = ['history-walk' => ['観光情報', '/mitearuki/'], 'hanyopark' => ['観光情報', '/mitearuki/'], 'cultural-property' => ['観光情報', '/mitearuki/']];
$pt = get_post_type(); [$plabel, $purl] = $parents[$pt] ?? ['トップ', '/']; ?>
<article class="wrap" style="max-width:860px">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a><?php if ($purl !== '/') echo '　／　<a href="' . esc_url(home_url($purl)) . '">' . esc_html($plabel) . '</a>'; ?>　／　<?php the_title(); ?></p>
  <h1 class="h1" style="margin-top:24px;font-size:32px"><?php the_title(); ?></h1>
  <?php if (has_post_thumbnail()) the_post_thumbnail('large', ['style' => 'margin-top:40px;width:100%;aspect-ratio:3/2;object-fit:cover']); ?>
  <div class="entry"><?php the_content(); ?></div>
  <div style="margin:96px 0 0"><a class="more" href="<?php echo esc_url(home_url($purl)); ?>">←　<?php echo esc_html($plabel); ?>へ戻る</a></div>
</article>
<div style="height:120px"></div>
<?php get_footer();
