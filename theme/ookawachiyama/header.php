<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open();
$logo = is_front_page() ? 'logo-white.svg' : 'logo-navy.svg';
$ig = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>'; ?>
<header class="site-header">
  <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>"><img class="logo-main no-lazyload" data-skip-lazy="1" width="222" height="474" src="<?php echo esc_url(get_theme_file_uri('assets/' . $logo)); ?>" alt="鍋島藩窯 伊万里大川内山"><?php if (is_front_page()) : ?><img class="logo-alt no-lazyload" data-skip-lazy="1" width="222" height="474" src="<?php echo esc_url(get_theme_file_uri('assets/logo-navy.svg')); ?>" alt=""><?php endif; ?></a>
  <div class="hdr-tools">
    <nav class="hdr-lang" aria-label="Language" hidden><?php foreach (['en' => 'English', 'ko' => '한국어', 'zh-TW' => '中文'] as $l => $t) echo '<a class="hdr-en" href="' . esc_url(ok_en_url($l)) . '" hreflang="' . $l . '" lang="' . $l . '" data-lang="' . substr($l, 0, 2) . '" hidden>' . $t . '</a>'; ?></nav>
    <script>(function(n){var ls=(navigator.languages&&navigator.languages.length?navigator.languages:[navigator.language||'ja']).map(function(l){return String(l).toLowerCase().slice(0,2);});if(ls[0]==='ja')return;var pick='en';for(var i=0;i<ls.length;i++){if(ls[i]==='ko'||ls[i]==='zh'||ls[i]==='en'){pick=ls[i];break;}}var a=n.querySelector('[data-lang="'+pick+'"]');if(a){a.hidden=false;n.hidden=false;}})(document.currentScript.previousElementSibling);</script>
    <a class="icon-btn" href="https://www.instagram.com/nabeshimayaki/" aria-label="Instagram"><?php echo $ig; ?></a>
    <button class="icon-btn" data-menu="open" aria-controls="menu" aria-expanded="false" aria-label="メニューを開く"><svg width="22" height="15" viewBox="0 0 22 15" stroke="currentColor" stroke-width="1.6"><path d="M0 1h22M0 7.5h22M0 14h22"/></svg></button>
  </div>
</header>
<div class="gnav" id="menu" role="dialog" aria-modal="true" aria-label="メニュー">
  <div class="menu-top">
    <a href="<?php echo esc_url(home_url('/')); ?>"><img class="no-lazyload" data-skip-lazy="1" width="222" height="474" src="<?php echo esc_url(get_theme_file_uri('assets/logo-white.svg')); ?>" alt="鍋島藩窯 伊万里大川内山"></a>
    <button class="icon-btn" data-menu="close" aria-label="メニューを閉じる"><svg width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path d="M2 2l20 20M22 2L2 22"/></svg></button>
  </div>
  <nav><?php wp_nav_menu(['theme_location' => 'global', 'container' => false, 'menu_class' => 'gnav-list', 'fallback_cb' => 'ok_default_menu']); ?></nav>
  <div style="display:flex;justify-content:center;gap:32px;font-size:13px;letter-spacing:.12em">
    <a href="https://www.instagram.com/nabeshimayaki/">Instagram</a>
    <button data-menu="close" style="background:none;border:0;color:#fff;font:inherit;cursor:pointer">閉じる</button>
  </div>
</div>
<main>
