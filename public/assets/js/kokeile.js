(() => {
  const GB = 'https://gamesnacks.com/games/';
  const mkFrame = (id, name) => {
    const f = document.createElement('iframe');
    f.title = name;
    f.allow = 'fullscreen; autoplay';
    f.setAttribute('referrerpolicy', 'no-referrer');
    f.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-pointer-lock');
    f.src = GB + id;
    return f;
  };
  const dropFrame = (box) => {
    const f = box && box.querySelector('iframe');
    if (f) { f.src = 'about:blank'; f.remove(); }
  };

  const dlg = document.querySelector('[data-dlg]');
  const dlgStage = dlg && dlg.querySelector('[data-dlg-stage]');
  const dlgName = dlg && dlg.querySelector('[data-dlg-name]');
  const openWin = (id, name) => {
    if (!dlg || typeof dlg.showModal !== 'function') { window.open(GB + id, '_blank', 'noopener'); return; }
    dropFrame(dlgStage);
    if (dlgName) dlgName.textContent = name;
    dlg.showModal();
    dlgStage.append(mkFrame(id, name));
  };
  if (dlg) {
    dlg.addEventListener('close', () => dropFrame(dlgStage));
    dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
    const x = dlg.querySelector('[data-dlg-x]');
    if (x) x.addEventListener('click', () => dlg.close());
  }

  document.querySelectorAll('[data-stage]').forEach((stage) => {
    const wrap = stage.parentElement;
    const frame = stage.querySelector('[data-stage-frame]');
    const live = wrap.querySelector('[data-stage-live]');
    const nameEl = wrap.querySelector('[data-stage-name]');
    const rail = wrap.querySelector('[data-rail]');
    const cur = () => ({ id: stage.dataset.game, name: stage.dataset.name });
    const start = () => {
      const g = cur();
      if (!g.id) return;
      dropFrame(frame);
      frame.append(mkFrame(g.id, g.name));
      stage.classList.add('is-live');
      if (live) live.hidden = false;
    };
    const stop = () => {
      dropFrame(frame);
      stage.classList.remove('is-live');
      if (live) live.hidden = true;
    };
    const play = wrap.querySelector('[data-stage-play]');
    if (play) play.addEventListener('click', start);
    const closeB = wrap.querySelector('[data-stage-close]');
    if (closeB) closeB.addEventListener('click', stop);
    wrap.querySelectorAll('[data-stage-win]').forEach((b) => b.addEventListener('click', () => {
      const g = cur();
      stop();
      openWin(g.id, g.name);
    }));
    if (rail) {
      const btns = [...rail.querySelectorAll('[data-game]')];
      btns.forEach((b) => b.addEventListener('click', () => {
        btns.forEach((o) => { o.classList.toggle('is-on', o === b); o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
        stage.dataset.game = b.dataset.game;
        stage.dataset.name = b.dataset.name;
        if (nameEl) nameEl.textContent = b.dataset.name;
        stage.querySelectorAll('[data-sch]').forEach((s) => { s.hidden = s.dataset.sch !== b.dataset.key; });
        if (stage.classList.contains('is-live')) start();
      }));
      const step = () => { const f = rail.querySelector('li'); return f ? f.getBoundingClientRect().height + 14 : 160; };
      const rp = wrap.querySelector('[data-rail-prev]');
      const rn = wrap.querySelector('[data-rail-next]');
      if (rp) rp.addEventListener('click', () => rail.scrollBy({ top: -step(), behavior: 'smooth' }));
      if (rn) rn.addEventListener('click', () => rail.scrollBy({ top: step(), behavior: 'smooth' }));
    }
  });
  document.querySelectorAll('[data-stage-jump]').forEach((b) => b.addEventListener('click', () => {
    const st = document.querySelector('[data-stage]');
    if (!st) return;
    st.scrollIntoView({ behavior: 'auto', block: 'center' });
    const play = st.querySelector('[data-stage-play]');
    if (play && !st.classList.contains('is-live')) play.focus({ preventScroll: true });
  }));
})();
