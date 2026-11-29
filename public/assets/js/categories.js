(() => {
  const section = document.querySelector('#kokeile');
  if (!section) return;
  const list = section.querySelector('[data-category-list]');
  const links = Array.from(list.querySelectorAll('[data-category]'));
  const panels = section.querySelectorAll('[data-category-panel]');
  let current = 0;

  function select(index) {
    current = (index + links.length) % links.length;
    const selected = links[current];
    for (const link of links) {
      link.classList.toggle('is-on', link === selected);
      if (link === selected) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    }
    for (const panel of panels) panel.hidden = panel.dataset.categoryPanel !== selected.dataset.category;
    const offset = selected.getBoundingClientRect().top - list.getBoundingClientRect().top;
    list.scrollBy({ top: offset, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
  }

  links.forEach((link, index) => link.addEventListener('click', event => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    select(index);
  }));
  section.querySelector('[data-rail-prev]').addEventListener('click', () => select(current - 1));
  section.querySelector('[data-rail-next]').addEventListener('click', () => select(current + 1));
})();
