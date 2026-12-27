<?php get_header(); the_post(); ?>
<article class="wrap" style="max-width:860px">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　<?php the_title(); ?></p>
  <h1 class="h1" style="margin-top:24px"><?php the_title(); ?></h1>
  <div class="entry"><?php the_content(); ?></div>
</article>
<div style="height:120px"></div>
<?php get_footer();
