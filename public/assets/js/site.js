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
  window.HCDC = Object.assign(window.HCDC || {}, { loading });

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
