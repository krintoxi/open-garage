// Small UI helpers: tabs, lightbox, confirm buttons, auto-sum costs.
document.addEventListener('click', (e) => {
  const t = e.target.closest('[data-tab]');
  if (t) {
    const group = t.closest('.tabs');
    group.querySelectorAll('button').forEach(b => b.classList.toggle('active', b === t));
    const root = group.parentElement;
    root.querySelectorAll(':scope > .tabpane').forEach(p => p.classList.toggle('active', p.dataset.pane === t.dataset.tab));
    return;
  }
  const img = e.target.closest('.photos img, img[data-zoom]');
  if (img) {
    const lb = document.getElementById('lightbox');
    lb.querySelector('img').src = img.dataset.full || img.src;
    lb.hidden = false;
    return;
  }
  if (e.target.closest('#lightbox')) { document.getElementById('lightbox').hidden = true; return; }
  const c = e.target.closest('[data-confirm]');
  if (c && !confirm(c.dataset.confirm)) { e.preventDefault(); }
});
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { const lb = document.getElementById('lightbox'); if (lb) lb.hidden = true; } });

// parts + labor -> total
document.querySelectorAll('form[data-costsum]').forEach(f => {
  const p = f.querySelector('[name=parts_cost]'), l = f.querySelector('[name=labor_cost]'), t = f.querySelector('[name=cost]');
  if (!p || !l || !t) return;
  const sum = () => { const a = parseFloat(p.value) || 0, b = parseFloat(l.value) || 0; if (a || b) t.value = (a + b).toFixed(2); };
  p.addEventListener('input', sum); l.addEventListener('input', sum);
});

// Pre-fill "today" on empty date inputs marked data-today
document.querySelectorAll('input[type=date][data-today]').forEach(i => { if (!i.value) i.value = new Date().toISOString().slice(0, 10); });

// Upload limits (set on <body> by layout.php from the server's PHP settings). Over the limit, PHP would
// silently drop files past the count, or reject the whole form when it is too big, so stop it here with a reason.
(() => {
  const d = document.body.dataset, maxFiles = +d.maxFiles || 0, maxFile = +d.maxFileBytes || 0, maxTotal = +d.maxTotalBytes || 0;
  const mb = (b) => Math.round(b / 1048576) + ' MB';
  const problem = (files) => {
    if (maxFiles && files.length > maxFiles) return 'You picked ' + files.length + ' files, but at most ' + maxFiles + ' can be uploaded at once. Pick ' + maxFiles + ' or fewer and upload the rest in another batch.';
    const big = maxFile ? files.find(f => f.size > maxFile) : null;
    if (big) return big.name + ' is ' + mb(big.size) + '; the limit is ' + mb(maxFile) + ' per file.';
    const total = files.reduce((s, f) => s + f.size, 0);
    if (maxTotal && total > maxTotal) return 'These files add up to ' + mb(total) + ', but at most ' + mb(maxTotal) + ' can be uploaded at once. Upload them in smaller batches.';
    return '';
  };
  document.addEventListener('change', (e) => {
    const i = e.target;
    if (!(i instanceof HTMLInputElement) || i.type !== 'file' || !i.files) return;
    const msg = problem(Array.from(i.files));
    if (msg) { alert(msg); i.value = ''; }
  });
  document.addEventListener('submit', (e) => {
    const files = [];
    e.target.querySelectorAll('input[type=file]').forEach(i => files.push(...Array.from(i.files || [])));
    const msg = files.length ? problem(files) : '';
    if (msg) { alert(msg); e.preventDefault(); }
  });
})();

// Phones: tables stack into one block per row (app.css), so give each cell its column name to show as a label.
document.querySelectorAll('table').forEach(t => {
  const heads = Array.from(t.querySelectorAll('thead th')).map(th => th.textContent.trim());
  if (!heads.length) return;
  t.querySelectorAll('tbody tr').forEach(tr => {
    let col = 0;
    Array.from(tr.children).forEach(td => { if (heads[col] && !td.hasAttribute('data-label')) td.setAttribute('data-label', heads[col]); col += td.colSpan || 1; });
  });
});

// Phones: the nav is one sideways-scrolling row; bring the current page's link into view (without moving the page).
(() => {
  const nav = document.querySelector('.side nav'), a = nav && nav.querySelector('a.active');
  if (!a || nav.scrollWidth <= nav.clientWidth) return;
  nav.scrollLeft += a.getBoundingClientRect().left - nav.getBoundingClientRect().left - (nav.clientWidth - a.offsetWidth) / 2;
})();

// Tilt: the showroom vehicle and garage cards lean toward the pointer (or the phone's tilt).
(() => {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const stage = document.querySelector('[data-stage]'), car = stage && stage.querySelector('[data-tilt]');
  const lean = (el, x, y, max, base) => { el.style.transform = `${base} rotateY(${(x * max).toFixed(2)}deg) rotateX(${(-y * max * 0.6).toFixed(2)}deg)`; };
  if (car) {
    const base = 'translate(-50%,-50%)';
    stage.addEventListener('pointermove', e => { const r = stage.getBoundingClientRect(); lean(car, (e.clientX - r.left) / r.width * 2 - 1, (e.clientY - r.top) / r.height * 2 - 1, 12, base); });
    stage.addEventListener('pointerleave', () => { car.style.transform = base; });
    addEventListener('deviceorientation', e => { if (e.gamma == null) return; lean(car, Math.max(-1, Math.min(1, e.gamma / 30)), Math.max(-1, Math.min(1, (e.beta - 45) / 40)), 10, base); });
  }
  document.querySelectorAll('.vcard[data-tilt]').forEach(c => {
    c.addEventListener('pointermove', e => { const r = c.getBoundingClientRect(); lean(c, (e.clientX - r.left) / r.width * 2 - 1, (e.clientY - r.top) / r.height * 2 - 1, 7, 'translateY(-3px)'); });
    c.addEventListener('pointerleave', () => { c.style.transform = ''; });
  });
})();

