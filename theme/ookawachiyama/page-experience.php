<?php
/**
 * 体験・見学（固定ページ「experience」専用。本文欄は使わない）
 * 料金は各施設の公式ページに任せる（ここに書くと改定のたびに古くなるため）
 */
get_header(); the_post();
$u = 'https://imari-ookawachiyama.com/wp1/wp-content/uploads/';
$items = [
	[
		'id' => 'etsuke', 'title' => '絵付け体験', 'place' => '伊万里・有田焼伝統産業会館',
		'img' => '2021/03/77ac36009adb4d0232aae0b7304914e2.jpg',
		'text' => '湯のみ・そば猪口・皿・茶碗・マグカップなどから器を選んで絵付けをします。夏は風鈴も選べます。焼き上がった器は配送します（送料は別）。',
		'info' => ['場所' => '伊万里市大川内町丙221-2', '電話' => '<a href="tel:0955226333">0955-22-6333</a>', '受付' => '9:00〜16:00', '所要時間' => '30分〜1時間ほど', '予約' => '10名以上は事前予約'],
		'link' => ['料金・予約', 'https://imari-toujiki.or.jp/painting-workshop/'],
	],
	[
		'id' => 'rokuro', 'title' => 'ろくろ体験', 'place' => '鍋島藩窯百撰',
		'img' => '2026/04/fitpadformatjpegw1200h630.jpg',
		'text' => 'ろくろで器づくりを体験できます。2名以上から受け付けていて、団体でも利用できます。',
		'info' => ['電話' => '<a href="tel:09057442114">090-5744-2114</a>', '所要時間' => '1人あたり30分〜1時間ほど', '予約' => '要予約（2名以上）'],
		'link' => ['料金・予約', 'https://nabeshimahanyo-hyakusen.jp/rokuro/'],
	],
	[
		'id' => 'kengaku', 'title' => '工場見学', 'place' => '畑萬陶苑',
		'img' => '2021/02/hataman-store-img01.jpg',
		'text' => '窯元の工場を見学できます。日時や内容は、事前にお問い合わせください。',
		'info' => ['場所' => '伊万里市大川内町乙1820', '電話' => '<a href="tel:0955232784">0955-23-2784</a>', '受付' => '平日のみ', '予約' => '要予約'],
		'link' => ['お問い合わせ', 'https://hataman.jp/contact/'],
	],
]; ?>
<article class="wrap hist exp">
  <p class="crumb"><a href="<?php echo esc_url(home_url('/')); ?>">トップ</a>　／　体験・見学</p>
  <p class="eyebrow" style="margin-top:32px">EXPERIENCE</p>
  <h1 class="h1">体験・見学</h1>
  <p class="lead">大川内山では、絵付けやろくろで器づくりを体験したり、窯元の仕事場を見学したりできます。料金や空き状況は、各施設のページで確かめてください。</p>
  <nav class="mi-nav"><?php foreach ($items as $it) : ?><a href="#<?php echo esc_attr($it['id']); ?>"><?php echo esc_html($it['title']); ?></a><?php endforeach; ?></nav>

  <?php foreach ($items as $it) : ?>
  <section class="hist-sec" id="<?php echo esc_attr($it['id']); ?>">
    <h2><?php echo esc_html($it['title']); ?><span class="exp-place"><?php echo esc_html($it['place']); ?></span></h2>
    <div>
      <img class="exp-img" src="<?php echo esc_url($u . $it['img']); ?>" alt="<?php echo esc_attr($it['title'] . '（' . $it['place'] . '）'); ?>" loading="lazy">
      <p style="margin-top:24px"><?php echo esc_html($it['text']); ?></p>
      <dl class="kaikan-info"><?php foreach ($it['info'] as $k => $v) : ?><div><dt><?php echo esc_html($k); ?></dt><dd><?php echo wp_kses($v, ['a' => ['href' => []]]); ?></dd></div><?php endforeach; ?></dl>
      <p style="margin-top:16px"><a class="more" href="<?php echo esc_url($it['link'][1]); ?>" target="_blank" rel="noopener"><?php echo esc_html($it['link'][0]); ?>　→</a></p>
    </div>
  </section>
  <?php endforeach; ?>
</article>
<?php get_footer();
