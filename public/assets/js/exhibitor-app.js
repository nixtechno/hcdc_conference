/* HCDC 2027 exhibitor app: offline scan queue and sync, install prompts, note autosave, booth form
   helpers and the service worker. The scanner (exhibitor-scan.js) uses window.ExApp. */
(function () {
  'use strict';

  var body = document.body;
  var standId = body.dataset.standId;
  var QUEUE_KEY = 'hcdc-exhibitor-queue-' + standId;
  var DISMISS_KEY = 'hcdc-exhibitor-install-dismissed';
  var syncing = false;
  var installPrompt = null;
  var listeners = [];

  // ------------------------------------------------------------ storage (may be blocked)
  function read(key, fallback) {
    try { var v = localStorage.getItem(key); return v ? JSON.parse(v) : fallback; } catch (e) { return fallback; }
  }
  function write(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); return true; } catch (e) { return false; }
  }

  // ------------------------------------------------------------ requests
  function token() {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : '';
  }

  function post(url, data, timeoutMs) {
    var controller = 'AbortController' in window ? new AbortController() : null;
    var timer = controller && timeoutMs ? setTimeout(function () { controller.abort(); }, timeoutMs) : null;
    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token(), 'X-Requested-With': 'XMLHttpRequest' },
      body: JSON.stringify(data),
      signal: controller ? controller.signal : undefined
    }).then(function (res) {
      if (timer) clearTimeout(timer);
      return res.json().catch(function () { return {}; }).then(function (json) { return { status: res.status, ok: res.ok, data: json }; });
    }, function (err) {
      if (timer) clearTimeout(timer);
      throw err;
    });
  }

  /** After a long time offline the page's CSRF token may have expired: fetch a fresh one. */
  function refreshToken() {
    return fetch(body.dataset.sessionUrl, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (res) { return res.ok ? res.json() : Promise.reject(res.status); })
      .then(function (json) {
        var m = document.querySelector('meta[name="csrf-token"]');
        if (m && json.token) m.content = json.token;
      });
  }

  function postWithRetry(url, data, timeoutMs) {
    return post(url, data, timeoutMs).then(function (r) {
      if (r.status !== 419) return r;
      return refreshToken().then(function () { return post(url, data, timeoutMs); });
    });
  }

  // ------------------------------------------------------------ queue
  function queue() { return read(QUEUE_KEY, []); }

  function uid() {
    if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
    return 'q' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10);
  }

  /** Keep a scan on this phone until it reaches the server. Returns false if it's already waiting. */
  function enqueue(code) {
    var items = queue();
    if (items.some(function (i) { return i.code === code; })) return false;
    items.push({ client_id: uid(), code: code, scanned_at: new Date().toISOString() });
    write(QUEUE_KEY, items);
    changed();
    return true;
  }

  function remove(clientId) {
    write(QUEUE_KEY, queue().filter(function (i) { return i.client_id !== clientId; }));
  }

  /** Send queued scans one by one. Stops at the first network failure. */
  function sync() {
    if (syncing || !navigator.onLine) return Promise.resolve();
    var items = queue();
    if (!items.length) return Promise.resolve();
    syncing = true;
    var saved = 0, rejected = [];

    function next(i) {
      if (i >= items.length) return Promise.resolve();
      var item = items[i];
      return postWithRetry(body.dataset.scanUrl, item, 15000).then(function (r) {
        if (r.status === 401) { signedOut(); return Promise.reject('signed-out'); }
        if (r.ok) { remove(item.client_id); saved++; return next(i + 1); }
        if (r.status === 422) { remove(item.client_id); rejected.push(item.code); return next(i + 1); }
        return Promise.reject(r.status); // 429 / 5xx: try again later
      });
    }

    return next(0).catch(function () {}).then(function () {
      syncing = false;
      changed();
      if (saved) toast(saved === 1 ? '1 queued scan synced' : saved + ' queued scans synced');
      if (rejected.length) toast(rejected.length === 1 ? 'Badge ' + rejected[0] + ' wasn’t recognised and was removed' : rejected.length + ' queued badges weren’t recognised and were removed');
      if (saved && document.querySelector('[data-refresh-on-sync]')) location.reload();
    });
  }

  function signedOut() {
    toast('Your session has ended. Sign in again to sync your scans.');
  }

  function changed() {
    var n = queue().length;
    renderStatus(n);
    listeners.forEach(function (fn) { fn(n); });
  }

  function renderStatus(n) {
    var status = document.querySelector('[data-sync-status]');
    if (status) {
      var text = status.querySelector('[data-sync-text]');
      status.classList.toggle('is-pending', n > 0 && navigator.onLine);
      status.classList.toggle('is-offline', !navigator.onLine);
      text.textContent = !navigator.onLine
        ? (n ? 'Offline · ' + n + ' waiting' : 'Offline')
        : (n ? n + (n === 1 ? ' scan' : ' scans') + ' waiting to sync' : 'All scans synced');
    }

    var count = document.querySelector('[data-pending-count]');
    if (count) {
      count.textContent = n;
      count.classList.toggle('is-pending', n > 0);
      var detail = document.querySelector('[data-pending-detail]');
      if (detail) detail.textContent = n ? (navigator.onLine ? 'Syncing…' : 'Will sync when you’re back online') : 'Everything is synced';
    }

    var list = document.querySelector('[data-pending-list]');
    if (list) {
      var holder = list.querySelector('[data-pending-items]');
      holder.textContent = '';
      queue().forEach(function (item) {
        var row = document.createElement('div');
        row.className = 'app-row';
        row.innerHTML = '<span class="app-avatar is-pending" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg></span><span class="app-row-text"><strong></strong><span>Name appears when this syncs</span></span><span class="app-row-meta"><time></time></span>';
        row.querySelector('strong').textContent = 'Badge ' + item.code;
        var t = new Date(item.scanned_at);
        row.querySelector('time').textContent = ('0' + t.getHours()).slice(-2) + ':' + ('0' + t.getMinutes()).slice(-2);
        holder.appendChild(row);
      });
      list.hidden = n === 0;
    }
  }

  // ------------------------------------------------------------ toast
  var toastTimer;
  function toast(message) {
    var el = document.querySelector('[data-toast]');
    if (!el) return;
    el.textContent = message;
    el.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.hidden = true; }, 3500);
  }

  // ------------------------------------------------------------ install
  function standalone() {
    return window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  }
  function isIOS() {
    return /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  }

  function promptInstall() {
    if (!installPrompt) return false;
    installPrompt.prompt();
    installPrompt.userChoice.then(function (choice) {
      installPrompt = null;
      if (choice.outcome === 'accepted') { write(DISMISS_KEY, true); renderInstall(); }
    });
    return true;
  }

  function renderInstall() {
    var installed = standalone();
    var card = document.querySelector('[data-install-card]');
    if (card) card.hidden = installed || read(DISMISS_KEY, false) || !(installPrompt || isIOS());
    document.querySelectorAll('[data-installed-hide]').forEach(function (el) { el.hidden = installed; });

    var done = document.querySelector('[data-install-done]');
    if (done) {
      done.hidden = !installed;
      document.querySelector('[data-install-prompt]').hidden = installed || !installPrompt;
      document.querySelector('[data-install-ios]').hidden = installed || !isIOS();
      document.querySelector('[data-install-other]').hidden = installed || isIOS() || !!installPrompt;
    }
  }

  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    installPrompt = e;
    renderInstall();
  });
  window.addEventListener('appinstalled', function () { installPrompt = null; write(DISMISS_KEY, true); renderInstall(); });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-install-button]');
    if (btn && promptInstall()) e.preventDefault();
    if (e.target.closest('[data-install-dismiss]')) {
      write(DISMISS_KEY, true);
      renderInstall();
    }
  });

  // ------------------------------------------------------------ visitor note autosave
  var note = document.querySelector('[data-note-url]');
  if (note) {
    var noteStatus = document.querySelector('[data-note-status]');
    var noteTimer, lastSaved = note.value;
    var saveNote = function () {
      clearTimeout(noteTimer);
      if (note.value === lastSaved) return;
      var value = note.value;
      noteStatus.classList.remove('is-error');
      noteStatus.textContent = 'Saving…';
      postWithRetry(note.dataset.noteUrl, { note: value }, 10000).then(function (r) {
        if (!r.ok) throw r.status;
        lastSaved = value;
        noteStatus.textContent = 'Saved';
      }).catch(function () {
        noteStatus.classList.add('is-error');
        noteStatus.textContent = 'Not saved. Check your connection.';
      });
    };
    note.addEventListener('input', function () { clearTimeout(noteTimer); noteTimer = setTimeout(saveNote, 800); });
    note.addEventListener('blur', saveNote);
    window.addEventListener('online', saveNote);
  }

  // ------------------------------------------------------------ booth forms
  var about = document.querySelector('[data-word-limit]');
  if (about) {
    var limit = +about.dataset.wordLimit;
    var counter = document.querySelector('[data-word-count]');
    var count = function () {
      var words = (about.value.trim().match(/\S+/g) || []).length;
      counter.textContent = words + ' of ' + limit + ' words';
      counter.classList.toggle('is-over', words > limit);
    };
    about.addEventListener('input', count);
    count();
  }

  var logoInput = document.querySelector('[data-logo-input]');
  if (logoInput) {
    logoInput.addEventListener('change', function () {
      var file = logoInput.files && logoInput.files[0];
      if (!file) return;
      var preview = document.querySelector('[data-logo-preview]');
      var img = document.createElement('img');
      img.alt = 'New logo';
      img.src = URL.createObjectURL(file);
      preview.textContent = '';
      preview.appendChild(img);
    });
  }

  document.querySelectorAll('[data-photo-form] [data-autosubmit]').forEach(function (input) {
    input.addEventListener('change', function () {
      if (!input.files || !input.files.length) return;
      input.form.classList.add('is-busy');
      input.form.submit();
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) { if (!confirm(form.dataset.confirm)) e.preventDefault(); });
  });

  // Signing out: warn about scans still on the phone, and clear cached pages (they hold visitor details).
  var signout = document.querySelector('[data-signout]');
  if (signout) {
    signout.addEventListener('submit', function (e) {
      var n = queue().length;
      if (n && !confirm(n + (n === 1 ? ' scan hasn’t' : ' scans haven’t') + ' synced yet. They stay on this phone and sync when you sign in again. Sign out anyway?')) {
        e.preventDefault();
        return;
      }
      if (navigator.serviceWorker && navigator.serviceWorker.controller) navigator.serviceWorker.controller.postMessage({ type: 'clear-pages' });
    });
  }

  // ------------------------------------------------------------ service worker
  if ('serviceWorker' in navigator && body.dataset.swUrl) {
    navigator.serviceWorker.register(body.dataset.swUrl).then(function () {
      return navigator.serviceWorker.ready;
    }).then(function (reg) {
      // Cache the main screens once per visit so the app opens without signal.
      try { if (sessionStorage.getItem('hcdc-exhibitor-warm')) return; sessionStorage.setItem('hcdc-exhibitor-warm', '1'); } catch (e) {}
      var urls = (body.dataset.warm || '').split(' ').filter(Boolean);
      if (reg.active) reg.active.postMessage({ type: 'warm', urls: urls });
    }).catch(function () {});
  }

  // ------------------------------------------------------------ start
  window.addEventListener('online', function () { changed(); sync(); });
  window.addEventListener('offline', changed);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) sync(); });
  setInterval(function () { if (queue().length) sync(); }, 30000);

  window.ExApp = {
    post: postWithRetry,
    enqueue: enqueue,
    queue: queue,
    sync: sync,
    toast: toast,
    onQueueChange: function (fn) { listeners.push(fn); fn(queue().length); },
    signedOut: signedOut,
    scanUrl: body.dataset.scanUrl,
    signinUrl: body.dataset.signinUrl
  };

  renderInstall();
  changed();
  sync();
})();