// Add-vehicle wizard: 1 what you drive (pick or VIN), 2 photo, 3 what's going on.
(() => {
  const form = document.querySelector('[data-vehicle-add]'); if (!form) return;
  const $ = s => form.querySelector(s), $$ = s => [...form.querySelectorAll(s)];
  const steps = $$('.wz-step'), dots = [...document.querySelectorAll('.wz-steps li')];
  let cur = 1;
  const show = (n, scroll = true) => {
    cur = n;
    steps.forEach(s => { s.hidden = +s.dataset.step !== n; });
    dots.forEach(d => d.classList.toggle('on', +d.dataset.dot <= n));
    if (scroll) form.closest('.wizard').scrollIntoView({ block: 'start', behavior: 'smooth' });
  };
  const kind = () => (form.querySelector('[name=kind]:checked') || {}).value || 'car';
  const two = () => ['scooter', 'motorcycle'].includes(kind());
  const makeSel = $('[data-make]'), makeTxt = $('[data-make-text]'), modelSel = $('[data-model]'), modelTxt = $('[data-model-text]'), yearSel = $('[data-year]');
  const opt = (v, t) => { const o = document.createElement('option'); o.value = v; o.textContent = t ?? v; return o; };
  const getJSON = u => fetch(u, { credentials: 'same-origin' }).then(r => r.json());

  function resetModels(msg) {
    modelSel.replaceChildren(opt('', msg || 'Pick year and make first'));
    modelSel.disabled = true; modelTxt.hidden = true; modelTxt.value = '';
  }
  async function loadMakes() {
    const r = await getJSON('index.php?p=vpic&what=makes&kind=' + kind()).catch(() => ({ makes: [] }));
    makeSel.replaceChildren(opt('', 'Make'), ...r.makes.map(m => opt(m)), opt('__other', 'Other / not listed…'));
    makeTxt.hidden = true; makeTxt.value = ''; resetModels();
  }
  async function loadModels() {
    const make = makeSel.value === '__other' ? makeTxt.value.trim() : makeSel.value, year = yearSel.value;
    if (!make || !year) return resetModels();
    resetModels('Loading models…');
    const r = await getJSON(`index.php?p=vpic&what=models&kind=${kind()}&make=${encodeURIComponent(make)}&year=${year}`).catch(() => ({ models: [] }));
    modelSel.replaceChildren(opt('', r.models.length ? 'Model' : 'No list for this one; type it'), ...r.models.map(m => opt(m)), opt('__other', 'Other / not listed…'));
    modelSel.disabled = false;
    if (!r.models.length) { modelSel.value = '__other'; modelTxt.hidden = false; }
  }
  makeSel.addEventListener('change', () => {
    makeTxt.hidden = makeSel.value !== '__other';
    if (makeSel.value !== '__other') makeTxt.value = makeSel.value; else { makeTxt.value = ''; makeTxt.focus(); }
    loadModels();
  });
  makeTxt.addEventListener('change', loadModels);
  yearSel.addEventListener('change', loadModels);
  modelSel.addEventListener('change', () => {
    modelTxt.hidden = modelSel.value !== '__other';
    if (modelSel.value !== '__other') modelTxt.value = modelSel.value; else { modelTxt.value = ''; modelTxt.focus(); }
  });
  const syncKind = () => {
    $$('.quick-pick [data-car-only="1"]').forEach(l => { l.hidden = two(); if (two()) l.querySelector('input').checked = false; });
  };
  $$('[name=kind]').forEach(r => r.addEventListener('change', () => { loadMakes(); syncKind(); }));

  // Tabs: pick from a list, or the VIN
  $$('.wz-tabs button').forEach(b => b.addEventListener('click', () => {
    $$('.wz-tabs button').forEach(x => x.classList.toggle('on', x === b));
    $$('[data-pane]').forEach(p => { p.hidden = p.dataset.pane !== b.dataset.tab; });
  }));

  // VIN lookup fills everything it can (typed, or from the scan buttons)
  const vin = $('[data-vin]'), out = $('[data-vin-result]');
  form.dataset.idscanCustom = '1';
  form.addEventListener('idscan', e => {
    const r = e.detail;
    if (r.plate && form.elements.plate) form.elements.plate.value = r.plate;
    if (!r.vin) return;
    vin.value = r.vin;
    $$('.wz-tabs button').forEach(x => x.classList.toggle('on', x.dataset.tab === 'vin'));
    $$('[data-pane]').forEach(p => { p.hidden = p.dataset.pane !== 'vin'; });
    applyVin(r);
  });
  $('[data-vin-lookup]').addEventListener('click', async () => {
    out.className = 'vin-result muted'; out.textContent = 'Looking up…';
    try { applyVin(await getJSON('index.php?p=vin&vin=' + encodeURIComponent(vin.value.trim().toUpperCase()))); }
    catch (e) { out.className = 'vin-result err'; out.textContent = 'Could not reach the VIN service. Pick it from the list instead.'; }
  });
  function applyVin(r) {
    {
      if (r.error && !r.make) { out.className = 'vin-result err'; out.textContent = r.error; return; }
      if (r.kind) { const k = form.querySelector(`[name=kind][value="${r.kind}"]`); if (k) { k.checked = true; syncKind(); } }
      ['trim', 'engine', 'transmission'].forEach(k => { if (r[k]) form.elements[k].value = r[k]; });
      if (r.year) yearSel.value = r.year;
      makeSel.replaceChildren(opt('__other', r.make || 'Make')); makeTxt.hidden = false; makeTxt.value = r.make || '';
      modelSel.replaceChildren(opt('__other', r.model || 'Model')); modelSel.disabled = false; modelTxt.hidden = false; modelTxt.value = r.model || '';
      out.className = 'vin-result ok';
      out.textContent = 'Found: ' + [r.year, r.make, r.model, r.trim].filter(Boolean).join(' ') + (r.engine ? ' · ' + r.engine : '') + (r.factory ? ' · built by ' + r.factory : '') + (r.error ? '. ' + r.error : '') + '. Tap Next.';
    }
  }

  // Photo preview
  const photo = $('[data-photo]'), prev = $('[data-preview]');
  photo.addEventListener('change', () => {
    const f = photo.files[0]; if (!f) return;
    if (/^image\/(jpeg|png|webp|gif)$/.test(f.type)) { prev.src = URL.createObjectURL(f); prev.hidden = false; form.querySelector('.snap-empty').hidden = true; }
    else form.querySelector('.snap-empty b').textContent = '📷 ' + f.name + ' (ready)';
    $('[data-skip]').hidden = true; $('[data-photo-next]').hidden = false;
  });

  // Navigation, with a light check on step 1
  $$('[data-next]').forEach(b => b.addEventListener('click', () => {
    if (cur === 1) {
      if (makeSel.value && makeSel.value !== '__other') makeTxt.value = makeSel.value;
      if (modelSel.value && modelSel.value !== '__other') modelTxt.value = modelSel.value;
      if (!makeTxt.value.trim() || !modelTxt.value.trim()) {
        if (!makeTxt.value.trim() && makeSel.value === '__other') makeTxt.hidden = false;
        if (!modelSel.disabled) modelTxt.hidden = modelSel.value !== '__other' && !!modelSel.value;
        alert('Pick (or type) the make and model first.');
        return;
      }
    }
    show(cur + 1);
  }));
  $$('[data-back]').forEach(b => b.addEventListener('click', () => show(cur - 1)));
  form.addEventListener('submit', () => {
    const btn = form.querySelector('[type=submit]');
    btn.disabled = true;
    btn.textContent = photo.files.length ? 'Adding… making your showroom photo' : 'Adding…';
  });
  show(1, false); loadMakes(); syncKind();
})();

