(() => {
  const top = document.querySelector('.hc-top');
  if (top) {
    const onScroll = () => top.classList.toggle('is-stuck', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  const menu = document.getElementById('hc-menu');
  if (menu) {
    document.querySelectorAll('.hc-nav a').forEach((a) => a.addEventListener('click', () => { menu.checked = false; }));
    window.addEventListener('keydown', (e) => { if (e.key === 'Escape') menu.checked = false; });
  }
})();
