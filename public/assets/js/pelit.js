(() => {
  document.querySelectorAll('[data-strip]').forEach((l) => {
    const sec = l.closest('section') || document;
    const step = () => { const c = l.querySelector('.hc-card'); return (c ? c.getBoundingClientRect().width : 280) + 24; };
    const prev = sec.querySelector('[data-strip-prev]');
    const next = sec.querySelector('[data-strip-next]');
    if (prev) prev.addEventListener('click', () => l.scrollBy({ left: -step() * 2, behavior: 'smooth' }));
    if (next) next.addEventListener('click', () => l.scrollBy({ left: step() * 2, behavior: 'smooth' }));
  });
})();
