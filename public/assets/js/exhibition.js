/* =====================================================================
   HCDC 2027 — exhibition page (resources/views/site/exhibition.blade.php)
   Draws the floor plan from window.HCDC_FLOOR_PLAN (exhibition-floor-plan.js) and runs the
   stand directory, stand details, zoom and pan, stand links and the stand request form.
   Allocated stands come from the host admin (window.HCDC_EXHIBITION.allocated: { id: company or
   null until the exhibitor claims it }). The request form posts to the stand request controller.
   ===================================================================== */
(function () {
  const plan = window.HCDC_FLOOR_PLAN;
  const root = document.querySelector('[data-floor-plan]');
  if (!plan || !root) return;

  const CONFIG = window.HCDC_EXHIBITION || {};
  const IMAGES = CONFIG.images || {};
  const ALLOCATED = CONFIG.allocated || {};
  const SVG_NS = 'http://www.w3.org/2000/svg';
  const BASE = { x: -6, y: -6, w: plan.width + 12, h: plan.height + 12 };

  const stands = plan.stands.map((s) => ({ ...s, kind: 'stand', allocated: s.id in ALLOCATED, company: ALLOCATED[s.id] || '' }));
  const standName = (s) => (s.allocated ? s.company || 'Exhibitor to be announced' : 'Available stand');
  const byNumber = (a, b) => a.id.localeCompare(b.id);
  const facilities = plan.facilities.map((f) => ({ ...f }));
  const byId = new Map([...stands, ...facilities].map((item) => [item.id.toLowerCase(), item]));

  const stage = root.querySelector('[data-stage]');
  const list = root.querySelector('[data-list]');
  const count = root.querySelector('[data-count]');
  const search = root.querySelector('[data-search]');
  const detail = root.querySelector('[data-detail]');
  const chips = [...root.querySelectorAll('[data-filter]')];

  let filter = 'all';
  let selected = null;
  let view = { ...BASE };
  let zoom = 1;

  const esc = (value) => String(value).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const el = (name, attrs = {}, parent) => {
    const node = document.createElementNS(SVG_NS, name);
    Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
    if (parent) parent.appendChild(node);
    return node;
  };
  const rect = (parent, [x, y, w, h], attrs = {}) => el('rect', { x, y, width: w, height: h, ...attrs }, parent);
  const label = (parent, x, y, text, size, fill, weight = 700) => {
    const t = el('text', { x, y, 'font-size': size, 'font-weight': weight, fill, 'text-anchor': 'middle', 'dominant-baseline': 'central', 'font-family': 'Plus Jakarta Sans, Arial, sans-serif', 'pointer-events': 'none' }, parent);
    t.textContent = text;
    return t;
  };

  // ---------- Drawing the plan ----------
  const svg = el('svg', { viewBox: `${BASE.x} ${BASE.y} ${BASE.w} ${BASE.h}`, preserveAspectRatio: 'xMidYMid meet', role: 'img', 'aria-label': 'Exhibition floor plan: 44 stands around the plenary hall, two breakout halls and the VIP lounge. Use the stand directory to choose a stand.' });
  const defs = el('defs', {}, svg);
  const seats = el('pattern', { id: 'ex-seats', width: 9, height: 8, patternUnits: 'userSpaceOnUse' }, defs);
  rect(seats, [2.5, 2, 4, 3.5], { rx: 0.6, fill: '#6c917b' });
  const taken = el('pattern', { id: 'ex-taken', width: 5, height: 5, patternUnits: 'userSpaceOnUse', patternTransform: 'rotate(45)' }, defs);
  rect(taken, [0, 0, 5, 5], { fill: '#e3e6e1' });
  rect(taken, [0, 0, 1.6, 5], { fill: '#c9cec7' });

  rect(svg, [0, 0, plan.width, plan.height], { fill: '#f7f7ee', stroke: '#91a799', 'stroke-width': 1.2, rx: 4 });
  plan.blocked.forEach((b) => rect(svg, b, { fill: '#e5e9e3' }));
  plan.aisles.forEach(([[x1, y1], [x2, y2]]) => el('line', { x1, y1, x2, y2, stroke: '#cfe0cf', 'stroke-width': 6, 'stroke-linecap': 'round' }, svg));
  plan.walls.forEach((b) => rect(svg, b, { fill: '#c4d0c7', stroke: '#a9baad', 'stroke-width': 0.6 }));
  plan.columns.forEach((b) => rect(svg, b, { fill: '#aab8a9', stroke: '#879e8e', 'stroke-width': 0.6 }));

  const shapes = new Map();
  facilities.forEach((f) => {
    const [x, y, w, h] = f.box;
    const g = el('g', { class: 'ex-stand', 'data-id': f.id }, svg);
    if (f.kind === 'hall') {
      rect(g, f.box, { fill: '#eee9d5', stroke: '#cfc49c' });
      const sh = f.stage === 'top' ? 49 : 25;
      const sw = w * 0.64;
      const sy = f.stage === 'top' ? y + 7 : y + h - sh - 7;
      rect(g, [x + (w - sw) / 2, sy, sw, sh], { fill: '#42775b', rx: 3 });
      label(g, x + w / 2, sy + sh / 2, 'STAGE', 10, '#ffffff');
      const top = f.stage === 'top' ? sy + sh + 12 : y + 14;
      const bottom = f.stage === 'top' ? y + h - 12 : sy - 10;
      rect(g, [x + 10, top, w - 20, bottom - top], { fill: 'url(#ex-seats)' });
      const cy = y + h * 0.52;
      rect(g, [x + w / 2 - 50, cy - 11, 100, 22], { fill: '#ffffff', rx: 4, opacity: 0.94 });
      label(g, x + w / 2, cy, f.label.toUpperCase(), 11, '#254b37');
    } else if (f.kind === 'vip') {
      rect(g, f.box, { fill: '#e8dced', stroke: '#b5a4be' });
      label(g, x + w / 2, y + 16, 'VIP', 10, '#4d3b57');
      label(g, x + w / 2, y + 30, 'LOUNGE', 8, '#4d3b57', 600);
    } else {
      rect(g, f.box, { fill: '#f1f7ec', stroke: '#cedfcc' });
      label(g, x + w / 2, y + h / 2, f.label.toUpperCase(), 8, '#254b37');
    }
    shapes.set(f.id, { g, body: g.firstChild, item: f });
  });

  const standFill = (s) => (s.allocated ? 'url(#ex-taken)' : s.type === 'A' ? '#78ae8a' : '#c3e2cc');
  stands.forEach((s) => {
    const [x, y, w, h] = s.box;
    const g = el('g', { class: 'ex-stand', 'data-id': s.id }, svg);
    const body = rect(g, [x + 0.6, y + 0.6, w - 1.2, h - 1.2], { rx: 1.5, fill: standFill(s), stroke: s.allocated ? '#aab3ab' : '#76aa87', 'stroke-width': 0.9 });
    const text = label(g, x + w / 2, y + h / 2, s.id, 9, s.allocated ? '#5d6862' : s.type === 'A' ? '#123a26' : '#22583a', 800);
    shapes.set(s.id, { g, body, text, item: s });
  });
  stage.prepend(svg);

  const paintSelection = () => {
    shapes.forEach(({ body, text, item }, id) => {
      const on = selected && selected.id === id;
      if (item.kind === 'stand') {
        body.setAttribute('fill', on ? '#f6d585' : standFill(item));
        body.setAttribute('stroke', on ? '#b57814' : item.allocated ? '#aab3ab' : '#76aa87');
        body.setAttribute('stroke-width', on ? 2.2 : 0.9);
        text.setAttribute('fill', on ? '#603b00' : item.allocated ? '#5d6862' : item.type === 'A' ? '#123a26' : '#22583a');
      } else {
        const base = item.kind === 'hall' ? '#cfc49c' : item.kind === 'vip' ? '#b5a4be' : '#cedfcc';
        body.setAttribute('stroke', on ? '#b57814' : base);
        body.setAttribute('stroke-width', on ? 2.5 : 1);
      }
    });
  };

  // ---------- Zoom and pan ----------
  const applyView = () => svg.setAttribute('viewBox', `${view.x} ${view.y} ${view.w} ${view.h}`);
  // Zoomed views take the stage's shape, so what you see is exactly the view box, and panning
  // stops a little past the hall's edges.
  const clampAxis = (pos, size, start, total) => {
    if (size >= total) return start + (total - size) / 2;
    const pad = 12;
    return Math.min(Math.max(pos, start - pad), start + total - size + pad);
  };
  const clampView = () => {
    view.x = clampAxis(view.x, view.w, BASE.x, BASE.w);
    view.y = clampAxis(view.y, view.h, BASE.y, BASE.h);
  };
  const setZoom = (next, cx = view.x + view.w / 2, cy = view.y + view.h / 2) => {
    zoom = Math.min(Math.max(next, 1), 5);
    if (zoom === 1) {
      view = { ...BASE };
    } else {
      const shape = stage.clientHeight / Math.max(stage.clientWidth, 1);
      view.w = BASE.w / zoom;
      view.h = view.w * shape;
      view.x = cx - view.w / 2;
      view.y = cy - view.h / 2;
      clampView();
    }
    applyView();
  };
  // Phones open on the exhibition area (the stands), where the whole hall would be too small to tap.
  const START = stage.clientWidth < 600 ? { cx: 519, cy: 345, w: 446 } : null;
  const resetView = () => (START ? setZoom(BASE.w / START.w, START.cx, START.cy) : setZoom(1));
  const centreOn = (item) => {
    if (zoom === 1) return;
    const [x, y, w, h] = item.box;
    setZoom(zoom, x + w / 2, y + h / 2);
  };
  root.querySelectorAll('[data-zoom]').forEach((button) => button.addEventListener('click', () => {
    const action = button.dataset.zoom;
    if (action === 'reset') resetView();
    else if (selected && zoom === 1 && action === 'in') setZoom(1.6, selected.box[0] + selected.box[2] / 2, selected.box[1] + selected.box[3] / 2);
    else setZoom(zoom * (action === 'in' ? 1.4 : 1 / 1.4));
  }));
  // Ctrl/⌘ + scroll zooms; plain scrolling still scrolls the page.
  stage.addEventListener('wheel', (event) => {
    if (!event.ctrlKey && !event.metaKey) return;
    event.preventDefault();
    const point = toPlan(event.clientX, event.clientY);
    setZoom(zoom * (event.deltaY < 0 ? 1.15 : 1 / 1.15), point.x, point.y);
  }, { passive: false });

  const unitsPerPixel = () => {
    const box = svg.getBoundingClientRect();
    return Math.max(view.w / box.width, view.h / box.height);
  };
  function toPlan(clientX, clientY) {
    const box = svg.getBoundingClientRect();
    const k = unitsPerPixel();
    return { x: view.x + view.w / 2 + (clientX - box.left - box.width / 2) * k, y: view.y + view.h / 2 + (clientY - box.top - box.height / 2) * k };
  }

  let drag = null;
  stage.addEventListener('pointerdown', (event) => {
    if (event.button !== 0) return;
    drag = { id: event.pointerId, x: event.clientX, y: event.clientY, vx: view.x, vy: view.y, moved: false };
  });
  stage.addEventListener('pointermove', (event) => {
    if (!drag || drag.id !== event.pointerId) return;
    const dx = event.clientX - drag.x;
    const dy = event.clientY - drag.y;
    if (!drag.moved && Math.hypot(dx, dy) < 5) return;
    if (!drag.moved) { drag.moved = true; stage.setPointerCapture(event.pointerId); stage.classList.add('is-dragging'); }
    const k = unitsPerPixel();
    view.x = drag.vx - dx * k;
    view.y = drag.vy - dy * k;
    clampView();
    applyView();
  });
  const endDrag = (event) => {
    if (!drag || drag.id !== event.pointerId) return;
    const wasDrag = drag.moved;
    drag = null;
    stage.classList.remove('is-dragging');
    if (wasDrag || event.type === 'pointercancel') return;
    const hit = event.target.closest && event.target.closest('.ex-stand');
    if (hit) select(hit.dataset.id, { from: 'plan' });
  };
  stage.addEventListener('pointerup', endDrag);
  stage.addEventListener('pointercancel', endDrag);

  // ---------- Directory ----------
  const statusText = (s) => (s.allocated ? 'Allocated' : 'Available');
  const facilityKind = (f) => (f.kind === 'hall' ? 'Session hall' : f.kind === 'vip' ? 'VIP lounge' : 'Visitor flow');
  const matches = (item, query) => {
    if (!query) return true;
    const text = item.kind === 'stand' ? `${item.id} type ${item.type} ${item.area} m2 ${statusText(item)} ${item.company}` : `${item.label} ${item.detail} ${facilityKind(item)}`;
    return text.toLowerCase().includes(query);
  };
  const visibleItems = () => {
    const query = search.value.trim().toLowerCase().replace('m²', 'm2');
    if (filter === 'facilities') return facilities.filter((f) => matches(f, query));
    const found = stands.slice().sort(byNumber).filter((s) => (filter === 'all' || (filter === 'available' ? !s.allocated : s.type === filter)) && matches(s, query));
    // Searching under "All" also finds the halls, the VIP lounge and the entrances.
    return filter === 'all' && query ? found.concat(facilities.filter((f) => matches(f, query))) : found;
  };
  const renderList = () => {
    const items = visibleItems();
    const hasFacilities = items.some((item) => item.kind !== 'stand');
    const hasStands = items.some((item) => item.kind === 'stand');
    const noun = hasFacilities && hasStands ? (items.length === 1 ? 'result' : 'results')
      : (filter === 'facilities' || hasFacilities) ? (items.length === 1 ? 'facility' : 'facilities')
      : (items.length === 1 ? 'stand' : 'stands');
    count.textContent = `${items.length} ${noun}`;
    list.replaceChildren(...items.map((item) => {
      const li = document.createElement('li');
      const button = document.createElement('button');
      button.type = 'button';
      button.dataset.id = item.id;
      if (item.kind === 'stand') {
        button.className = `ex-row${item.allocated ? ' is-allocated' : ''}`;
        button.innerHTML = `<span class="ex-row-tag">${item.id}</span><span><strong>${esc(standName(item))}</strong><small><span class="ex-dot" aria-hidden="true"></span>${item.area} m² · ${statusText(item)}${item.double ? ' · open on two sides' : ''}</small></span>`;
      } else {
        button.className = 'ex-row is-facility';
        button.innerHTML = `<span class="ex-row-tag" aria-hidden="true">${esc(item.label.slice(0, 2).toUpperCase())}</span><span><strong>${esc(item.label)}</strong><small>${esc(item.detail)}</small></span>`;
      }
      if (selected && selected.id === item.id) button.setAttribute('aria-current', 'true');
      button.addEventListener('click', () => select(item.id, { from: 'list' }));
      li.appendChild(button);
      return li;
    }));
    if (!items.length) list.innerHTML = '<li class="ex-empty">Nothing matches that. Try another search or filter.</li>';
  };
  chips.forEach((chip) => chip.addEventListener('click', () => {
    filter = chip.dataset.filter;
    chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
    renderList();
  }));
  search.addEventListener('input', renderList);

  // ---------- Details ----------
  const renderDetail = () => {
    const item = selected;
    if (item.kind !== 'stand') {
      detail.innerHTML = `
        <div class="ex-detail-top"><p class="ex-detail-code">Facility</p><span class="ex-pill is-facility">${facilityKind(item)}</span></div>
        <h3 id="detail-title" class="visually-hidden">Facility details</h3>
        <h4>${esc(item.label)}</h4>
        <p class="ex-detail-text">${esc(item.detail)}.</p>
        <p class="ex-detail-text">The stands are arranged around the session halls, so you pass the exhibition on your way between sessions.</p>`;
      return;
    }
    const isA = item.type === 'A';
    const dims = isA ? '3 × 3 m' : '2 × 3 m';
    const features = isA
      ? 'Open lounge layout with armchairs, a display screen, a branded counter and a feature wall.'
      : 'Modular branded partitions, a display screen, a consultation counter and seating.';
    const extra = item.double ? ' This stand is open on two sides.' : '';
    const claim = CONFIG.claimUrl ? `<a class="ex-cta-claim" href="${esc(CONFIG.claimUrl)}">Already confirmed? Claim it with your code</a>` : '';
    const cta = item.company
      ? `<p class="ex-detail-text">This stand belongs to ${esc(item.company)}. Visit them in the exhibition hall during the conference.</p>`
      : item.allocated
      ? `<p class="ex-detail-text">This stand has been allocated. The exhibitor’s profile appears here once they set it up.</p><div class="ex-cta"><p><b>Is this your stand?</b>If the exhibition team allocated it to you, claim it with the code they emailed you.</p>${CONFIG.claimUrl ? `<a class="button-gold" href="${esc(CONFIG.claimUrl)}">Claim your stand <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>` : ''}</div>`
      : `<div class="ex-cta"><p><b>Want to exhibit here?</b>Send a stand request and the exhibition team will confirm availability and terms.</p><a class="button-gold" href="#request" data-request="${item.id}">Request stand ${item.id} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>${claim}</div>`;
    detail.innerHTML = `
      <img class="ex-detail-img" src="${esc(IMAGES[item.type] || '')}" alt="Illustration of a Type ${item.type} stand">
      <div class="ex-detail-top">
        <p class="ex-detail-code">Stand ${item.id} · Type ${item.type}</p>
        <span class="ex-pill${item.allocated ? ' is-allocated' : ''}"><span class="ex-dot" aria-hidden="true"></span>${statusText(item)}</span>
      </div>
      <h3 id="detail-title" class="visually-hidden">Stand details</h3>
      <h4>${esc(standName(item))}</h4>
      <dl class="ex-facts"><div><dt>Floor area</dt><dd>${item.area} m²</dd></div><div><dt>Dimensions</dt><dd>${dims}</dd></div></dl>
      <p class="ex-detail-text">${features}${extra}</p>
      ${cta}
      <button class="ex-link-btn" type="button" data-copy><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg><span>Copy stand link</span></button>`;
  };

  function select(id, { from = 'code' } = {}) {
    const item = byId.get(String(id).toLowerCase());
    if (!item) return;
    selected = item;
    paintSelection();
    renderDetail();
    list.querySelectorAll('.ex-row').forEach((row) => {
      if (row.dataset.id === item.id) row.setAttribute('aria-current', 'true');
      else row.removeAttribute('aria-current');
    });
    if (from === 'list') centreOn(item);
    if (from !== 'code' && item.kind === 'stand') history.replaceState(null, '', `#stand-${item.id}`);
    if (from === 'plan') {
      const row = list.querySelector(`[data-id="${item.id}"]`);
      if (row) row.scrollIntoView({ block: 'nearest' });
    }
  }

  detail.addEventListener('click', (event) => {
    const request = event.target.closest('[data-request]');
    if (request) {
      const select = document.getElementById('preferred_stand');
      if (select) select.value = request.dataset.request;
      setTimeout(() => document.getElementById('company')?.focus({ preventScroll: true }), 450);
    }
    const copy = event.target.closest('[data-copy]');
    if (copy && selected) {
      const url = `${location.origin}${location.pathname}#stand-${selected.id}`;
      const done = (text) => { copy.querySelector('span').textContent = text; setTimeout(() => { copy.querySelector('span').textContent = 'Copy stand link'; }, 2200); };
      (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject())
        .then(() => done('Link copied'))
        .catch(() => done(url));
    }
  });

  // ---------- Start ----------
  resetView();
  renderList();
  const fromHash = location.hash.match(/^#stand-([AB]\d{2})$/i);
  select(fromHash && byId.has(fromHash[1].toLowerCase()) ? fromHash[1] : 'B02');
  if (fromHash) {
    // A shared stand link: bring the plan into view (again after load, past scroll restoration).
    const reveal = () => {
      document.getElementById('floor-plan')?.scrollIntoView();
      const row = list.querySelector(`[data-id="${selected.id}"]`);
      if (row) list.scrollTop = row.offsetTop - list.offsetTop - 8;
    };
    reveal();
    window.addEventListener('load', () => setTimeout(reveal, 0), { once: true });
  }
})();

// ---------- Stand request form: posts to /exhibit/stand-request, then shows the thank-you ----------
(function () {
  const form = document.getElementById('stand-request');
  const modal = document.getElementById('request-success');
  if (!form || !modal) return;
  const summary = form.querySelector('[data-form-error]');

  const clearErrors = () => {
    form.querySelectorAll('.field-error').forEach((n) => n.remove());
    form.querySelectorAll('[aria-invalid]').forEach((n) => n.removeAttribute('aria-invalid'));
    if (summary) summary.hidden = true;
  };
  const showErrors = (errors) => {
    let first = null;
    Object.entries(errors || {}).forEach(([name, messages]) => {
      const input = form.elements[name];
      if (!input || !input.closest) return;
      input.setAttribute('aria-invalid', 'true');
      input.closest('.field').append(Object.assign(document.createElement('p'), { className: 'field-error', textContent: messages[0] }));
      first = first || input;
    });
    if (first) first.focus();
    return Boolean(first);
  };

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    clearErrors();
    if (!window.HCDC.captcha.ok(form)) return;
    const button = form.querySelector('[type="submit"]');
    window.HCDC.working(button, window.HCDC.send(form.action, { body: new FormData(form) })).then((result) => {
      window.HCDC.captcha.reset(form);
      if (!result.ok) {
        if (!showErrors(result.data.errors) && summary) { summary.textContent = result.data.message; summary.hidden = false; }
        return;
      }
      modal.querySelectorAll('[data-out]').forEach((node) => { node.textContent = form.elements[node.dataset.out].value.trim(); });
      const stand = form.elements.preferred_stand.value;
      modal.querySelector('[data-out-stand]').textContent = /^[AB]\d{2}$/.test(stand) ? ` about stand ${stand}` : '';
      form.reset();
      modal.showModal();
    });
  });

  modal.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => modal.close()));
  modal.addEventListener('click', (event) => { if (event.target === modal) modal.close(); });
})();
