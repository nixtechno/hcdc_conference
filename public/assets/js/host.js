// HCDC 2027 — host admin behaviour (/host/...). Each section below runs only on its own page.
// Requests go through window.HCDC.send (site.js), which adds the CSRF token and returns JSON.

(function () {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
  const esc = (value) => String(value == null ? '' : value).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const send = (url, options) => window.HCDC.send(url, options);
  // Runs a request while the button shows its processing state.
  const working = (button, request) => window.HCDC.working(button, request);

  // ------------------------------------------------------------------ toast
  const toastBox = $('[data-toast]');
  let toastTimer;
  // html must already be escaped (server messages are).
  const toast = (html, kind = 'success') => {
    if (!toastBox) return;
    $('[data-toast-text]', toastBox).innerHTML = html;
    toastBox.classList.toggle('is-error', kind === 'error');
    toastBox.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toastBox.hidden = true; }, kind === 'error' ? 10000 : 6000);
  };
  if (toastBox) {
    $('[data-toast-close]', toastBox).addEventListener('click', () => { toastBox.hidden = true; });
    if (!toastBox.hidden) toastTimer = setTimeout(() => { toastBox.hidden = true; }, 8000); // a flash from the last request
  }
  const fail = (result) => toast(esc(result.data.message), 'error');

  // ------------------------------------------------------------------ drawers
  $$('[data-open]').forEach((button) => button.addEventListener('click', () => {
    const dialog = document.getElementById(button.dataset.open);
    if (dialog && !dialog.open) dialog.showModal();
  }));
  $$('dialog.host-drawer').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog || event.target.closest('[data-close]')) dialog.close();
    });
  });

  // ------------------------------------------------------------------ copy
  const copy = (text, label) => {
    const done = () => toast(`${esc(label || text)} copied.`);
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(done, done);
    else {
      const area = Object.assign(document.createElement('textarea'), { value: text });
      document.body.append(area); area.select();
      try { document.execCommand('copy'); } catch (e) { /* ignore */ }
      area.remove(); done();
    }
  };
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-copy]');
    if (button) copy(button.dataset.copy, `Code ${button.dataset.copy}`);
  });

  // Server validation errors (422) onto a form: a message under each field, the first focused.
  const showErrors = (form, errors, summary) => {
    $$('.field-error', form).forEach((n) => n.remove());
    $$('[aria-invalid]', form).forEach((n) => n.removeAttribute('aria-invalid'));
    let first = null;
    Object.entries(errors || {}).forEach(([name, messages]) => {
      // Laravel reports array fields as guests.0.email; the form names them guests[0][email].
      const input = form.elements[name] || form.elements[name.replace(/\.([^.]+)/g, '[$1]')];
      if (!input || !input.closest) return;
      input.setAttribute('aria-invalid', 'true');
      const note = Object.assign(document.createElement('p'), { className: 'field-error', textContent: messages[0] });
      input.closest('.field').append(note);
      first = first || input;
    });
    if (summary) { summary.textContent = first ? 'Check the fields marked below.' : ''; summary.hidden = !first; }
    if (first) first.focus();
    return Boolean(first);
  };

  // ------------------------------------------------------------------ sign in
  const login = $('#host-login');
  if (login) {
    login.addEventListener('submit', (event) => {
      const error = $('[data-login-error]', login);
      if (!login.checkValidity()) {
        event.preventDefault();
        error.textContent = 'Enter your email address and password.';
        error.hidden = false;
        $$(':invalid', login)[0].focus();
        return;
      }
      error.hidden = true;
      if (!window.HCDC.captcha.ok(login)) { event.preventDefault(); return; }
      if (login.dataset.sending) return;
      login.dataset.sending = '1';
      window.HCDC.loading($('[type="submit"]', login), 60000); // stays busy until the next page loads
    });
  }

  // ------------------------------------------------------------------ list filters
  // A select marked data-autosubmit applies its filter at once.
  $$('[data-filters] [data-autosubmit]').forEach((select) => select.addEventListener('change', () => select.form.submit()));

  // ------------------------------------------------------------------ invitations
  const invites = $('[data-invites]');
  if (invites) {
    // Filters: the type select applies at once; search applies on Enter.
    const filters = $('[data-filters]', invites);
    $('[data-type]', filters).addEventListener('change', () => filters.submit());

    // Email / resend: the host types the address in a small drawer.
    const sendDrawer = $('#send-drawer');
    const sendForm = $('[data-send-form]', sendDrawer);
    let sendButton = null;
    $('[data-rows]', invites).addEventListener('click', (event) => {
      const button = event.target.closest('[data-send]');
      if (!button) return;
      sendButton = button;
      showErrors(sendForm, {}, $('[data-form-error]', sendForm));
      $('[data-send-code]', sendDrawer).textContent = button.dataset.code;
      $('[data-send-people]', sendDrawer).textContent = `Registers ${button.dataset.people}.`;
      sendForm.elements.email.value = button.dataset.email || '';
      sendDrawer.showModal();
      sendForm.elements.email.select();
    });
    sendForm.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!sendButton) return;
      const button = sendButton;
      const row = button.closest('tr');
      const submit = $('button[type="submit"]', sendForm);
      working(submit, send(button.dataset.send, { body: { email: sendForm.elements.email.value.trim() } })).then((result) => {
        if (result.status === 422 && showErrors(sendForm, result.data.errors, $('[data-form-error]', sendForm))) return;
        if (!result.ok) { fail(result); return; }
        sendDrawer.close();
        if (row.dataset.status === 'not_sent') {
          row.dataset.status = 'emailed';
          const pill = $('[data-pill]', row);
          pill.className = 'pill is-emailed';
          pill.textContent = 'Emailed';
        }
        $('[data-when]', row).textContent = result.data.when;
        button.dataset.email = result.data.email;
        button.lastChild.textContent = 'Resend';
        toast(result.data.message);
      });
    });

    // New invitation
    const newDrawer = $('#new-drawer');
    const newForm = $('#new-invite');
    newDrawer.addEventListener('close', () => showErrors(newForm, {}, $('[data-form-error]', newForm)));

    // Other people on the code: one card each, named guests[n][field]. Cards renumber as people are taken off.
    const guests = $('[data-guests]', newForm);
    if (guests) {
      const list = $('[data-guest-list]', guests);
      const template = $('[data-guest-template]', guests);
      const add = $('[data-guest-add]', guests);
      const max = Number(guests.dataset.max) || 24;
      let next = 0;
      const renumber = () => {
        $$('.guest-card', list).forEach((card, i) => { $('[data-guest-num]', card).textContent = String(i + 2); });
        add.hidden = list.children.length >= max;
      };
      add.addEventListener('click', () => {
        const card = template.content.firstElementChild.cloneNode(true);
        const n = next++;
        $$('[data-name]', card).forEach((input) => {
          input.name = `guests[${n}][${input.dataset.name}]`;
          input.id = `ng-${n}-${input.dataset.name}`;
        });
        $$('[data-for]', card).forEach((label) => { label.htmlFor = `ng-${n}-${label.dataset.for}`; });
        const lead = newForm.elements.type.value;
        if (lead) $('[data-name="type"]', card).value = lead;
        list.append(card);
        renumber();
        $('[data-name="firstname"]', card).focus();
      });
      list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-guest-remove]');
        if (!button) return;
        list.removeChild(button.closest('.guest-card'));
        renumber();
        add.focus();
      });
      newForm.addEventListener('reset', () => { list.textContent = ''; renumber(); });
    }
    newForm.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!newForm.checkValidity()) { newForm.reportValidity(); return; }
      const button = event.submitter || $('[type="submit"]', newForm);
      const body = new FormData(newForm);
      body.set('then', button.value);
      working(button, send(newForm.action, { body })).then((result) => {
        if (result.ok) { window.location.href = result.data.redirect; return; }
        if (!showErrors(newForm, result.data.errors, $('[data-form-error]', newForm))) fail(result);
      });
    });

    // Bulk upload: check the file first, then import.
    const bulk = $('#bulk-drawer');
    const start = $('[data-bulk-start]', bulk);
    const checked = $('[data-bulk-checked]', bulk);
    const foot = $('[data-bulk-foot]', bulk);
    const file = $('[data-file]', bulk);
    const drop = $('[data-dropzone]', bulk);
    const error = $('[data-bulk-error]', bulk);
    const importButton = $('[data-import]', bulk);
    const warn = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5m0 3.5v.01M10.3 4.3 2.6 18a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0z"/></svg>';
    let token = null;
    const resetBulk = () => {
      start.hidden = false; checked.hidden = true; foot.hidden = true; file.value = ''; token = null;
      $('[data-checking]', bulk).hidden = true; error.hidden = true;
    };
    bulk.addEventListener('close', resetBulk);

    const check = (picked) => {
      if (!picked) return;
      error.hidden = true;
      $('[data-checking]', bulk).hidden = false;
      const body = new FormData();
      body.append('file', picked);
      send(bulk.dataset.checkUrl, { body }).then((result) => {
        $('[data-checking]', bulk).hidden = true;
        file.value = '';
        if (!result.ok) {
          error.textContent = (result.data.errors && result.data.errors.file ? result.data.errors.file[0] : result.data.message);
          error.hidden = false;
          return;
        }
        const d = result.data;
        token = d.token;
        $('[data-file-name]', bulk).textContent = d.name;
        $('[data-file-rows]', bulk).textContent = `${d.total} ${d.total === 1 ? 'guest' : 'guests'} checked`;
        $('[data-bulk-ready]', bulk).textContent = d.ready;
        $('[data-bulk-bad]', bulk).textContent = d.problems.length;
        $('[data-bulk-bad-box]', bulk).hidden = d.problems.length === 0;
        $('[data-bulk-problems-box]', bulk).hidden = d.problems.length === 0;
        $('[data-bulk-email-box]', bulk).hidden = d.problems.length > 0;
        $('[data-bulk-problems]', bulk).innerHTML = d.problems.map((p) => `<li>${warn}<span><b>Row ${p.row}</b>${p.name ? ` (${esc(p.name)})` : ''} · ${p.messages.map(esc).join(' ')}</span></li>`).join('');
        importButton.hidden = !token;
        importButton.textContent = `Import ${d.ready} ${d.ready === 1 ? 'invitation' : 'invitations'}`;
        start.hidden = true; checked.hidden = false; foot.hidden = false;
        (token ? importButton : $('[data-bulk-reset]', bulk)).focus();
      });
    };
    file.addEventListener('change', () => check(file.files[0]));
    ['dragenter', 'dragover'].forEach((type) => drop.addEventListener(type, (e) => { e.preventDefault(); drop.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach((type) => drop.addEventListener(type, () => drop.classList.remove('is-over')));
    drop.addEventListener('drop', (e) => { e.preventDefault(); check(e.dataTransfer.files[0]); });
    $('[data-bulk-reset]', bulk).addEventListener('click', resetBulk);
    importButton.addEventListener('click', () => {
      const body = { token, email: $('[data-bulk-email]', bulk).checked };
      working(importButton, send(bulk.dataset.importUrl, { body })).then((result) => {
        if (result.ok) { window.location.href = result.data.redirect; return; }
        resetBulk();
        error.textContent = result.data.message;
        error.hidden = false;
      });
    });
  }

  // Exposed for the stand requests and stands pages (host-exhibition.js).
  window.HostAdmin = { $, $$, esc, send, working, toast, fail, copy, showErrors };
})();
