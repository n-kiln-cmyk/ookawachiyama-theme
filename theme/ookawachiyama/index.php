<?php get_header(); ?>
<div class="wrap">
<?php while (have_posts()) : the_post(); ?>
  <article style="max-width:760px;margin:0 auto 96px">
    <h1 class="h1" style="font-size:30px"><?php the_title(); ?></h1>
    <div style="margin-top:32px"><?php the_content(); ?></div>
  </article>
<?php endwhile; ?>
</div>
<?php get_footer();
