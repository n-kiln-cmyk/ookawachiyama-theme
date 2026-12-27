</main>
<footer class="site-footer"><div class="wrap">
  <div class="ftr-grid">
    <div>
      <img src="<?php echo esc_url(get_theme_file_uri('assets/logo-white.svg')); ?>" alt="鍋島藩窯 伊万里大川内山">
      <p class="ftr-addr">伊万里鍋島焼会館<br>〒848-0025 佐賀県伊万里市大川内町乙1806<br>TEL <a href="tel:0955237293">0955-23-7293</a><br>9:00〜17:00</p>
    </div>
    <?php // フッター：ハンバーガーと同じメニュー＋出店者向けページ
    $nav = wp_nav_menu(['theme_location' => 'global', 'container' => false, 'menu_class' => 'ftr-nav', 'fallback_cb' => 'ok_default_menu', 'echo' => false]);
    $shop = get_page_by_path(sanitize_title('出店者向けページ'));
    if ($shop) $nav = preg_replace('#</ul>\s*$#', '<li><a href="' . esc_url(get_permalink($shop)) . '">出店者向けページ</a></li></ul>', $nav);
    echo $nav; ?>
  </div>
  <p class="copy">© 伊万里鍋島焼協同組合</p>
</div></footer>
<?php wp_footer(); ?>
</body></html>
