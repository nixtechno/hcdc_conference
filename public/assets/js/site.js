// HCDC 2027 — shared site behaviour, loaded on every public page by
// resources/views/site/layout.blade.php.

(function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Scroll reveal for anything marked data-reveal (styles in site.css).
  const revealItems = document.querySelectorAll('[data-reveal]');
  if (reduceMotion.matches || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  } else {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -7% 0px' });
    revealItems.forEach((item) => revealObserver.observe(item));
  }

  // Inner-page header: menu toggle on small screens.
  const header = document.querySelector('.site-header');
  const menuToggle = header && header.querySelector('.site-menu-toggle');
  if (menuToggle) {
    const setOpen = (open) => {
      header.classList.toggle('is-open', open);
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    };
    menuToggle.addEventListener('click', () => setOpen(!header.classList.contains('is-open')));
    header.querySelectorAll('.site-nav a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setOpen(false); });
  }

  // Submit buttons: a short "processing" state. HCDC.loading(button) shows a spinner and the
  // button's data-loading-text, and resolves after a moment (front-end demo; once wired up,
  // keep it until the request returns). Call the returned promise's value to restore it.
  const loading = (button, ms = 1100) => new Promise((resolve) => {
    const original = button.innerHTML;
    button.dataset.idleHtml = original;
    const restore = () => {
      button.innerHTML = original;
      button.classList.remove('is-loading');
      button.removeAttribute('aria-busy');
    };
    button.classList.add('is-loading');
    button.setAttribute('aria-busy', 'true');
    button.innerHTML = `<span class="btn-spinner" aria-hidden="true"></span><span>${button.dataset.loadingText || 'Please wait…'}</span>`;
    setTimeout(() => resolve(restore), ms);
  });
  // JSON requests to the app. body: a FormData, a plain object, or nothing. Resolves to
  // { ok, status, data } and never rejects; a network failure gives status 0 and a message.
  // Validation errors (422) come back as data.errors { field: [messages] } and data.message.
  const send = (url, { method = 'POST', body } = {}) => {
    const token = document.querySelector('meta[name="csrf-token"]');
    const headers = { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    if (token) headers['X-CSRF-TOKEN'] = token.content;
    let payload = body;
    if (body && !(body instanceof FormData)) { headers['Content-Type'] = 'application/json'; payload = JSON.stringify(body); }
    return fetch(url, { method, headers, body: payload, credentials: 'same-origin' })
      .then((res) => res.json().catch(() => ({})).then((data) => {
        if (res.status === 419) data.message = 'This page has been open a while. Reload it and try again.';
        else if (!res.ok && !data.message) data.message = 'Something went wrong. Try again in a moment.';
        return { ok: res.ok, status: res.status, data };
      }))
      .catch(() => ({ ok: false, status: 0, data: { message: 'You seem to be offline. Check your connection and try again.' } }));
  };
  // Keep a button in its "processing" state while a request runs (at least a short moment).
  const working = (button, request) => Promise.all([loading(button, 450), request]).then(([restore, result]) => { restore(); return result; });
  // reCAPTCHA (resources/views/partials/captcha.blade.php). Widgets render explicitly so a page
  // can have more than one. ok(form): true if the form has no widget or it's ticked; otherwise it
  // shows a note under the widget. reset(form): a new tick is needed after every submit.
  const widgetOf = (form) => {
    const el = form && form.querySelector('.g-recaptcha');
    return el && window.grecaptcha && el.dataset.widget !== undefined ? { el, id: Number(el.dataset.widget) } : null;
  };
  window.hcdcCaptchaReady = () => {
    document.querySelectorAll('.g-recaptcha').forEach((el) => {
      if (el.dataset.widget !== undefined) return;
      // Less than the widget's 304px to spare (small phones): use reCAPTCHA's compact size. A hidden
      // form step measures 0, so it keeps the normal size.
      const room = el.parentNode.clientWidth;
      el.dataset.widget = window.grecaptcha.render(el, {
        sitekey: el.dataset.sitekey,
        size: el.dataset.size || (room > 0 && room < 304 ? 'compact' : 'normal'),
        callback: () => { const note = el.parentNode.querySelector('.field-error'); if (note) note.remove(); },
      });
    });
  };
  const captcha = {
    note(form, message) {
      const box = form.querySelector('.captcha-field');
      if (!box) return;
      const old = box.querySelector('.field-error');
      if (old) old.remove();
      box.append(Object.assign(document.createElement('p'), { className: 'field-error', textContent: message }));
      box.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    },
    ok(form) {
      const field = form && form.querySelector('.captcha-field');
      if (!field) return true;
      const widget = widgetOf(form);
      if (widget && window.grecaptcha.getResponse(widget.id)) return true;
      captcha.note(form, widget ? 'Tick “I’m not a robot” first.' : 'The robot check is still loading. Try again in a moment.');
      return false;
    },
    reset(form) {
      const widget = widgetOf(form);
      if (widget) window.grecaptcha.reset(widget.id);
    },
  };
  // Plain forms with a widget: don't submit until it's ticked.
  document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.matches('form[data-loading]') && !captcha.ok(form)) { event.preventDefault(); event.stopImmediatePropagation(); }
  }, true);
  window.HCDC = Object.assign(window.HCDC || {}, { loading, send, working, captcha });

  // Plain GET/POST forms marked data-loading: show the processing state, then submit.
  document.querySelectorAll('form[data-loading]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (form.dataset.sending) return;
      event.preventDefault();
      const button = event.submitter || form.querySelector('[type="submit"]');
      form.dataset.sending = '1';
      loading(button, 800).then(() => form.submit());
    });
  });
  // Coming back with the Back button: undo any processing state left from before.
  window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('form[data-sending]').forEach((form) => { delete form.dataset.sending; });
    document.querySelectorAll('.is-loading').forEach((button) => {
      button.innerHTML = button.dataset.idleHtml || button.innerHTML;
      button.classList.remove('is-loading');
      button.removeAttribute('aria-busy');
    });
  });
})();

/* Cookie banner: shown until the visitor picks Accept all or Essential only. The choice lives in
   localStorage (wrapped in try/catch: private windows can refuse storage). */
(function () {
  var KEY = 'hcdc-cookie-consent';
  var banner = document.querySelector('[data-cookie-banner]');
  function read() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
  function write(value) { try { if (value) { localStorage.setItem(KEY, value); } else { localStorage.removeItem(KEY); } } catch (e) {} }
  function show() {
    if (!banner) return;
    banner.hidden = false;
    requestAnimationFrame(function () { requestAnimationFrame(function () { banner.classList.add('is-shown'); }); });
  }
  function hide() {
    if (!banner) return;
    banner.classList.remove('is-shown');
    setTimeout(function () { banner.hidden = true; }, 420);
  }
  if (banner) {
    banner.addEventListener('click', function (event) {
      var button = event.target.closest('[data-cookie-choice]');
      if (!button) return;
      write(button.getAttribute('data-cookie-choice'));
      hide();
    });
    if (!read()) setTimeout(show, 600);
  }
  document.querySelectorAll('[data-cookie-reset]').forEach(function (button) {
    button.addEventListener('click', function () { write(null); show(); });
  });
})();
