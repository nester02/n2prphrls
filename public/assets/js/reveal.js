(() => {
  const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');
  if (!motion.matches || !('IntersectionObserver' in window)) return;

  const targets = document.querySelectorAll([
    '.is-home main > section:not(.hc-hero) h2', '.hc-stair__i', '.hc-card',
    '.hc-stage__media', '.hc-rail > li', '.hc-sheet'
  ].join(', '));

  const observer = new IntersectionObserver(entries => {
    for (const { target, isIntersecting } of entries) {
      if (!isIntersecting) continue;
      target.classList.replace('hc-reveal-ready', 'hc-reveal-in');
      observer.unobserve(target);
    }
  }, { rootMargin: '0px 0px -7% 0px', threshold: 0.06 });

  for (const target of targets) {
    target.classList.add('hc-reveal-ready');
    observer.observe(target);
  }
})();