// Bottom sheets (Quick add, Menu): open, close on backdrop tap / Close / Escape.
(() => {
  document.querySelectorAll('[data-sheet-open]').forEach(b => b.addEventListener('click', () => {
    const d = document.getElementById('sheet-' + b.dataset.sheetOpen);
    if (d && typeof d.showModal === 'function') d.showModal();
  }));
  document.querySelectorAll('dialog.sheet').forEach(d => {
    d.addEventListener('click', e => { if (e.target === d || e.target.closest('[data-sheet-close]')) d.close(); });
  });
})();

// Copy-to-clipboard buttons and the phone's share menu.
(() => {
  document.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copy); const t = b.textContent; b.textContent = 'Copied ✓'; setTimeout(() => { b.textContent = t; }, 1600); }
    catch { const i = b.parentElement.querySelector('input'); if (i) { i.select(); document.execCommand('copy'); } }
  }));
  document.querySelectorAll('[data-select-all]').forEach(i => i.addEventListener('focus', () => i.select()));
  document.querySelectorAll('[data-share-url]').forEach(b => {
    if (!navigator.share) return;
    b.hidden = false;
    b.addEventListener('click', () => navigator.share({ title: b.dataset.shareTitle, url: b.dataset.shareUrl }).catch(() => {}));
  });
})();

// Weekly recall check runs in the background; reload only when something new turns up.
(() => {
  if (!document.querySelector('[data-recalls-sync]')) return;
  fetch('index.php?p=recalls_sync', { credentials: 'same-origin' }).then(r => r.json()).then(j => { if (j && j.new > 0) location.reload(); }).catch(() => {});
})();

// Installable app: service worker, the browser's install prompt, and the iPhone "Add to Home Screen" tip.
(() => {
  if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
    navigator.serviceWorker.register('sw.js').catch(() => {});
  }
  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone;
  const tip = document.querySelector('[data-install-tip]');
  if (!tip || standalone) return;
  const ios = /iphone|ipad|ipod/i.test(navigator.userAgent) && !/crios|fxios/i.test(navigator.userAgent);
  if (ios) { tip.hidden = false; tip.querySelector('[data-ios-tip]').hidden = false; }
  let deferred = null;
  addEventListener('beforeinstallprompt', e => {
    e.preventDefault(); deferred = e;
    tip.hidden = false; const b = tip.querySelector('[data-install]'); b.hidden = false;
    b.onclick = async () => { deferred.prompt(); await deferred.userChoice.catch(() => {}); deferred = null; tip.hidden = true; };
  });
})();

// Diagnosis: per-code tabs (Overview / DIY / Mechanic / Videos) and in-app YouTube results + player.
(() => {
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const player = () => document.getElementById('ytplayer');
  const play = id => {
    const p = player(); if (!p) return;
    p.querySelector('iframe').src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0';
    p.hidden = false;
  };
  document.addEventListener('click', e => {
    const p = player();
    if (p && !p.hidden && (e.target === p || e.target.closest('#ytplayer button'))) { p.hidden = true; p.querySelector('iframe').src = 'about:blank'; }
    const v = e.target.closest('[data-yt-id]');
    if (v) { e.preventDefault(); play(v.dataset.ytId); }
  });
  document.addEventListener('keydown', e => { const p = player(); if (e.key === 'Escape' && p && !p.hidden) { p.hidden = true; p.querySelector('iframe').src = 'about:blank'; } });
  async function loadVideos(q, out) {
    out.innerHTML = '<p class="muted">Loading videos…</p>';
    try {
      const r = await fetch('index.php?p=yt&q=' + encodeURIComponent(q), { credentials: 'same-origin' }).then(r => r.json());
      if (!r.items || !r.items.length) {
        out.innerHTML = '<p class="muted">' + (r.nokey ? 'In-app video search is not switched on here yet.' : 'No videos found in the app.') + '</p><a class="btn sm" target="_blank" rel="noopener" href="' + esc(r.fallback) + '">Search YouTube for “' + esc(q) + '” ↗</a>';
        return;
      }
      out.innerHTML = r.items.map(v => '<a class="yt" href="https://www.youtube.com/watch?v=' + esc(v.id) + '" data-yt-id="' + esc(v.id) + '"><img loading="lazy" src="' + esc(v.thumb) + '" alt=""><b>' + esc(v.title) + '</b><small>' + esc(v.channel) + '</small></a>').join('')
        + '<a class="btn sm ghost yt-more" target="_blank" rel="noopener" href="' + esc(r.fallback) + '">More on YouTube ↗</a>';
    } catch { out.innerHTML = '<a class="btn sm" target="_blank" rel="noopener" href="https://www.youtube.com/results?search_query=' + encodeURIComponent(q) + '">Search YouTube ↗</a>'; }
  }
  document.querySelectorAll('.dtabs').forEach(tabs => {
    const card = tabs.closest('.dcode');
    tabs.querySelectorAll('button').forEach(b => b.addEventListener('click', () => {
      tabs.querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b));
      card.querySelectorAll('.dpane').forEach(p => { p.hidden = p.dataset.pane !== b.dataset.dtab; });
      if (b.dataset.yt && !b.dataset.loaded) { b.dataset.loaded = 1; loadVideos(b.dataset.yt, card.querySelector('[data-yt-out]')); }
    }));
  });
  document.querySelectorAll('[data-yt-search]').forEach(f => f.addEventListener('submit', e => {
    e.preventDefault(); const q = f.querySelector('[data-yt-q]').value.trim(); if (q) loadVideos(q, f.parentElement.querySelector('[data-yt-out]'));
  }));
  document.querySelectorAll('[data-copy-text]').forEach(p => { p.title = 'Tap to copy'; p.addEventListener('click', () => navigator.clipboard?.writeText(p.textContent.trim()).then(() => { p.classList.add('copied'); setTimeout(() => p.classList.remove('copied'), 1400); })); });
})();

