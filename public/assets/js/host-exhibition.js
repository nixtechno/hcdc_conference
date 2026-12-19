// HCDC 2027 host admin: stand requests (/host/stand-requests) and stands (/host/stands).
// Starts from window.HOST_DATA.state (App\Support\Exhibition::hostState). Every action is a request
// to Host\ExhibitionController, which answers with the whole new state; the page redraws from it.
// Needs host.js (window.HostAdmin) and exhibition-floor-plan.js (window.HCDC_FLOOR_PLAN).

(function () {
  const { $, $$, esc, send, working, toast, fail, showErrors } = window.HostAdmin;
  const DATA = window.HOST_DATA || {};
  const PLAN = window.HCDC_FLOOR_PLAN;
  if (!PLAN) return;

  // ------------------------------------------------------------------ shared state
  const state = { stands: DATA.state.stands || {}, requests: DATA.state.requests || [] };
  const url = (name, id) => DATA.urls[name].replace('__ID__', encodeURIComponent(id));
  // Applies a server answer: new state plus a message. Returns false (after saying why) if it failed.
  const apply = (result) => {
    if (result.data.state) { state.stands = result.data.state.stands; state.requests = result.data.state.requests; }
    if (!result.ok) { fail(result); return false; }
    toast(result.data.message, result.data.ok === false ? 'error' : 'success');
    return result.data.ok !== false;
  };

  const META = Object.fromEntries(PLAN.stands.map((s) => [s.id, s]));
  const IDS = PLAN.stands.map((s) => s.id).sort();
  const statusOf = (id) => (state.stands[id] ? state.stands[id].status : 'available');
  const sizeOf = (id) => `Type ${META[id].type} · ${META[id].area} m²`;
  const dimsOf = (id) => (META[id].type === 'A' ? '3 × 3 m' : '2 × 3 m');
  const available = () => IDS.filter((id) => statusOf(id) === 'available');
  const requestFor = (standId) => state.requests.find((r) => r.stand === standId && r.status === 'allocated');
  const STATUS = { available: 'Available', sent: 'Code sent', claimed: 'Claimed' };

  const updateBadge = () => {
    const n = state.requests.filter((r) => r.status === 'new').length;
    $$('[data-new-badge]').forEach((badge) => {
      badge.hidden = n === 0;
      badge.firstChild.textContent = n;
    });
  };

  const svgIcon = (d) => `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
  const ICON = {
    arrow: svgIcon('M4 12h16m-7-7 7 7-7 7'), mail: svgIcon('M4 6h16v12H4zM4 7l8 6 8-6'), copy: svgIcon('M9 9h10v10H9zM5 15V5h10'),
    user: svgIcon('M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5'), check: svgIcon('M5 12.5l4.5 4.5L19 7.5'),
  };
  const pill = (text, kind) => `<span class="pill is-${kind}">${esc(text)}</span>`;
  const whoCard = (s) => `<div class="who-card"><span>Exhibitor</span><strong>${esc(s.company)}</strong>
      <p>${ICON.user}${esc(s.contact)}</p><p>${ICON.mail}<a href="mailto:${esc(s.email)}">${esc(s.email)}</a></p></div>`;
  const sentNote = (s, fresh) => (s.sent ? `Emailed to ${esc(s.email)} ${fresh ? 'just now' : 'on ' + esc(s.sent)}` : `Not emailed yet: the email didn’t go through. Use <b>Resend claim code</b>.`);
  const codeBox = (s, note) => `<div class="code-box"><span>Claim code</span>
      <div><strong>${esc(s.code)}</strong><button class="host-small" type="button" data-copy="${esc(s.code)}">${ICON.copy}Copy</button></div>
      <p>${note}</p></div>`;

  // A two-step "are you sure" for destructive actions, shown in place of the button.
  const confirmInline = (zone, question, yesLabel, onYes) => {
    const original = zone.innerHTML;
    zone.innerHTML = `<div class="confirm-row"><span>${question}</span><button class="host-small" type="button" data-yes data-loading-text="Working…" style="color: #a2401b; border-color: #e3b9a6">${yesLabel}</button><button class="host-link" type="button" data-no>Keep it</button></div>`;
    $('[data-yes]', zone).focus();
    $('[data-yes]', zone).addEventListener('click', (event) => onYes(event.currentTarget));
    $('[data-no]', zone).addEventListener('click', () => { zone.innerHTML = original; });
  };

  updateBadge();

  // ================================================================== stand requests
  const reqRoot = $('[data-requests]');
  if (reqRoot) {
    const list = $('[data-list]', reqRoot);
    const detail = $('[data-detail]', reqRoot);
    const filters = $$('[data-filter]', reqRoot);
    let filter = 'new';
    let selected = null;
    let sticky = null; // keeps a just-changed request in the list until the filter changes
    let justAllocated = false;

    const fromHash = state.requests.find((r) => `#${r.id}` === location.hash);
    if (fromHash) { filter = 'all'; selected = fromHash.id; }

    const visible = () => state.requests.filter((r) => filter === 'all' || r.status === filter || r.id === sticky);
    const label = (r) => ({ new: 'New', allocated: `Allocated · ${r.stand}`, declined: 'Declined' }[r.status]);

    const renderList = () => {
      filters.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.filter === filter)));
      ['new', 'allocated', 'declined'].forEach((k) => { $(`[data-count="${k}"]`, reqRoot).textContent = state.requests.filter((r) => r.status === k).length; });
      $('[data-count="all"]', reqRoot).textContent = state.requests.length;
      const items = visible();
      list.innerHTML = items.length ? items.map((r) => `<li><button type="button" data-id="${r.id}"${r.id === selected ? ' aria-current="true"' : ''}>
          <span class="top"><strong>${esc(r.company)}</strong><span class="date">${esc(r.date)}</span></span>
          <span class="sub">${esc(r.contact)} · ${esc(r.sector)}</span>
          <span class="bottom"><span class="wants">Wants: ${esc(/^[AB]\d\d$/.test(r.preferred) ? 'Stand ' + r.preferred : r.preferred)}</span>${pill(label(r), r.status)}</span>
        </button></li>`).join('') : '<li class="rq-empty">No requests here.</li>';
    };

    const standOptions = (r) => {
      let ids = available();
      let note = 'Agree the rate with them before you send the claim code.';
      let pick = ids[0];
      if (/^[AB]\d\d$/.test(r.preferred)) {
        if (ids.includes(r.preferred)) { pick = r.preferred; note = `Their preferred stand, ${r.preferred}, is free. ` + note; }
        else note = `Their preferred stand, ${r.preferred}, is taken. Pick another. ` + note;
      } else if (/Type ([AB])/.test(r.preferred)) {
        const t = r.preferred.match(/Type ([AB])/)[1];
        ids = ids.filter((id) => META[id].type === t).concat(ids.filter((id) => META[id].type !== t));
        pick = ids[0];
      }
      const opts = ids.map((id) => `<option value="${id}"${id === pick ? ' selected' : ''}>${id} · ${sizeOf(id)}${id === r.preferred ? ' · preferred' : ''}</option>`).join('');
      return { opts, note, pick, none: ids.length === 0 };
    };

    const rows = (r) => `<div class="rq-rows">
        <div class="rq-row"><span>Contact person</span><b>${esc(r.contact)}</b></div>
        <div class="rq-row"><span>Email</span><b><a href="mailto:${esc(r.email)}">${esc(r.email)}</a></b></div>
        ${r.phone ? `<div class="rq-row"><span>Phone</span><b><a href="tel:${esc(r.phone)}">${esc(r.phone)}</a></b></div>` : ''}
        <div class="rq-row"><span>Business sector</span><b>${esc(r.sector)}</b></div>
        <div class="rq-row"><span>Preferred stand</span><b>${esc(/^[AB]\d\d$/.test(r.preferred) ? `${r.preferred} · ${sizeOf(r.preferred)}` : r.preferred)}</b></div>
        ${r.requirements ? `<div class="rq-row" style="display: block"><span>Requirements</span><p class="rq-req">${esc(r.requirements)}</p></div>` : ''}
      </div>`;

    const renderDetail = () => {
      const r = state.requests.find((x) => x.id === selected);
      if (!r) { detail.innerHTML = '<p class="hint">Choose a request to see its details.</p>'; return; }
      let box = '';
      if (r.status === 'new') {
        const o = standOptions(r);
        box = `<form class="rq-box" data-allocate novalidate>
            <h3>Allocate a stand</h3>
            <p>${esc(o.note)}</p>
            <div class="two">
              <div class="field"><label for="rq-stand">Stand</label><select id="rq-stand" name="stand" required>${o.opts}</select></div>
              <div class="field"><label for="rq-rate">Agreed rate <span class="opt">(optional)</span></label><input id="rq-rate" name="rate" maxlength="60" placeholder="e.g. ₦ amount"></div>
            </div>
            <div class="buttons">
              <button class="button-gold" type="submit" data-loading-text="Allocating…"${o.none ? ' disabled' : ''}>Allocate and send claim code ${ICON.arrow}</button>
              <a class="button-ghost" href="${DATA.urls.stands}#stand-${o.pick}" data-plan-link>See it on the plan</a>
              <span class="push" data-decline-zone><button class="host-link is-danger" type="button" data-decline>Decline request</button></span>
            </div>
          </form>`;
      } else if (r.status === 'allocated') {
        const s = state.stands[r.stand] || {};
        const claimed = s.status === 'claimed';
        box = `<div class="rq-box is-done">
            <div class="rq-done-head"><span>${ICON.check}</span><div>
              <h3>${justAllocated ? `Stand ${r.stand} allocated` : `Allocated stand ${r.stand}`}</h3>
              <p>${claimed ? `Claimed by ${esc(s.company)} on ${esc(s.claimed)}.` : `${s.sent ? `We emailed ${esc(r.contact)} the claim code.` : `The claim code for ${esc(r.contact)} is below.`} When they enter it on the exhibitor portal, the stand is linked to ${esc(r.company)}.`}</p>
            </div></div>
            ${claimed ? '' : codeBox(s, sentNote(s, justAllocated))}
            <div class="buttons">
              <a class="button-ghost" href="${DATA.urls.stands}#stand-${r.stand}">View stand ${r.stand}</a>
              ${claimed ? '' : `<button class="button-ghost" type="button" data-resend data-loading-text="Sending…">${ICON.mail}Resend claim code</button>
              <span class="push" data-undo-zone><button class="host-link" type="button" data-undo>Undo allocation</button></span>`}
            </div>
          </div>`;
      } else {
        box = `<div class="rq-box"><h3>Declined${r.decided ? ' on ' + esc(r.decided) : ''}</h3>
            <p>The request stays here so you can reopen it if things change.</p>
            <div class="buttons"><button class="button-ghost" type="button" data-reopen>Reopen request</button></div></div>`;
      }
      detail.innerHTML = `<div class="detail-title"><div><p class="detail-kicker">Stand request · received ${esc(r.date)}</p><h2>${esc(r.company)}</h2></div>${pill(label(r), r.status)}</div>
        ${rows(r)}${box}`;
      justAllocated = false;
    };

    const render = () => { renderList(); renderDetail(); updateBadge(); };

    filters.forEach((b) => b.addEventListener('click', () => {
      filter = b.dataset.filter; sticky = null;
      if (!visible().some((r) => r.id === selected)) selected = (visible()[0] || {}).id || null;
      render();
    }));
    list.addEventListener('click', (event) => {
      const item = event.target.closest('[data-id]');
      if (!item) return;
      selected = item.dataset.id; sticky = null;
      history.replaceState(null, '', `#${selected}`);
      render();
    });

    detail.addEventListener('change', (event) => {
      if (event.target.name === 'stand') $('[data-plan-link]', detail).href = `${DATA.urls.stands}#stand-${event.target.value}`;
    });
    detail.addEventListener('submit', (event) => {
      event.preventDefault();
      const form = event.target;
      const r = state.requests.find((x) => x.id === selected);
      const standId = form.stand.value;
      working($('[type="submit"]', form), send(url('allocate', standId), { body: { request: r.key, rate: form.rate.value.trim() } })).then((result) => {
        const ok = apply(result);
        if (ok) { sticky = r.id; justAllocated = true; }
        render();
      });
    });
    detail.addEventListener('click', (event) => {
      const r = state.requests.find((x) => x.id === selected);
      if (!r) return;
      if (event.target.closest('[data-decline]')) {
        confirmInline($('[data-decline-zone]', detail), 'Decline this request?', 'Decline', (yes) => {
          working(yes, send(url('decline', r.key))).then((result) => { apply(result); sticky = r.id; render(); });
        });
      } else if (event.target.closest('[data-reopen]')) {
        const button = event.target.closest('[data-reopen]');
        working(button, send(url('reopen', r.key))).then((result) => { apply(result); sticky = r.id; render(); });
      } else if (event.target.closest('[data-undo]')) {
        const standId = r.stand;
        confirmInline($('[data-undo-zone]', detail), `Undo? The claim code for ${standId} stops working.`, 'Undo allocation', (yes) => {
          working(yes, send(url('release', standId), { method: 'DELETE' })).then((result) => { apply(result); sticky = r.id; render(); });
        });
      } else if (event.target.closest('[data-resend]')) {
        const button = event.target.closest('[data-resend]');
        working(button, send(url('resend', r.stand))).then((result) => { apply(result); render(); });
      }
    });

    if (!selected) selected = (visible()[0] || {}).id || null;
    render();
  }

  // ================================================================== stands
  const stRoot = $('[data-stands]');
  if (stRoot) {
    const stage = $('[data-stage]', stRoot);
    const panel = $('[data-panel]', stRoot);
    const NS = 'http://www.w3.org/2000/svg';
    const el = (name, attrs, parent) => {
      const node = document.createElementNS(NS, name);
      Object.entries(attrs || {}).forEach(([k, v]) => node.setAttribute(k, v));
      if (parent) parent.append(node);
      return node;
    };
    const text = (parent, x, y, value, size, fill, weight = 700) => {
      const t = el('text', { x, y, 'font-size': size, 'font-weight': weight, fill, 'text-anchor': 'middle', 'dominant-baseline': 'central', 'font-family': 'Plus Jakarta Sans, Arial, sans-serif', 'pointer-events': 'none' }, parent);
      t.textContent = value;
      return t;
    };

    // Draw the plan once; paint() recolours the stands.
    const svg = el('svg', { viewBox: '-6 -6 742 644', role: 'group', 'aria-label': 'Floor plan coloured by stand status' }, stage);
    el('rect', { x: 0, y: 0, width: PLAN.width, height: PLAN.height, rx: 4, fill: '#f7f7ee', stroke: '#91a799', 'stroke-width': 1.2 }, svg);
    PLAN.blocked.forEach(([x, y, w, h]) => el('rect', { x, y, width: w, height: h, fill: '#e9ece6' }, svg));
    PLAN.walls.forEach(([x, y, w, h]) => el('rect', { x, y, width: w, height: h, fill: '#c4d0c7', stroke: '#a9baad', 'stroke-width': 0.6 }, svg));
    PLAN.columns.forEach(([x, y, w, h]) => el('rect', { x, y, width: w, height: h, fill: '#aab8a9', stroke: '#879e8e', 'stroke-width': 0.6 }, svg));
    PLAN.facilities.forEach((f) => {
      const [x, y, w, h] = f.box;
      const look = { hall: ['#efece0', '#d8d0b1', '#7d7a67', 11], vip: ['#eee6f1', '#c9bbd0', '#6a5a72', 10], flow: ['#f1f7ec', '#cedfcc', '#254b37', 8] }[f.kind];
      el('rect', { x, y, width: w, height: h, fill: look[0], stroke: look[1] }, svg);
      text(svg, x + w / 2, y + h / 2, f.kind === 'vip' ? 'VIP' : f.label.toUpperCase(), look[3], look[2]);
    });
    const shapes = {};
    PLAN.stands.forEach((s) => {
      const [x, y, w, h] = s.box;
      const g = el('g', { class: 'stand', tabindex: 0, role: 'button', 'data-id': s.id }, svg);
      const r = el('rect', { x: x + 0.8, y: y + 0.8, width: w - 1.6, height: h - 1.6, rx: 1.5 }, g);
      const t = text(g, x + w / 2, y + h / 2, s.id, 9.5, '#2c6a45', 800);
      shapes[s.id] = { g, r, t };
    });

    let selected = null;
    const LOOK = {
      available: ['#ffffff', '#86b195', 1, '#2c6a45'], sent: ['#f7e4ad', '#c99a2e', 1.2, '#6b4708'],
      claimed: ['#0d3f33', '#0d3f33', 0.9, '#ffffff'], selected: ['#e5bd55', '#061b16', 3.2, '#061b16'],
    };
    const paint = () => {
      IDS.forEach((id) => {
        const st = statusOf(id);
        const [fill, stroke, sw, color] = LOOK[id === selected ? 'selected' : st];
        const { g, r, t } = shapes[id];
        r.setAttribute('fill', fill); r.setAttribute('stroke', stroke); r.setAttribute('stroke-width', sw); t.setAttribute('fill', color);
        const s = state.stands[id];
        g.setAttribute('aria-label', `Stand ${id}, ${STATUS[st].toLowerCase()}${s ? `, ${s.company}` : ''}`);
        g.setAttribute('aria-pressed', String(id === selected));
      });
    };

    const renderStats = () => {
      const count = (st) => IDS.filter((id) => statusOf(id) === st).length;
      $('[data-stat="available"]', stRoot).textContent = count('available');
      $('[data-stat="sent"]', stRoot).textContent = count('sent');
      $('[data-stat="claimed"]', stRoot).textContent = count('claimed');
      $('[data-stat="requests"]', stRoot).textContent = state.requests.filter((r) => r.status === 'new').length;
      const taken = IDS.filter((id) => state.stands[id]);
      $('[data-alloc-count]', stRoot).textContent = `${taken.length} of ${IDS.length}`;
      $('[data-alloc]', stRoot).innerHTML = taken.length ? taken.map((id) => {
        const s = state.stands[id];
        return `<tr><td><button class="host-link" type="button" data-pick="${id}">${id}</button></td><td style="color: var(--muted)">${sizeOf(id)}</td>
          <td class="host-who"><strong>${esc(s.company)}</strong><span>${esc(s.contact)} · ${esc(s.email)}</span></td>
          <td>${pill(STATUS[s.status], s.status)}</td><td style="color: var(--muted)">${s.status === 'claimed' ? 'Claimed' : 'Sent'} ${esc(s.date)}</td></tr>`;
      }).join('') : '<tr><td class="host-empty" colspan="5">No stands allocated yet.</td></tr>';
      $('[data-options]', stRoot).innerHTML = IDS.map((id) => `<option value="${id}${state.stands[id] ? ' · ' + esc(state.stands[id].company) : ''}"></option>`).join('');
    };

    const head = (id, st) => `<div class="detail-title"><div><p class="detail-kicker">${sizeOf(id)} · ${dimsOf(id)}${META[id].double ? ' · open on two sides' : ''}</p><h2>Stand ${id}</h2></div>${pill(STATUS[st], st)}</div>`;
    let justAllocated = false;

    const renderPanel = () => {
      const id = selected;
      const st = statusOf(id);
      const s = state.stands[id];
      if (st === 'available') {
        const open = state.requests.filter((r) => r.status === 'new');
        const opts = open.map((r) => `<option value="${r.id}">${esc(r.company)} · ${esc(/^[AB]\d\d$/.test(r.preferred) ? 'asked for ' + r.preferred : r.preferred)}</option>`).join('');
        panel.innerHTML = `${head(id, st)}
          <p class="hint" style="font-size: .86rem">Allocate this stand to a request from the website, or to an exhibitor you’ve agreed terms with directly.</p>
          <form data-allocate novalidate style="display: flex; flex-direction: column; gap: 14px">
            <div class="field"><label for="st-to">Allocate to</label><select id="st-to" name="to">${opts}<option value="other">Someone else…</option></select></div>
            <div data-other hidden style="display: flex; flex-direction: column; gap: 14px">
              <div class="field"><label for="st-company">Company / organisation <span class="req" aria-hidden="true">*</span></label><input id="st-company" name="company" maxlength="190"></div>
              <div class="field"><label for="st-contact">Contact person <span class="req" aria-hidden="true">*</span></label><input id="st-contact" name="contact" maxlength="190"></div>
              <div class="field"><label for="st-email">Email address <span class="req" aria-hidden="true">*</span></label><input id="st-email" name="email" type="email" maxlength="190"></div>
            </div>
            <div class="note-muted" data-who-note></div>
            <button class="button-gold" type="submit" data-loading-text="Allocating…" style="align-self: flex-start">Allocate and send claim code ${ICON.arrow}</button>
          </form>`;
        const form = $('[data-allocate]', panel);
        const syncOther = () => {
          const other = form.to.value === 'other';
          $('[data-other]', form).hidden = !other;
          ['company', 'contact', 'email'].forEach((n) => { form[n].required = other; });
          const r = state.requests.find((x) => x.id === form.to.value);
          $('[data-who-note]', form).innerHTML = r
            ? `We’ll email <b>${esc(r.email)}</b> a claim code. Claiming it links the stand to their organisation and opens their exhibitor portal.`
            : 'We’ll email them a claim code. Claiming it links the stand to their organisation and opens their exhibitor portal.';
        };
        form.to.addEventListener('change', syncOther);
        syncOther();
        form.addEventListener('submit', (event) => {
          event.preventDefault();
          if (!form.checkValidity()) { form.reportValidity(); return; }
          const r = state.requests.find((x) => x.id === form.to.value);
          const body = r ? { request: r.key } : { company: form.company.value.trim(), contact: form.contact.value.trim(), email: form.email.value.trim() };
          working($('[type="submit"]', form), send(url('allocate', id), { body })).then((result) => {
            if (!result.ok && result.data.errors && showErrors(form, result.data.errors)) return;
            if (apply(result)) justAllocated = true;
            refresh();
          });
        });
      } else if (st === 'sent') {
        const r = requestFor(id);
        panel.innerHTML = `${head(id, st)}
          ${justAllocated ? `<div class="note-ok">${ICON.check}<span><b>Allocated.</b> The claim code is on its way.</span></div>` : ''}
          ${whoCard(s)}
          ${codeBox(s, `${sentNote(s, justAllocated)} · not claimed yet`)}
          <div class="buttons"><button class="button-gold" type="button" data-resend data-loading-text="Sending…">${ICON.mail}Resend claim code</button>
            ${r ? `<a class="button-ghost" href="${DATA.urls.requests}#${r.id}">View request</a>` : ''}</div>
          <div class="danger-zone" data-zone><button class="host-link is-danger" type="button" data-cancel>Cancel allocation</button><p>The claim code stops working and the stand becomes available.</p></div>`;
      } else {
        panel.innerHTML = `${head(id, st)}
          ${whoCard(s)}
          <div class="facts"><div><span>Claimed</span><b>${esc(s.claimed)}</b></div><div><span>${s.rate ? 'Agreed rate' : 'Phone'}</span><b>${esc(s.rate || s.phone || 'Not given')}</b></div></div>
          <div class="buttons"><a class="button-ghost" href="mailto:${esc(s.email)}">${ICON.mail}Email exhibitor</a></div>
          <div class="danger-zone" data-zone><button class="host-link is-danger" type="button" data-release>Release stand</button><p>Unlinks the exhibitor and makes the stand available again.</p></div>`;
      }
      justAllocated = false;
    };

    const refresh = () => { paint(); renderStats(); renderPanel(); updateBadge(); };
    const select = (id, { scroll = false } = {}) => {
      if (!META[id]) return;
      selected = id;
      history.replaceState(null, '', `#stand-${id}`);
      refresh();
      if (scroll) $('.st-grid', stRoot).scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    svg.addEventListener('click', (event) => { const g = event.target.closest('.stand'); if (g) select(g.dataset.id); });
    svg.addEventListener('keydown', (event) => {
      const g = event.target.closest('.stand');
      if (g && (event.key === 'Enter' || event.key === ' ')) { event.preventDefault(); select(g.dataset.id); }
    });
    stRoot.addEventListener('click', (event) => {
      const pick = event.target.closest('[data-pick]');
      if (pick) select(pick.dataset.pick, { scroll: true });
    });
    panel.addEventListener('click', (event) => {
      const id = selected;
      const s = state.stands[id];
      if (event.target.closest('[data-resend]')) {
        working(event.target.closest('[data-resend]'), send(url('resend', id))).then((result) => { apply(result); refresh(); });
      } else if (event.target.closest('[data-cancel]')) {
        confirmInline($('[data-zone]', panel), `Cancel ${id}? Its claim code stops working.`, 'Cancel allocation', (yes) => {
          working(yes, send(url('release', id), { method: 'DELETE' })).then((result) => { apply(result); refresh(); });
        });
      } else if (event.target.closest('[data-release]')) {
        confirmInline($('[data-zone]', panel), `Release ${id} from ${esc(s.company)}?`, 'Release stand', (yes) => {
          working(yes, send(url('release', id), { method: 'DELETE' })).then((result) => { apply(result); refresh(); });
        });
      }
    });

    const find = $('[data-find]', stRoot);
    const findStand = () => {
      const q = $('input', find).value.trim().toLowerCase();
      if (!q) return false;
      const id = IDS.find((x) => q.startsWith(x.toLowerCase()))
        || IDS.find((x) => state.stands[x] && state.stands[x].company.toLowerCase().includes(q));
      if (id) { select(id); $('input', find).value = ''; return true; }
      return false;
    };
    find.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!findStand()) toast('No stand or exhibitor matches that.');
    });
    $('input', find).addEventListener('change', findStand);

    $('[data-export]').addEventListener('click', () => {
      const lines = [['stand', 'type', 'area_m2', 'status', 'company', 'contact', 'email', 'phone', 'agreed_rate', 'claim_code', 'code_sent', 'claimed']];
      IDS.forEach((id) => {
        const s = state.stands[id] || {};
        lines.push([id, META[id].type, META[id].area, statusOf(id), s.company || '', s.contact || '', s.email || '', s.phone || '', s.rate || '', s.code || '', s.sent || '', s.claimed || '']);
      });
      const csv = lines.map((l) => l.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\r\n');
      const link = Object.assign(document.createElement('a'), { href: URL.createObjectURL(new Blob([csv], { type: 'text/csv' })), download: 'hcdc-stands.csv' });
      document.body.append(link); link.click(); link.remove();
      setTimeout(() => URL.revokeObjectURL(link.href), 1000);
    });

    const hash = location.hash.match(/^#stand-([AB]\d\d)$/i);
    select(hash && META[hash[1].toUpperCase()] ? hash[1].toUpperCase() : 'B12');
  }
})();
