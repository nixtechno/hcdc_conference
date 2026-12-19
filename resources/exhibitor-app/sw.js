/* HCDC 2027 exhibitor app service worker, served by ExhibitorAppController@worker at
   /exhibitor-portal/sw.js (scope /exhibitor-portal/). VERSION (below) changes with this file and the
   app's CSS/JS, which refreshes the caches.
   - App screens: network first, falling back to the last copy, so the app opens with no signal.
   - Static files (CSS, JS, icons, fonts, the jsQR scanner library): cache first.
   - POSTs (scans, notes, booth edits) always go to the network; the page queues scans itself.
   Cached screens hold visitor details, so signing out clears them. */
var VERSION = '__VERSION__';
var STATIC = 'hcdc-exhibitor-static-' + VERSION;
var PAGES = 'hcdc-exhibitor-pages';
var SHELL = [
  '/assets/css/exhibitor-app.css',
  '/assets/js/exhibitor-app.js',
  '/assets/js/exhibitor-scan.js',
  '/assets/hcdc-2027.svg',
  '/assets/favicon.svg',
  '/assets/exhibitor-app/exhibitor-app-192.png'
];
var NO_CACHE = /\/(visitors\/export|contact\.vcf|session|sw\.js|manifest\.webmanifest)/;

self.addEventListener('install', function (event) {
  event.waitUntil(caches.open(STATIC).then(function (cache) {
    return Promise.all(SHELL.map(function (url) { return cache.add(url).catch(function () {}); }));
  }).then(function () { return self.skipWaiting(); }));
});

self.addEventListener('activate', function (event) {
  event.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k.indexOf('hcdc-exhibitor-static-') === 0 && k !== STATIC; }).map(function (k) { return caches.delete(k); }));
  }).then(function () { return self.clients.claim(); }));
});

function cacheable(res) {
  return res && res.ok && !res.redirected && (res.type === 'basic' || res.type === 'cors');
}

function offlinePage() {
  return new Response(
    '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline · HCDC 2027 Exhibitor</title>' +
    '<body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;font:16px/1.5 system-ui,sans-serif;color:#13211c;text-align:center;padding:24px">' +
    '<div><h1 style="font-size:22px;margin:0 0 8px">You’re offline</h1><p style="margin:0 0 16px;color:#55635c">This screen hasn’t been opened on this phone yet. Connect to the internet and try again.</p>' +
    '<a href="/exhibitor-portal/scan" style="color:#0d3f33;font-weight:700">Open the scanner</a></div></body>',
    { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
  );
}

self.addEventListener('fetch', function (event) {
  var req = event.request;
  if (req.method !== 'GET') return;
  var url = new URL(req.url);

  // App screens.
  if (url.origin === self.location.origin && url.pathname.indexOf('/exhibitor-portal/') === 0) {
    if (NO_CACHE.test(url.pathname) || req.mode !== 'navigate' && !/\/booth\/media\//.test(url.pathname)) return;
    event.respondWith(fetch(req).then(function (res) {
      if (cacheable(res)) {
        var copy = res.clone();
        caches.open(PAGES).then(function (c) { c.put(url.pathname + url.search, copy); });
      }
      return res;
    }).catch(function () {
      return caches.open(PAGES).then(function (c) {
        return c.match(url.pathname + url.search).then(function (hit) {
          return hit || c.match(url.pathname).then(function (h) { return h || (req.mode === 'navigate' ? offlinePage() : Response.error()); });
        });
      });
    }));
    return;
  }

  // Static files from this site, Google Fonts and the jsQR library.
  var isStatic = (url.origin === self.location.origin && url.pathname.indexOf('/assets/') === 0)
    || url.hostname === 'fonts.googleapis.com' || url.hostname === 'fonts.gstatic.com'
    || (url.hostname === 'cdn.jsdelivr.net' && url.pathname.indexOf('/npm/jsqr@') === 0);
  if (!isStatic) return;
  event.respondWith(caches.open(STATIC).then(function (cache) {
    return cache.match(req, { ignoreSearch: url.origin === self.location.origin }).then(function (hit) {
      var network = fetch(req).then(function (res) {
        if (cacheable(res) || res.type === 'opaque') cache.put(req, res.clone());
        return res;
      });
      return hit || network;
    });
  }));
});

self.addEventListener('message', function (event) {
  var data = event.data || {};
  if (data.type === 'clear-pages') {
    event.waitUntil(caches.delete(PAGES));
  }
  if (data.type === 'warm' && Array.isArray(data.urls)) {
    event.waitUntil(caches.open(PAGES).then(function (cache) {
      return Promise.all(data.urls.map(function (u) {
        var url = new URL(u, self.location.origin);
        if (url.origin !== self.location.origin) return null;
        return fetch(url.href, { credentials: 'same-origin' }).then(function (res) {
          if (cacheable(res)) return cache.put(url.pathname, res);
        }).catch(function () {});
      }));
    }));
  }
});