// Diagnose form: "another vehicle" fields, world VIN decode, live code chips, scan file name, busy state.
(() => {
  const f = document.querySelector('[data-diag-form]'); if (!f) return;
  const pick = f.querySelector('[data-veh-pick]'), other = f.querySelector('[data-other-veh]');
  const sync = () => { other.hidden = pick.value !== '0'; };
  pick.addEventListener('change', sync); sync();
  const vin = f.querySelector('[data-dvin]'), out = f.querySelector('[data-dvin-out]');
  f.querySelector('[data-dvin-go]').addEventListener('click', async () => {
    out.textContent = 'Looking up…';
    try {
      const r = await fetch('index.php?p=vin&vin=' + encodeURIComponent(vin.value.trim()), { credentials: 'same-origin' }).then(r => r.json());
      ['year', 'make', 'model', 'engine', 'trim', 'country'].forEach(k => { if (r[k] && f.elements[k]) f.elements[k].value = r[k]; });
      out.textContent = (r.make ? 'Found: ' + [r.year, r.make, r.model, r.engine].filter(Boolean).join(' ') + (r.country ? ' · built in ' + r.country : '') + '. ' : '') + (r.error || '');
    } catch { out.textContent = 'VIN service not reachable: fill in the vehicle yourself.'; }
  });
  const ta = f.querySelector('[data-codes-in]'), chips = f.querySelector('[data-code-chips]');
  const draw = () => {
    const m = [...new Set((ta.value.toUpperCase().match(/(?<![A-Z0-9])[PBCU][0-3][0-9A-F]{3}(?![0-9A-Z])/g) || []))];
    chips.innerHTML = m.map(c => '<span class="code">' + c + '</span>').join(' ') + (m.length ? ' <small class="muted">' + m.length + ' code' + (m.length > 1 ? 's' : '') + ' found</small>' : '');
  };
  ta.addEventListener('input', draw); draw();
  const file = f.querySelector('[data-scan-file]');
  file.addEventListener('change', () => { const n = file.files[0]?.name; if (n) f.querySelector('.snap-sm .snap-empty b').textContent = '📄 ' + n + ' (ready)'; });
  f.addEventListener('submit', () => { const b = f.querySelector('[data-diag-go]'); b.disabled = true; b.textContent = file.files.length ? 'Reading the scan…' : 'Analyzing…'; });
})();

// My tools: open each subscription in its own named window, side by side with the app.
(() => {
  document.querySelectorAll('[data-tool-url]').forEach(b => b.addEventListener('click', () => {
    const w = Math.min(1200, Math.round(screen.availWidth * 0.6)), h = Math.round(screen.availHeight * 0.9);
    const win = window.open(b.dataset.toolUrl, 'tool' + b.dataset.toolId, `popup,width=${w},height=${h},left=${screen.availWidth - w},top=0`);
    if (win) { try { win.opener = null; } catch {} } else location.href = b.dataset.toolUrl;
  }));
})();

