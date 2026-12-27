(() => {
  const menu = document.getElementById('menu');
  document.querySelectorAll('[data-menu]').forEach(b => b.addEventListener('click', () => {
    const open = b.dataset.menu === 'open';
    menu.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
    document.querySelectorAll('[data-menu="open"]').forEach(x => x.setAttribute('aria-expanded', open));
  }));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') menu.classList.remove('open'), document.body.style.overflow = ''; });
  // ヘッダー：下にスクロールしたら隠し、上に戻すとグラデーションで出す
  const hdr = document.querySelector('.site-header');
  if (hdr) {
    const hero = document.querySelector('.hero');
    let last = scrollY, ticking = false;
    const update = () => {
      const y = scrollY, limit = hero ? hero.offsetHeight - 80 : 240;
      if (y <= limit) hdr.classList.remove('is-sticky', 'is-shown');
      else {
        hdr.classList.add('is-sticky');
        if (y < last - 4) hdr.classList.add('is-shown');
        else if (y > last + 4) hdr.classList.remove('is-shown');
      }
      last = y; ticking = false;
    };
    addEventListener('scroll', () => { if (!ticking) ticking = true, requestAnimationFrame(update); }, { passive: true });
    update();
  }
  // 地図（Googleマップ）は画面に近づいてから読み込む
  const maps = document.querySelectorAll('iframe[data-src]');
  if (maps.length) {
    const load = f => { f.src = f.dataset.src; f.removeAttribute('data-src'); };
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { load(e.target); io.unobserve(e.target); } }), { rootMargin: '300px 0px' });
      maps.forEach(f => io.observe(f));
    } else maps.forEach(load);
  }
  // 窯元一覧の絞り込み
  const tabs = document.querySelectorAll('.tabs [data-filter]');
  tabs.forEach(t => t.addEventListener('click', () => {
    tabs.forEach(x => x.setAttribute('aria-pressed', x === t));
    document.querySelectorAll('.kiln-card').forEach(c => {
      c.hidden = t.dataset.filter === 'shop' && c.dataset.shop !== '1';
    });
  }));
})();
