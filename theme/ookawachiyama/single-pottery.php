<?php get_header(); the_post(); $id = get_the_ID();
$shop = ok_field('shop_url', $id);
$closed = ok_shop_closed($shop);
$rows = [
  '展示場'   => ok_full_address(ok_field('showroom_address', $id)),
  '工場・別拠点' => ok_field('factory', $id),
  '電話'     => ok_field('tel', $id),
  '営業時間' => ok_field('hours', $id),
  '定休日'   => ok_field('holiday', $id),
  '代表者'   => ok_field('representative', $id),
  'メール'   => ok_field('email', $id),
  'ショップ' => $closed ? 'オンラインショップは休業中（再開時期は未定）' : '',
];
$links = array_filter(['公式サイト' => ok_field('site_url', $id), 'ショップ' => $closed ? '' : $shop, 'Instagram' => ok_field('instagram', $id)]); ?>
<div class="wrap">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　<a href="<?php echo esc_url(get_post_type_archive_link('pottery')); ?>">窯元紹介</a>　／　<?php the_title(); ?></p>
  <div class="detail">
    <?php if (has_post_thumbnail()) the_post_thumbnail('large', ['class' => 'main-ph', 'alt' => get_the_title()]); else echo '<div class="main-ph"></div>'; ?>
    <div class="body">
      <h1 class="h1" style="font-size:34px"><?php the_title(); ?></h1>
      <?php if (ok_field('status', $id) === '休業中') : ?><p class="eyebrow" style="margin-top:12px">現在休業中です</p><?php endif; ?>
      <?php if ($t = ok_field('intro_title', $id)) : ?><p style="margin:24px 0 0;font-family:var(--mincho);font-size:20px;color:var(--navy);letter-spacing:.1em"><?php echo esc_html($t); ?></p><?php endif; ?>
      <div style="margin-top:16px"><?php echo wpautop(esc_html(ok_field('intro', $id))); ?></div>
      <dl class="spec">
      <?php foreach ($rows as $k => $v) : if (!$v) continue;
        if ($k === '電話') $v = '<a href="tel:' . esc_attr(preg_replace('/\D/', '', $v)) . '">' . esc_html($v) . '</a>';
        elseif ($k === 'メール') $v = '<a href="mailto:' . esc_attr($v) . '">' . esc_html($v) . '</a>';
        elseif ($k === '展示場') $v = esc_html($v) . '　<a class="more" style="min-height:0;font-size:13px" href="' . esc_url(ok_map_url($id)) . '" target="_blank" rel="noopener">地図</a>';
        elseif ($k === 'ショップ') $v = esc_html($v) . '　<a class="more" style="min-height:0;font-size:13px" href="' . esc_url($closed) . '" target="_blank" rel="noopener">お知らせ</a><br>窯元のギャラリーは営業しています。お出かけの前に、お電話でご確認ください。';
        else $v = nl2br(esc_html($v)); ?>
        <div><dt><?php echo esc_html($k); ?></dt><dd><?php echo $v; ?></dd></div>
      <?php endforeach; ?>
      </dl>
      <?php if ($links) : ?><div class="kiln-out">
        <?php foreach ($links as $k => $u) : ?><a class="more" href="<?php echo esc_url($u); ?>" target="_blank" rel="noopener"><span><?php echo esc_html($k); ?></span><span aria-hidden="true">→</span></a><?php endforeach; ?>
      </div><?php endif; ?>
    </div>
  </div>
  <?php $imgs = array_filter(array_map(fn($n) => ok_field('photo_' . $n, $id), range(1, 12)));
  if ($imgs) : ?><div class="gallery">
    <?php foreach ($imgs as $img) echo wp_get_attachment_image(is_array($img) ? $img['ID'] : $img, 'medium_large'); ?>
  </div><?php endif; ?>
  <div style="margin:96px 0 120px"><a class="more" href="<?php echo esc_url(get_post_type_archive_link('pottery')); ?>">←　窯元紹介へ戻る</a></div>
</div>
<?php get_footer();