// Shop: parts finder, rename prompts, blank-service helper, customer → vehicle filter.
(() => {
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const dlg = document.getElementById('parts-dlg');
  if (dlg) {
    const links = JSON.parse(document.getElementById('parts-links-json').textContent);
    const qIn = dlg.querySelector('[data-parts-q]'), cat = dlg.querySelector('[data-parts-catalog]'), lk = dlg.querySelector('[data-parts-links]');
    const run = async q => {
      const enc = encodeURIComponent(q);
      lk.innerHTML = Object.entries(links).map(([g, items]) => '<div class="pl-grp"><small>' + esc(g) + '</small><div>' + items.map(([n, u]) => '<a class="btn sm" target="_blank" rel="noopener" href="' + esc(u.replace(/__Q__/gi, enc)) + '">' + esc(n) + ' ↗</a>').join('') + '</div></div>').join('');
      cat.innerHTML = q ? '<p class="muted">Searching your catalog…</p>' : '';
      if (!q) return;
      try {
        const r = await fetch('index.php?p=parts_q&q=' + enc, { credentials: 'same-origin' }).then(r => r.json());
        cat.innerHTML = r.items.length ? '<small class="muted">In your catalog</small>' + r.items.map(p => '<button type="button" class="pc-item" data-pick=\'' + esc(JSON.stringify(p)) + '\'><b>' + esc(p.name) + '</b><span>' + esc([p.brand, p.part_no].filter(Boolean).join(' ')) + '</span><span>' + esc(p.sell_fmt) + ' · cost ' + esc(p.cost_fmt) + ' · stock ' + esc(p.qty) + '</span></button>').join('') : '<p class="muted" style="font-size:13px">Not in your catalog. Check a supplier below, then fill in the form.</p>';
      } catch { cat.innerHTML = ''; }
    };
    document.querySelectorAll('[data-parts-open]').forEach(b => b.addEventListener('click', () => {
      dlg.querySelector('[data-parts-grp]').value = b.dataset.grp || 'General';
      dlg.querySelector('[data-parts-cat]').value = '';
      qIn.value = b.dataset.q || ''; dlg.querySelector('[data-parts-desc]').value = b.dataset.q || '';
      dlg.showModal(); run(qIn.value.trim()); qIn.focus();
    }));
    dlg.querySelector('[data-parts-form]').addEventListener('submit', e => { e.preventDefault(); run(qIn.value.trim()); });
    cat.addEventListener('click', e => {
      const b = e.target.closest('[data-pick]'); if (!b) return;
      const p = JSON.parse(b.dataset.pick), f = dlg.querySelector('.parts-manual');
      f.elements.catalog_id.value = p.id; f.elements.description.value = p.name; f.elements.part_no.value = p.part_no || ''; f.elements.brand.value = p.brand || '';
      f.elements.supplier.value = p.supplier || 'Stock'; f.elements.cost.value = p.cost; f.elements.price.value = p.sell;
      f.elements.description.focus();
    });
  }
  document.querySelectorAll('[data-prompt]').forEach(b => b.addEventListener('click', e => {
    const v = prompt(b.dataset.prompt); if (!v) { e.preventDefault(); return; }
    b.form.querySelector('[name="' + b.dataset.promptField + '"]').value = v;
  }));
  document.querySelectorAll('[data-copy-to]').forEach(i => i.form.addEventListener('submit', () => { i.form.elements[i.dataset.copyTo].value = i.value; }));
  document.querySelectorAll('[data-kind-pick]').forEach(s => s.addEventListener('change', () => {
    const l = s.form.querySelector('[data-auto-lbl]'); if (l) l.textContent = s.value === 'labor' ? 'shop labor rate' : (s.value === 'part' ? 'matrix' : 'cost');
  }));
  document.querySelectorAll('[data-cust-pick]').forEach(cp => { const vs = cp.form?.elements.vehicle_id; if (!vs) return; const sync = () => { [...vs.options].forEach(o => { if (o.value) o.hidden = cp.value !== '' && o.dataset.cust !== cp.value; }); }; cp.addEventListener('change', sync); sync(); });
  document.querySelectorAll('[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form.requestSubmit ? s.form.requestSubmit() : s.form.submit()));
})();


// Scan the VIN or plate. With camera access: a live viewfinder that reads door-frame barcodes (Code 39 / 128, Data
// Matrix, QR) by itself, plus "Take photo" for printed VINs and plates (read by the server's photo reader). Without it
// (older phones, desktop): the phone's camera app / a photo file, same reading.
(() => {
  const widgets = document.querySelectorAll('[data-idscan]'); if (!widgets.length) return;
  const vinOf = t => { const m = String(t || '').toUpperCase().replace(/[^A-Z0-9]/g, '').replace(/^I(?=[A-HJ-NPR-Z0-9]{17}$)/, '').match(/[A-HJ-NPR-Z0-9]{17}/); return m ? m[0] : ''; };
  let zx = null;
  const loadZXing = () => zx || (zx = new Promise((ok, no) => {
    const sc = document.createElement('script');
    sc.src = 'https://cdn.jsdelivr.net/npm/@zxing/library@0.21.3/umd/index.min.js';
    sc.integrity = 'sha384-BzBxP10ZE72aitqj5UMmUsbKFliP/DZqA8Wq+BNNhlIJDGoEd1tpkMYXOg9+n6sB'; sc.crossOrigin = 'anonymous';
    sc.onload = () => window.ZXing ? ok(window.ZXing) : no(); sc.onerror = () => { zx = null; no(); }; document.head.appendChild(sc);
  }));
  const FORMATS = ['code_39', 'code_128', 'data_matrix', 'qr_code', 'pdf417'];
  let detector;
  const getDetector = async () => {
    if (detector !== undefined) return detector;
    try { if ('BarcodeDetector' in window) { const sup = await BarcodeDetector.getSupportedFormats(); const f = FORMATS.filter(x => sup.includes(x)); detector = f.length ? new BarcodeDetector({ formats: f }) : null; } else detector = null; }
    catch (e) { detector = null; }
    return detector;
  };
  let zxReader = null;
  const zxDecodeCanvas = async canvas => {
    const Z = await loadZXing();
    if (!zxReader) {
      const hints = new Map();
      hints.set(Z.DecodeHintType.POSSIBLE_FORMATS, [Z.BarcodeFormat.CODE_39, Z.BarcodeFormat.CODE_128, Z.BarcodeFormat.DATA_MATRIX, Z.BarcodeFormat.QR_CODE, Z.BarcodeFormat.PDF_417]);
      hints.set(Z.DecodeHintType.TRY_HARDER, true);
      zxReader = new Z.MultiFormatReader(); zxReader.setHints(hints);
    }
    try { return zxReader.decode(new Z.BinaryBitmap(new Z.HybridBinarizer(new Z.HTMLCanvasElementLuminanceSource(canvas)))).getText(); }
    catch (e) { return ''; }
  };
  /** Any barcode VIN in an image, video frame or canvas source. */
  const findVin = async (src, w, h) => {
    const d = await getDetector();
    if (d) { try { for (const x of await d.detect(src)) { const v = vinOf(x.rawValue); if (v) return v; } } catch (e) {} }
    try {
      const k = Math.min(1, 1280 / Math.max(w, h)), c = document.createElement('canvas'); c.width = Math.round(w * k); c.height = Math.round(h * k);
      c.getContext('2d').drawImage(src, 0, 0, c.width, c.height);
      return vinOf(await zxDecodeCanvas(c));
    } catch (e) { return ''; }
  };
  const shrink = (file, max) => new Promise(ok => {
    const img = new Image(), u = URL.createObjectURL(file);
    img.onload = () => { const k = Math.min(1, max / Math.max(img.width, img.height)), c = document.createElement('canvas'); c.width = Math.round(img.width * k); c.height = Math.round(img.height * k);
      c.getContext('2d').drawImage(img, 0, 0, c.width, c.height); URL.revokeObjectURL(u); c.toBlob(b => ok({ blob: b || file, img }), 'image/jpeg', .88); };
    img.onerror = () => { URL.revokeObjectURL(u); ok({ blob: file, img: null }); };
    img.src = u;
  });
  const fill = (form, r) => {
    if (!form || form.dataset.idscanCustom) return;
    const set = (n, v) => { const el = form.elements[n]; if (el && v !== undefined && v !== null && v !== '' && !(el instanceof RadioNodeList)) el.value = v; };
    ['vin', 'year', 'make', 'model', 'engine', 'trim', 'plate', 'country'].forEach(k => set(k, r[k]));
    if (r.state) set('state', r.state);
    const vt = [r.year, r.make, r.model].filter(Boolean).join(' '); if (vt) set('vehicle_text', vt + (r.trim ? ' ' + r.trim : ''));
    if (r.kind && form.elements.kind) { const k = form.querySelector(`[name=kind][value="${r.kind}"]`); if (k) k.checked = true; else if (form.elements.kind.tagName === 'SELECT') form.elements.kind.value = r.kind; }
  };
  /** Send a barcode VIN or a photo to the server, then fill the form and tell the page. */
  async function submit(w, kind, code, blob) {
    const out = w.querySelector('[data-idscan-out]'), form = w.closest('form');
    const say = (t, cls) => { out.className = 'idscan-out ' + (cls || 'muted'); out.textContent = t; };
    w.classList.add('busy');
    say(code ? 'Got it, looking up the VIN…' : (kind === 'vin' ? 'Reading the VIN from the photo (about 15 seconds)…' : 'Reading the plate (about 15 seconds)…'));
    try {
      const fd = new FormData(); fd.append('_csrf', w.dataset.csrf); fd.append('kind', kind); if (w.dataset.book) fd.append('book', w.dataset.book);
      if (code) fd.append('barcode', code); else fd.append('photo', blob, 'scan.jpg');
      const r = await fetch('index.php?p=scan_id', { method: 'POST', body: fd, credentials: 'same-origin' }).then(x => x.json());
      if (r.error && !r.vin && !r.plate) { say(r.error, 'err'); return; }
      fill(form, r);
      const veh = [r.year, r.make, r.model, r.trim].filter(Boolean).join(' ');
      say('✓ ' + (r.vin ? (veh ? veh + ' · ' : 'VIN ') + r.vin : '') + (r.plate ? (r.vin ? ' · ' : '') + 'Plate ' + r.plate + (r.state ? ' (' + r.state + ')' : r.region ? ' (' + r.region + ')' : '') : '')
        + (r.vin && r.checked === false ? '. Check the VIN against the sticker: one character may be misread.' : '') + (r.hint ? ' ' + r.hint : '') + (r.error && r.vin ? ' ' + r.error : ''), 'ok');
      w.dispatchEvent(new CustomEvent('idscan', { detail: r, bubbles: true }));
    } catch (e) { say('Could not read it right now. Type it in instead.', 'err'); }
    finally { w.classList.remove('busy'); }
  }
  /** A photo from the camera app or a file: try the barcode on the phone first, else send the photo. */
  async function fromFile(w, kind, file) {
    const out = w.querySelector('[data-idscan-out]'); out.className = 'idscan-out muted'; out.textContent = kind === 'vin' ? 'Looking for the VIN barcode…' : 'Reading the plate…';
    const small = await shrink(file, 1800);
    const code = kind === 'vin' && small.img ? await findVin(small.img, small.img.naturalWidth, small.img.naturalHeight) : '';
    return submit(w, kind, code, small.blob);
  }

  // The live viewfinder (one dialog for the page).
  let dlg, stream, timer, busy;
  const stop = () => { clearInterval(timer); timer = null; if (stream) stream.getTracks().forEach(t => t.stop()); stream = null; };
  function viewfinder() {
    if (dlg) return dlg;
    dlg = document.createElement('dialog'); dlg.className = 'sheet cam-dlg';
    dlg.innerHTML = '<div class="cam-wrap"><video playsinline muted autoplay></video><div class="cam-frame"><i></i></div><div class="cam-flash"></div></div>'
      + '<p class="cam-tip"></p><div class="cam-btns"><button type="button" class="primary" data-cam-snap>📸 Take photo</button><button type="button" data-cam-file>Use the camera app</button><button type="button" class="ghost" data-cam-close>Cancel</button></div>';
    document.body.appendChild(dlg);
    dlg.addEventListener('close', stop);
    dlg.querySelector('[data-cam-close]').addEventListener('click', () => dlg.close());
    return dlg;
  }
  async function live(w, kind, fileInput) {
    const d = viewfinder(), v = d.querySelector('video'), tip = d.querySelector('.cam-tip');
    d.dataset.kind = kind;
    tip.textContent = kind === 'vin' ? 'Point at the barcode on the door-frame sticker. It scans by itself. For a printed VIN, hold steady and tap Take photo.' : 'Fit the whole plate in the frame, then tap Take photo.';
    d.querySelector('[data-cam-file]').onclick = () => { d.close(); fileInput.click(); };
    d.querySelector('[data-cam-snap]').onclick = () => {
      if (!v.videoWidth) return;
      const c = document.createElement('canvas'), k = Math.min(1, 1800 / Math.max(v.videoWidth, v.videoHeight)); c.width = Math.round(v.videoWidth * k); c.height = Math.round(v.videoHeight * k);
      c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
      d.querySelector('.cam-flash').classList.add('on'); setTimeout(() => d.querySelector('.cam-flash').classList.remove('on'), 250);
      c.toBlob(async b => { const code = kind === 'vin' ? await findVin(c, c.width, c.height) : ''; d.close(); submit(w, kind, code, b); }, 'image/jpeg', .9);
    };
    d.showModal();
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' }, width: { ideal: 1920 }, height: { ideal: 1080 } }, audio: false });
      v.srcObject = stream; await v.play().catch(() => {});
      try { const t = stream.getVideoTracks()[0], cap = t.getCapabilities ? t.getCapabilities() : {}; if (cap.focusMode && cap.focusMode.includes('continuous')) await t.applyConstraints({ advanced: [{ focusMode: 'continuous' }] }); } catch (e) {}
    } catch (e) { d.close(); fileInput.click(); return; }   // no permission / no camera: the camera app instead
    if (kind !== 'vin') return;
    if (!(await getDetector())) loadZXing().catch(() => {});
    timer = setInterval(async () => {
      if (busy || !v.videoWidth || !d.open) return;
      busy = true;
      const code = await findVin(v, v.videoWidth, v.videoHeight);
      busy = false;
      if (code && d.open) { if (navigator.vibrate) navigator.vibrate(60); d.querySelector('.cam-frame').classList.add('hit'); setTimeout(() => { d.querySelector('.cam-frame').classList.remove('hit'); d.close(); submit(w, kind, code, null); }, 250); }
    }, 350);
  }
  const canLive = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.isSecureContext);
  widgets.forEach(w => w.querySelectorAll('[data-idscan-file]').forEach(inp => {
    const kind = inp.dataset.idscanFile, lbl = inp.closest('label');
    inp.addEventListener('change', () => { const f = inp.files[0]; if (f) fromFile(w, kind, f).finally(() => { inp.value = ''; }); });
    if (canLive && lbl) lbl.addEventListener('click', e => { if (e.target === inp) return; e.preventDefault(); live(w, kind, inp); });
  }));
})();

