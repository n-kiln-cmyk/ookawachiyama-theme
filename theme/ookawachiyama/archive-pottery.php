<?php get_header(); $pins = []; ?>
<div class="wrap">
  <p class="eyebrow">KILNS</p>
  <h1 class="h1">窯元紹介</h1>
  <div class="tabs" role="group" aria-label="絞り込み">
    <button data-filter="all" aria-pressed="true">すべて</button>
    <button data-filter="shop" aria-pressed="false">ショップあり</button>
  </div>
  <div class="kiln-grid">
  <?php while (have_posts()) : the_post();
    $id = get_the_ID();
    $shop = ok_field('shop_url', $id);
    if (ok_shop_closed($shop)) $shop = '';
    $site = ok_field('site_url', $id);
    $hours = ok_field('hours', $id);
    $holiday = ok_field('holiday', $id);
    if (($lat = ok_field('lat', $id)) && ($lng = ok_field('lng', $id))) $pins[] = ['n' => get_the_title(), 'u' => get_permalink(), 'lat' => (float) $lat, 'lng' => (float) $lng]; ?>
    <article class="kiln-card" data-shop="<?php echo $shop ? '1' : '0'; ?>">
      <a href="<?php the_permalink(); ?>">
        <?php if (has_post_thumbnail()) the_post_thumbnail('medium_large', ['class' => 'ph', 'alt' => get_the_title()]);
        else echo '<div class="ph"></div>'; ?>
        <h2><?php the_title(); ?></h2>
        <?php if (ok_field('status', $id) === '休業中') : ?><p style="margin:4px 0 0;font-size:12px;color:var(--sub)">休業中</p><?php endif; ?>
      </a>
      <div class="rule"></div>
      <?php if ($hours || $holiday) : ?><p><?php echo esc_html(trim($hours . ($holiday ? '　定休日 ' . $holiday : ''))); ?></p><?php endif; ?>
      <?php if ($site || $shop) : ?><div class="links">
        <?php if ($site) : ?><a href="<?php echo esc_url($site); ?>" target="_blank" rel="noopener">公式サイト</a><?php endif; ?>
        <?php if ($shop) : ?><a href="<?php echo esc_url($shop); ?>" target="_blank" rel="noopener">ショップ</a><?php endif; ?>
      </div><?php endif; ?>
    </article>
  <?php endwhile; ?>
  </div>
  <?php if ($pins) : ?>
  <section style="margin-top:120px">
    <h2 class="h2" style="font-size:24px">窯元マップ</h2>
    <div id="kiln-map" class="kiln-map" data-pins="<?php echo esc_attr(wp_json_encode($pins)); ?>" role="region" aria-label="窯元の地図"></div>
    <p style="margin:12px 0 0;font-size:12px;color:var(--sub)">地図：© OpenStreetMap contributors</p>
  </section>
  <?php endif; ?>
</div>
<div style="height:120px"></div>
<?php get_footer();
