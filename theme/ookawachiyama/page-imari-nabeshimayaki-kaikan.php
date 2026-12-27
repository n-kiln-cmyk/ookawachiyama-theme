<?php
/**
 * 伊万里鍋島焼会館（固定ページ「imari-nabeshimayaki-kaikan」専用。本文欄は使わない）
 */
get_header(); the_post();
$u = 'https://imari-ookawachiyama.com/wp1/wp-content/uploads/';
$addr = '佐賀県伊万里市大川内町乙1806';
$parking = ok_front('access_parking'); $bus = ok_front('access_bus');
$kilns_url = get_post_type_archive_link('pottery') ?: home_url('/pottery/'); ?>
<article class="wrap hist kaikan">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　伊万里鍋島焼会館</p>
  <p class="eyebrow" style="margin-top:32px">SHOP &amp; CAFE</p>
  <h1 class="h1">伊万里鍋島焼会館</h1>
  <p class="lead">大川内山の入口にある、伊万里鍋島焼協同組合の展示販売所です。窯元の器を一度に見比べられ、喫茶では組合員の器でコーヒーや軽食を楽しめます。</p>

  <figure class="kaikan-hero"><img src="<?php echo esc_url($u . '2021/03/nabeshimayaki-kaikan03.jpg'); ?>" alt="伊万里鍋島焼会館の館内" width="600" height="400" fetchpriority="high"></figure>

  <section class="hist-sec">
    <h2>展示・販売</h2>
    <div>
      <p>鍋島青磁・鍋島染付・色鍋島をはじめ、大川内山の窯元の焼き物を展示し、販売しています。どの窯元を訪ねるか決める前に、まずここで作風を見比べるのがおすすめです。</p>
      <p>お菓子やお茶など、お土産品も扱っています。</p>
      <p style="margin-top:24px"><a class="more" href="<?php echo esc_url($kilns_url); ?>">窯元一覧へ　→</a></p>
    </div>
  </section>

  <section class="hist-sec">
    <h2>喫茶</h2>
    <div>
      <p>天然水で淹れたコーヒーを、好みのカップを選んで楽しめます。昼食に軽食も用意しています。使っている器は、すべて組合員がつくったものです。</p>
      <div class="kaikan-grid">
        <?php foreach (['2021/03/nabeshimayakikaikan-cafe01.jpg', '2021/03/nabeshimayakikaikan-cafe02.jpg', '2021/03/nabeshimayakikaikan-cafe03.jpg', '2021/03/nabeshimayakikaikan-cafe04.jpg'] as $f) : ?><img src="<?php echo esc_url($u . $f); ?>" alt="伊万里鍋島焼会館の喫茶" width="600" height="400" loading="lazy"><?php endforeach; ?>
      </div>
      <dl class="kaikan-menu">
        <div><dt>ビーフカレー（サラダ付き）</dt><dd>1,200円</dd></div>
        <div><dt>チャーハン（サラダ付き）</dt><dd>1,200円</dd></div>
        <div><dt>ホットコーヒー</dt><dd>600円</dd></div>
      </dl>
    </div>
  </section>

  <section class="hist-sec">
    <h2>ご案内</h2>
    <div>
      <dl class="kaikan-info">
        <div><dt>住所</dt><dd>〒848-0025 <?php echo esc_html($addr); ?></dd></div>
        <div><dt>営業時間</dt><dd>9:00〜17:00</dd></div>
        <div><dt>定休日</dt><dd>不定休</dd></div>
        <div><dt>電話</dt><dd><a href="tel:0955237293">0955-23-7293</a></dd></div>
        <?php if ($parking) : ?><div><dt>駐車場</dt><dd><?php echo nl2br(esc_html($parking)); ?></dd></div><?php endif; ?>
        <?php if ($bus) : ?><div><dt>バス</dt><dd><?php echo nl2br(esc_html($bus)); ?></dd></div><?php endif; ?>
      </dl>
      <iframe class="map" loading="lazy" title="伊万里鍋島焼会館の地図" data-src="https://www.google.com/maps?q=<?php echo rawurlencode('伊万里鍋島焼会館 ' . $addr); ?>&output=embed"></iframe>
      <p style="margin-top:16px"><a class="more" href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode('伊万里鍋島焼会館'); ?>" target="_blank" rel="noopener">Googleマップで開く　→</a></p>
    </div>
  </section>
</article>
<script type="application/ld+json"><?php echo wp_json_encode([
	'@context' => 'https://schema.org', '@type' => 'Store', 'name' => '伊万里鍋島焼会館', 'url' => get_permalink(),
	'telephone' => '+81-955-23-7293', 'image' => $u . '2021/03/nabeshimayaki-kaikan03.jpg',
	'address' => ['@type' => 'PostalAddress', 'postalCode' => '848-0025', 'addressRegion' => '佐賀県', 'addressLocality' => '伊万里市', 'streetAddress' => '大川内町乙1806', 'addressCountry' => 'JP'],
	'openingHours' => 'Mo-Su 09:00-17:00', 'parentOrganization' => ['@type' => 'Organization', 'name' => '伊万里鍋島焼協同組合'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php get_footer();
