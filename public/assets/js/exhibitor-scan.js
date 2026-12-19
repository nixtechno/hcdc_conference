/* HCDC 2027 exhibitor app: badge scanner. The camera stays on so badges can be scanned back to back.
   Reads QR codes with the browser's BarcodeDetector where there is one, otherwise jsQR (loaded from
   the CDN and cached by the service worker). Each scan shows "Visitor saved" with the name, or
   "Scan queued" with no signal; window.ExApp (exhibitor-app.js) keeps and syncs the queue. */
(function () {
  'use strict';

  var root = document.querySelector('[data-scanner]');
  if (!root || !window.ExApp) return;

  var JSQR_URL = document.currentScript && document.currentScript.dataset.jsqr;
  var video = root.querySelector('[data-video]');
  var canvas = root.querySelector('[data-canvas]');
  var frame = root.querySelector('[data-frame]');
  var card = root.querySelector('[data-result]');
  var hint = root.querySelector('[data-hint]');
  var torch = root.querySelector('[data-torch]');
  var countEl = root.querySelector('[data-count-text]');
  var offlinePill = root.querySelector('[data-offline-pill]');
  var offlineText = root.querySelector('[data-offline-text]');
  var blocked = root.querySelector('[data-blocked]');
  var blockedText = root.querySelector('[data-blocked-text]');

  var DEFAULT_HINT = hint.textContent;
  var NEXT_HINT = 'Ready for the next badge. Add notes later from your visitors list.';
  var ICONS = {
    ok: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4.5 12.75 6 6 9-13.5"/></svg>',
    queued: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z"/></svg>',
    error: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>'
  };

  var stream = null, track = null, detector = null, jsQR = null;
  var busy = false, running = false, lastRaw = '', lastRawAt = 0, resetTimer = null, lastTick = 0;
  var count = +root.dataset.count || 0;

  // ------------------------------------------------------------ result card
  function show(kind, kicker, title, sub) {
    clearTimeout(resetTimer);
    card.className = 'scan-card' + (kind === 'ok' ? '' : ' is-' + kind);
    card.querySelector('[data-result-icon]').innerHTML = ICONS[kind];
    card.querySelector('[data-result-kicker]').textContent = kicker;
    card.querySelector('[data-result-title]').textContent = title;
    card.querySelector('[data-result-sub]').textContent = sub || '';
    // Re-show so screen readers announce it and the entry animation plays for back-to-back scans.
    card.hidden = true;
    void card.offsetWidth;
    card.hidden = false;
    frame.className = 'scan-frame ' + (kind === 'ok' ? 'is-saved' : 'is-' + kind);
    hint.textContent = kind === 'error' ? DEFAULT_HINT : NEXT_HINT;
    resetTimer = setTimeout(function () {
      card.hidden = true;
      frame.className = 'scan-frame';
      hint.textContent = DEFAULT_HINT;
    }, kind === 'error' ? 3500 : 4500);
  }

  function buzz(pattern) { if (navigator.vibrate) navigator.vibrate(pattern); }

  function setCount(n) {
    count = n;
    countEl.textContent = n;
    countEl.setAttribute('aria-label', n + ' visitors scanned');
  }

  function renderOffline(pending) {
    var off = !navigator.onLine;
    offlinePill.hidden = !off && !pending;
    offlineText.textContent = (off ? 'No signal' : 'Syncing') + (pending ? ' · ' + pending + (pending === 1 ? ' scan' : ' scans') + ' waiting to sync' : ' · scans will sync later');
  }
  ExApp.onQueueChange(renderOffline);
  window.addEventListener('online', function () { renderOffline(ExApp.queue().length); });
  window.addEventListener('offline', function () { renderOffline(ExApp.queue().length); });

  // ------------------------------------------------------------ handling a read
  function badgeCode(raw) {
    var m = String(raw).toUpperCase().match(/HCDC-?([A-Z0-9]{4,10})/);
    return m ? 'HCDC-' + m[1] : null;
  }

  function queued(code) {
    ExApp.enqueue(code);
    show('queued', 'Scan queued', 'Badge ' + code, 'Name appears when you’re back online.');
    buzz(80);
  }

  function handle(raw) {
    var now = Date.now();
    if (raw === lastRaw && now - lastRawAt < 4000) return; // same badge still in view
    lastRaw = raw;
    lastRawAt = now;

    var code = badgeCode(raw);
    if (!code) {
      show('error', 'Not an HCDC badge', 'This QR code isn’t a visitor badge', 'Scan the QR code on the HCDC 2027 badge.');
      buzz([40, 60, 40]);
      return;
    }
    if (!navigator.onLine) { queued(code); return; }

    busy = true;
    ExApp.post(ExApp.scanUrl, { code: code, scanned_at: new Date().toISOString() }, 6000).then(function (r) {
      if (r.ok) {
        var s = r.data.scan || {};
        setCount(r.data.count || count);
        show('ok', r.data.status === 'already' ? 'Already on your list' : 'Visitor saved', s.name || code, s.organisation || s.position || '');
        buzz(r.data.status === 'already' ? [30, 50, 30] : 60);
      } else if (r.status === 422) {
        var msg = r.data.errors && r.data.errors.code ? r.data.errors.code[0] : 'This badge isn’t recognised.';
        show('error', 'Not recognised', code, msg);
        buzz([40, 60, 40]);
      } else if (r.status === 401) {
        ExApp.enqueue(code);
        show('error', 'Signed out', 'Scan kept on this phone', 'Sign in again to sync it.');
      } else {
        queued(code); // 429 / server trouble: keep it and sync later
      }
    }).catch(function () {
      queued(code); // no signal after all, or too slow
    }).then(function () {
      setTimeout(function () { busy = false; }, 900);
    });
  }

  // ------------------------------------------------------------ reading frames
  function loadJsQR() {
    if (window.jsQR) return Promise.resolve(window.jsQR);
    return new Promise(function (resolve, reject) {
      var s = document.createElement('script');
      s.src = JSQR_URL;
      s.crossOrigin = 'anonymous';
      s.onload = function () { window.jsQR ? resolve(window.jsQR) : reject(new Error('jsQR missing')); };
      s.onerror = function () { reject(new Error('jsQR failed to load')); };
      document.head.appendChild(s);
    });
  }

  function setupDetector() {
    if ('BarcodeDetector' in window) {
      return BarcodeDetector.getSupportedFormats().then(function (formats) {
        if (formats.indexOf('qr_code') === -1) throw new Error('no qr');
        detector = new BarcodeDetector({ formats: ['qr_code'] });
      }).catch(function () { return loadJsQR().then(function (fn) { jsQR = fn; }); });
    }
    return loadJsQR().then(function (fn) { jsQR = fn; });
  }

  function readFrame() {
    if (detector) {
      return detector.detect(video).then(function (codes) { return codes.length ? codes[0].rawValue : null; });
    }
    var w = video.videoWidth, h = video.videoHeight;
    if (!w || !h) return Promise.resolve(null);
    var scale = Math.min(1, 720 / Math.max(w, h));
    canvas.width = Math.round(w * scale);
    canvas.height = Math.round(h * scale);
    var ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    var img = ctx.getImageData(0, 0, canvas.width, canvas.height);
    var result = jsQR(img.data, img.width, img.height, { inversionAttempts: 'dontInvert' });
    return Promise.resolve(result ? result.data : null);
  }

  function tick(t) {
    if (!running) return;
    requestAnimationFrame(tick);
    if (busy || t - lastTick < 120 || video.readyState < 2) return;
    lastTick = t;
    busy = true;
    readFrame().then(function (raw) {
      busy = false;
      if (raw) handle(raw);
    }, function () { busy = false; });
  }

  // ------------------------------------------------------------ camera
  function fail(err) {
    stop();
    var name = err && err.name;
    blockedText.textContent =
      !navigator.mediaDevices ? 'The camera needs a secure (https) connection. Open the app from its https address.'
      : name === 'NotAllowedError' ? 'Allow camera access for this site in your browser settings, then try again.'
      : name === 'NotFoundError' || name === 'OverconstrainedError' ? 'No camera was found on this device.'
      : name === 'NotReadableError' ? 'Another app is using the camera. Close it, then try again.'
      : err && /jsQR/.test(err.message) ? 'The scanner couldn’t load. Connect to the internet once, then try again.'
      : 'The camera couldn’t start. Try again.';
    blocked.hidden = false;
  }

  function start() {
    blocked.hidden = true;
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) { fail(); return; }
    Promise.all([
      navigator.mediaDevices.getUserMedia({ audio: false, video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } } }),
      setupDetector()
    ]).then(function (res) {
      stream = res[0];
      track = stream.getVideoTracks()[0];
      video.srcObject = stream;
      return video.play();
    }).then(function () {
      running = true;
      requestAnimationFrame(tick);
      var caps = track && track.getCapabilities ? track.getCapabilities() : {};
      torch.hidden = !caps.torch;
      torch.setAttribute('aria-pressed', 'false');
    }).catch(fail);
  }

  function stop() {
    running = false;
    if (stream) stream.getTracks().forEach(function (t) { t.stop(); });
    stream = null;
    track = null;
  }

  torch.addEventListener('click', function () {
    if (!track) return;
    var on = torch.getAttribute('aria-pressed') !== 'true';
    track.applyConstraints({ advanced: [{ torch: on }] }).then(function () {
      torch.setAttribute('aria-pressed', on ? 'true' : 'false');
    }).catch(function () { torch.hidden = true; });
  });

  root.querySelector('[data-retry]').addEventListener('click', start);

  // Release the camera when the app goes to the background; pick up again on return.
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) stop();
    else if (!stream && blocked.hidden) start();
  });
  window.addEventListener('pagehide', stop);

  start();
})();