// Time clock: pick a job+service, live timers, gentle auto-refresh; calendar sheet open/prefill.
(() => {
  document.querySelectorAll('[data-job-pick]').forEach(sel => {
    const f = sel.form;
    f.addEventListener('submit', e => {
      const btn = e.submitter, [jid, grp] = (sel.value || '|').split('|');
      f.elements.job_id.value = jid || ''; f.elements.grp.value = grp || '';
      if (btn && btn.hasAttribute('data-needs-job') && !jid) { e.preventDefault(); alert('Pick the repair order (and service) to start first.'); sel.focus(); }
    });
  });
  const since = document.querySelectorAll('[data-since]');
  if (since.length) setInterval(() => since.forEach(el => { const m = Math.floor((Date.now() / 1000 - +el.dataset.since) / 60); el.textContent = Math.floor(m / 60) + ':' + String(m % 60).padStart(2, '0'); }), 20000);
  const now = document.querySelector('[data-clock-now]');
  if (now) setInterval(() => { now.textContent = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' }); }, 15000);
  const ar = document.querySelector('[data-autorefresh]');
  if (ar) { let touched = false; document.addEventListener('input', () => { touched = true; }); document.addEventListener('focusin', () => { touched = true; });
    setInterval(() => { if (!touched && document.visibilityState === 'visible' && navigator.onLine && !(window.garageClockQueue && window.garageClockQueue().length)) location.reload(); }, +ar.dataset.autorefresh * 1000); }
  document.querySelectorAll('dialog[data-open-now]').forEach(d => d.showModal && d.showModal());
  document.querySelectorAll('[data-appt-date]').forEach(b => b.addEventListener('click', () => { const d = document.querySelector('#sheet-appt [name=date]'); if (d) d.value = b.dataset.apptDate; }));
})();

// First-run chooser: "My own vehicles" just tucks the chooser away and goes to the add-vehicle form.
document.querySelectorAll('[data-chooser-own]').forEach(a => a.addEventListener('click', () => { const c = a.closest('.chooser'); if (c) c.hidden = true; }));

// Shop board on phones: the column tabs switch the visible column without reloading.
document.querySelectorAll('[data-board]').forEach(board => {
  const tabs = board.parentElement.querySelectorAll('[data-tab]');
  const sel = board.parentElement.querySelector('[data-tab][aria-selected=true]'); if (sel) sel.parentElement.scrollLeft = sel.offsetLeft - sel.parentElement.offsetLeft - 16;
  tabs.forEach(t => t.addEventListener('click', e => {
    e.preventDefault(); board.dataset.show = t.dataset.tab;
    tabs.forEach(x => x.setAttribute('aria-selected', x === t ? 'true' : 'false'));
    try { history.replaceState(null, '', t.href); } catch (_) {}
  }));
});

// Shop board: drag a card to the next column (only the moves the RO page offers), and live refresh when something changes.
document.querySelectorAll('[data-board]').forEach(board => {
  const form = board.parentElement.querySelector('[data-move-form]');
  const cols = board.querySelectorAll('[data-col]');
  let drag = null;
  const clear = () => { board.classList.remove('is-dragging'); cols.forEach(c => c.classList.remove('drop-ok', 'drop-hover')); };
  board.querySelectorAll('.ro-card[draggable=true]').forEach(card => {
    card.addEventListener('dragstart', e => {
      drag = card; card.classList.add('dragging'); board.classList.add('is-dragging');
      e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', card.dataset.job);
      const moves = JSON.parse(card.dataset.moves || '{}'); cols.forEach(c => c.classList.toggle('drop-ok', !!moves[c.dataset.col]));
    });
    card.addEventListener('dragend', () => { card.classList.remove('dragging'); clear(); drag = null; });
  });
  cols.forEach(col => {
    col.addEventListener('dragover', e => { if (drag && col.classList.contains('drop-ok')) { e.preventDefault(); e.dataTransfer.dropEffect = 'move'; col.classList.add('drop-hover'); } });
    col.addEventListener('dragleave', e => { if (!col.contains(e.relatedTarget)) col.classList.remove('drop-hover'); });
    col.addEventListener('drop', e => {
      if (!drag || !form) return; e.preventDefault();
      const card = drag, to = JSON.parse(card.dataset.moves || '{}')[col.dataset.col]; clear();
      if (!to || (to === 'invoiced' && card.dataset.over && !confirm(card.dataset.over))) return;
      form.elements.id.value = card.dataset.job; form.elements.to.value = to; form.elements.back.value = 'index.php?p=jobs&tab=' + col.dataset.col;
      card.classList.add('moving'); (col.querySelector('.bcol-empty') || {}).hidden = true; col.querySelector('h3').after(card); form.submit();
    });
  });
  const url = board.dataset.verUrl, pill = document.querySelector('[data-live-pill]'); let ver = board.dataset.ver;
  const busy = () => (document.activeElement && /^(INPUT|SELECT|TEXTAREA)$/.test(document.activeElement.tagName)) || document.querySelector('details.new-ro[open], details.more-tasks[open], dialog[open]') || board.classList.contains('is-dragging');
  const check = async () => {
    if (document.visibilityState !== 'visible') return;
    try { const r = await fetch(url, { credentials: 'same-origin', cache: 'no-store' }); const j = await r.json();
      if (j.v && j.v !== ver) { if (busy()) { ver = j.v; if (pill) pill.hidden = false; } else location.reload(); } } catch (_) {}
  };
  if (url) { setInterval(check, 30000); document.addEventListener('visibilitychange', check); }
});

// QR code for a link (Send to a shop): drawn on the phone with the same ZXing library the VIN scanner uses.
document.querySelectorAll('[data-qr]').forEach(el => {
  const draw = () => { try { el.appendChild(new window.ZXing.BrowserQRCodeSvgWriter().write(el.dataset.qr, 240, 240)); } catch (_) {} };
  if (window.ZXing) return draw();
  const sc = document.createElement('script');
  sc.src = 'https://cdn.jsdelivr.net/npm/@zxing/library@0.21.3/umd/index.min.js';
  sc.integrity = 'sha384-BzBxP10ZE72aitqj5UMmUsbKFliP/DZqA8Wq+BNNhlIJDGoEd1tpkMYXOg9+n6sB'; sc.crossOrigin = 'anonymous';
  sc.onload = draw; document.head.appendChild(sc);
});

// Forms that take a while (photo reading): say so instead of looking frozen.
document.querySelectorAll('form[data-busy]').forEach(f => f.addEventListener('submit', () => {
  const n = document.createElement('p'); n.className = 'busy-note'; n.textContent = f.dataset.busy; f.appendChild(n);
  f.querySelectorAll('button, .btn').forEach(b => b.classList.add('is-busy'));
}));

// Follow-ups: calling / texting / emailing a customer from the list also marks them as contacted (in the background).
document.querySelectorAll('[data-fu-contact]').forEach(a => a.addEventListener('click', () => {
  const tok = document.querySelector('input[name=_csrf]'); if (!tok) return;
  const fd = new FormData(); fd.append('action', 'fu_contact'); fd.append('_csrf', tok.value); fd.append('ids', a.dataset.fuContact); fd.append('ajax', '1');
  fetch('index.php', { method: 'POST', body: fd, credentials: 'same-origin' }).then(() => {
    const c = a.closest('.fu-card'); if (c) { c.classList.add('fu-done'); const t = c.querySelector('.fu-tries'); if (t) t.textContent = 'Contacted just now ✓'; }
    document.querySelectorAll('[data-fu-contact="' + a.dataset.fuContact + '"]').forEach(x => x.removeAttribute('data-fu-contact'));
  }).catch(() => {});
}, { once: true }));

// Approval form: ask for what each method needs (number called, mobile number + their text, email + their email).
document.querySelectorAll('[data-auth-form]').forEach(f => {
  const sel = f.elements.method, c = f.elements.contact;
  const sync = () => {
    const o = sel.selectedOptions[0], m = sel.value;
    f.querySelector('[data-who-label]').textContent = o.dataset.who;
    const howRow = f.querySelector('[data-how-row]'); howRow.hidden = !o.dataset.how; c.required = !!o.dataset.how;
    f.querySelector('[data-how-label]').textContent = o.dataset.how;
    if (m === 'email' && (!c.value || c.value === c.dataset.phone)) c.value = c.dataset.email || '';
    if (m !== 'email' && (!c.value || c.value === c.dataset.email)) c.value = c.dataset.phone || '';
    const msgRow = f.querySelector('[data-msg-row]'); msgRow.hidden = !(m === 'text' || m === 'email'); f.elements.msg.required = !msgRow.hidden;
    const signRow = f.querySelector('[data-sign-row]'); if (signRow) signRow.hidden = m !== 'in_person';
  };
  sel.addEventListener('change', sync); sync();
});
document.querySelectorAll('[data-open-auth]').forEach(a => a.addEventListener('click', () => { const d = document.querySelector('.auth-form-wrap'); if (d) d.open = true; }));

// Review requests: tapping Text / Email marks the job as asked (in the background).
document.querySelectorAll('[data-review-ask]').forEach(a => a.addEventListener('click', () => {
  const tok = document.querySelector('input[name=_csrf]'); if (!tok) return;
  const fd = new FormData(); fd.append('action', 'review_asked'); fd.append('_csrf', tok.value); fd.append('id', a.dataset.reviewAsk); fd.append('ajax', '1');
  fetch('index.php', { method: 'POST', body: fd, credentials: 'same-origin' }).catch(() => {});
}, { once: true }));

// Signature pad: the customer signs on the screen; the drawing goes with the approval as a PNG.
document.querySelectorAll('[data-sig]').forEach(cv => {
  const ctx = cv.getContext('2d'), f = cv.closest('form'), out = f && f.elements.signature;
  let drawing = false, inked = false, last = null;
  const pos = e => { const r = cv.getBoundingClientRect(); return [(e.clientX - r.left) * cv.width / r.width, (e.clientY - r.top) * cv.height / r.height]; };
  const style = () => { ctx.lineWidth = 3.2; ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.strokeStyle = '#111'; };
  const blank = () => { ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height); style(); inked = false; if (out) out.value = ''; };
  blank();
  cv.addEventListener('pointerdown', e => { drawing = true; last = pos(e); cv.setPointerCapture(e.pointerId); e.preventDefault(); });
  cv.addEventListener('pointermove', e => { if (!drawing) return; const p = pos(e); ctx.beginPath(); ctx.moveTo(last[0], last[1]); ctx.lineTo(p[0], p[1]); ctx.stroke(); last = p; inked = true; e.preventDefault(); });
  const end = () => { if (!drawing) return; drawing = false; if (inked && out) out.value = cv.toDataURL('image/png'); };
  cv.addEventListener('pointerup', end); cv.addEventListener('pointercancel', end); cv.addEventListener('pointerleave', end);
  const clr = f && f.querySelector('[data-sig-clear]'); if (clr) clr.addEventListener('click', blank);
});
// A checkbox that shows / hides a related block of settings (data-toggle-target="#id").
document.querySelectorAll('[data-toggle-target]').forEach(cb => { const t = document.querySelector(cb.dataset.toggleTarget); if (!t) return; const s = () => { t.hidden = !cb.checked; }; cb.addEventListener('change', s); s(); });

// Time clock on bad shop Wi-Fi: a punch tapped while offline is kept on the phone with the time it was tapped, and sent
// (in order) as soon as the connection is back. Online it is sent straight away, then the page refreshes as before.
(() => {
  const KEY = 'garage-clock-queue';
  const read = () => { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (_) { return []; } };
  const write = q => { try { localStorage.setItem(KEY, JSON.stringify(q)); } catch (_) {} };
  window.garageClockQueue = read;
  const forms = [...document.querySelectorAll('form')].filter(f => f.querySelector('input[name=action][value=clock_punch]'));
  let banner = null;
  const show = () => {
    const n = read().length;
    if (!banner) { banner = document.createElement('div'); banner.className = 'flash offline-q'; (document.querySelector('main') || document.body).prepend(banner); }
    banner.hidden = !n; banner.textContent = n ? '📶 ' + n + ' time clock tap' + (n === 1 ? '' : 's') + ' saved on this phone. ' + (navigator.onLine ? 'Sending…' : "They'll be sent with their real times when the connection is back.") : '';
  };
  const post = item => { const fd = new FormData(); item.forEach(([k, v]) => fd.append(k, v)); return fetch('index.php', { method: 'POST', body: fd, credentials: 'same-origin' }); };
  let flushing = false;
  const flush = async () => {
    if (flushing || !navigator.onLine) return; flushing = true;
    let sent = 0;
    try {
      for (let q = read(); q.length; q = read()) {
        let r; try { r = await post(q[0]); } catch (_) { break; }        // still offline: try again later
        write(read().slice(1)); sent++;
        if (!r.ok) { const j = await r.json().catch(() => ({})); alert('A saved time clock tap was not accepted: ' + (j.error || 'error ' + r.status)); }
      }
    } finally { flushing = false; show(); }
    if (sent && forms.length && !read().length) location.reload();
  };
  forms.forEach(f => f.addEventListener('submit', async e => {
    e.preventDefault();
    const item = [...new FormData(f, e.submitter || undefined).entries()].map(([k, v]) => [k, String(v)]);
    item.push(['at', String(Math.floor(Date.now() / 1000))], ['ajax', '1']);
    const queue = () => { write([...read(), item]); show(); const p = f.querySelector('input[name=pin]'); if (p) p.value = ''; };
    if (!navigator.onLine || read().length) { queue(); flush(); return; }
    let r; try { r = await post(item); } catch (_) { queue(); return; }
    if (r.ok) { location.reload(); return; }
    const j = await r.json().catch(() => ({})); alert(j.error || 'That did not work (' + r.status + ').');
  }));
  if (forms.length || read().length) { show(); flush(); addEventListener('online', flush); addEventListener('offline', show); }
})();

// Phone notifications (free Web Push): turn on / off for this device, and send a test.
document.querySelectorAll('[data-push]').forEach(async card => {
  const $ = s => card.querySelector(s), st = $('[data-push-state]'), on = $('[data-push-on]'), off = $('[data-push-off]'), test = $('[data-push-test]'), ios = $('[data-push-ios]');
  const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
    st.textContent = isIOS && !standalone ? 'Add the app to your Home Screen first (see below).' : "This browser can't receive notifications. Chrome, Edge, Firefox and Safari (iPhone, from the Home Screen) can.";
    ios.hidden = !isIOS; return;
  }
  const key = s => { const b = atob((s + '='.repeat((4 - s.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/')); return Uint8Array.from(b, c => c.charCodeAt(0)); };
  const tok = () => (document.querySelector('input[name=_csrf]') || {}).value || '';
  const send = (action, extra = {}) => { const fd = new FormData(); fd.append('action', action); fd.append('_csrf', tok()); Object.entries(extra).forEach(([k, v]) => fd.append(k, v)); return fetch('index.php', { method: 'POST', body: fd, credentials: 'same-origin' }); };
  const subFields = sub => { const j = sub.toJSON(); return { endpoint: j.endpoint, p256dh: j.keys.p256dh, auth: j.keys.auth }; };
  // Some in-app browsers never start the service worker: say so instead of waiting forever.
  const reg = await Promise.race([navigator.serviceWorker.ready, new Promise(ok => setTimeout(() => ok(null), 5000))]).catch(() => null);
  if (!reg) { st.textContent = "Notifications aren't available in this browser window. Open the app in Chrome, Edge, Firefox or Safari (on iPhone, from the Home Screen)."; ios.hidden = !isIOS; return; }
  const sync = async () => {
    const sub = await reg.pushManager.getSubscription(), blocked = Notification.permission === 'denied';
    st.textContent = blocked ? 'Notifications are blocked for this site. Allow them in the browser settings (site settings → Notifications).' : sub ? '✅ On for this phone.' : 'Off on this phone.';
    on.hidden = !!sub || blocked; off.hidden = test.hidden = !sub;
    if (sub) send('push_subscribe', subFields(sub)).catch(() => {});   // keep the server's copy fresh
  };
  on.addEventListener('click', async () => {
    on.disabled = true;
    try {
      if ((await Notification.requestPermission()) === 'granted') {
        const sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key(card.dataset.vapid) });
        const r = await send('push_subscribe', subFields(sub)); if (!r.ok) throw new Error('server ' + r.status);
      }
    } catch (e) { st.textContent = "Couldn't turn notifications on here (" + (e.message || e) + ').'; on.disabled = false; return; }
    on.disabled = false; sync();
  });
  off.addEventListener('click', async () => { const sub = await reg.pushManager.getSubscription(); if (sub) { await send('push_unsubscribe', subFields(sub)).catch(() => {}); await sub.unsubscribe(); } sync(); });
  test.addEventListener('click', async () => { const r = await send('push_test'); const j = await r.json().catch(() => ({})); st.textContent = j.sent ? 'Sent. It should pop up in a few seconds.' : 'Could not deliver to this phone. Turn it off and on again.'; });
  sync();
});
