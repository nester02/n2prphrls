(() => {
  const motion = window.matchMedia('(prefers-reduced-motion: no-preference)');
  if (!motion.matches || !('IntersectionObserver' in window)) return;

  const hero = document.querySelector('.hc-hero--home');
  if (!hero) return;
  const title = hero.querySelector('h1');
  // Keep the two lines and the spaces between words intact for wrapping and speech.
  title.setAttribute('aria-label', title.innerText.replace(/\s+/g, ' ').trim());
  for (const node of Array.from(title.childNodes)) {
    if (node.nodeType !== Node.TEXT_NODE) continue;
    const line = document.createDocumentFragment();
    for (const word of node.textContent.split(/(\s+)/)) {
      if (!word.trim()) {
        line.append(word);
        continue;
      }
      const group = document.createElement('span');
      group.className = 'hc-title-word';
      group.setAttribute('aria-hidden', 'true');
      for (const [index, character] of Array.from(word).entries()) {
        const letter = document.createElement('span');
        letter.textContent = character;
        letter.style.setProperty('--beat', (index % 5) * 26 + 'ms');
        group.append(letter);
      }
      line.append(group);
    }
    node.replaceWith(line);
  }
  hero.classList.add('hc-hero-enter');
})();
