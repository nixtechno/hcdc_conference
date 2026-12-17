(function () {
  'use strict';

  var COUNTDOWN_TARGET = '2026-08-11T09:00:00+01:00';

  // ---- Keep the hero's negative top-margin in sync with the real header
  // height, so the hero always starts flush under the header regardless of
  // how many lines the brand text wraps to or how fonts load in. ----
  var siteHeaderEl = document.getElementById('site-header');
  function syncHeaderHeight() {
    document.documentElement.style.setProperty('--header-h', siteHeaderEl.getBoundingClientRect().height + 'px');
  }
  syncHeaderHeight();
  window.addEventListener('resize', syncHeaderHeight);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(syncHeaderHeight);
  }

  // ---- Page loader — waits for the hero video to be ready to play before
  // revealing the page, with a timeout safety net so a slow/broken video
  // never traps the visitor behind the loader. ----
  var pageLoader = document.getElementById('page-loader');
  if (pageLoader) {
    document.body.style.overflow = 'hidden';
    var loaderHidden = false;
    var hideLoader = function () {
      if (loaderHidden) return;
      loaderHidden = true;
      pageLoader.classList.add('is-hidden');
      document.body.style.overflow = '';
    };
    var heroVideoEl = document.querySelector('.hero-video');
    if (heroVideoEl) {
      if (heroVideoEl.readyState >= 3) {
        hideLoader();
      } else {
        heroVideoEl.addEventListener('canplay', hideLoader, { once: true });
        heroVideoEl.addEventListener('error', hideLoader, { once: true });
      }
    } else {
      hideLoader();
    }
    setTimeout(hideLoader, 6000);
  }

  // ---- Countdown ----
  function tickCountdown() {
    var target = Date.parse(COUNTDOWN_TARGET);
    var s = Math.max(0, Math.floor((target - Date.now()) / 1000));
    var v = {
      d: Math.floor(s / 86400),
      h: Math.floor(s / 3600) % 24,
      m: Math.floor(s / 60) % 60,
      s: s % 60
    };
    document.querySelectorAll('[data-cd]').forEach(function (el) {
      var k = el.getAttribute('data-cd');
      if (!(k in v)) return;
      el.textContent = String(v[k]).padStart(2, '0');
    });
  }
  tickCountdown();
  setInterval(tickCountdown, 1000);

  // ---- Reveal on scroll ----
  var revealEls = document.querySelectorAll('[data-rv]');
  function countUp(node) {
    var to = parseFloat(node.getAttribute('data-count'));
    if (isNaN(to)) return;
    var t0 = performance.now(), dur = 900;
    function step(t) {
      var p = Math.min(1, (t - t0) / dur);
      node.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  var countedUp = new WeakSet();
  function reveal(el) {
    el.classList.add('is-visible');
    var cnt = el.querySelector('[data-count]');
    if (cnt && !countedUp.has(cnt)) { countedUp.add(cnt); countUp(cnt); }
  }
  function unreveal(el) {
    el.classList.remove('is-visible');
  }
  if ('IntersectionObserver' in window) {
    // Bidirectional: elements animate in when they enter the viewport and
    // animate back out when they leave, so the motion replays on the way
    // back up the page too (not just a one-shot reveal).
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) reveal(e.target);
        else unreveal(e.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
    // Fallback in case something never intersects (e.g. hidden tab)
    setTimeout(function () {
      revealEls.forEach(function (el) {
        if (el.getBoundingClientRect().width > 0 && !el.classList.contains('is-visible')) reveal(el);
      });
    }, 4000);
  } else {
    revealEls.forEach(reveal);
  }

  // ---- Sticky header background on scroll ----
  var header = document.getElementById('site-header');
  function setHeaderState() {
    header.classList.toggle('is-scrolled', window.scrollY > 140);
  }
  window.addEventListener('scroll', setHeaderState, { passive: true });
  setHeaderState();

  // ---- Mobile nav toggle ----
  var navToggle = document.getElementById('nav-toggle');
  var siteNav = document.getElementById('site-nav');
  navToggle.addEventListener('click', function () {
    var open = siteNav.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  siteNav.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', function () {
      siteNav.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
    });
  });

  // ---- Parallax on hero background ----
  var heroLayersWrap = document.getElementById('hero-layers');
  if (heroLayersWrap) {
    window.addEventListener('scroll', function () {
      heroLayersWrap.style.transform = 'translate3d(0,' + (window.scrollY * 0.25) + 'px,0) scale(1.15)';
    }, { passive: true });
  }

  // ---- Modals ----
  function openModal(name) {
    var m = document.querySelector('[data-modal="' + name + '"]');
    if (!m) return;
    m.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }
  function closeModal(m) {
    if (!m) return;
    m.classList.remove('is-open');
    document.body.style.overflow = '';
  }
  document.addEventListener('click', function (e) {
    var opener = e.target.closest('[data-open-modal]');
    if (opener) openModal(opener.getAttribute('data-open-modal'));
    var closer = e.target.closest('[data-close-modal]');
    if (closer) closeModal(closer.closest('[data-modal]'));
    if (e.target.hasAttribute('data-modal')) closeModal(e.target);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('[data-modal].is-open').forEach(closeModal);
    }
  });

  // ---- Register — "I have a code" flow ----
  // Step 1: enter a code (+ captcha) -> POST /api/code_auth, which either
  //   validates + expands the code's quota into temp_profile rows, or
  //   returns the rows already created for a code in progress.
  // Step 2: fill in each pass's details -> POST /api/code_summary, saving
  //   them onto those temp_profile rows.
  // Step 3: review -> POST /api/final_save, which moves the temp rows into
  //   the real profiles table, emails QR codes and retires the code.
  (function registerCodeFlow() {
    var modal = document.getElementById('modal-register');
    if (!modal) return;

    var stepEls = {
      1: modal.querySelector('.reg-step[data-reg-step="1"]'),
      2: modal.querySelector('.reg-step[data-reg-step="2"]'),
      3: modal.querySelector('.reg-step[data-reg-step="3"]')
    };
    var dotEls = modal.querySelectorAll('[data-step-dot]');
    var codeForm = document.getElementById('reg-code-form');
    var codeInput = document.getElementById('reg-code-input');
    var codeError = document.getElementById('reg-code-error');
    var codeLabel = document.getElementById('reg-code-label');
    var detailsForm = document.getElementById('reg-details-form');
    var detailsError = document.getElementById('reg-details-error');
    var slotsWrap = document.getElementById('reg-slots');
    var reviewList = document.getElementById('reg-review-list');
    var reviewError = document.getElementById('reg-review-error');
    var finalBtn = document.getElementById('reg-final-submit');
    var successPanel = document.getElementById('register-form-success');
    var successNote = document.getElementById('reg-success-note');

    var TITLES = ['HE', 'Hon', 'Engr', 'Mrs', 'Ms', 'Mr', 'Dr', 'Professor', 'Dame', 'Sir', 'Other'];

    var state = { code: '', slots: [] };

    function esc(v) {
      return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    }

    function showError(el, msg) {
      el.textContent = msg;
      el.classList.add('is-visible');
    }
    function hideError(el) {
      el.classList.remove('is-visible');
    }

    function setLoading(btn, loading) {
      btn.classList.toggle('is-loading', loading);
      btn.disabled = loading;
    }

    function goToStep(n) {
      Object.keys(stepEls).forEach(function (k) {
        stepEls[k].classList.toggle('is-active', Number(k) === n);
      });
      dotEls.forEach(function (d) {
        var dn = Number(d.getAttribute('data-step-dot'));
        d.classList.toggle('is-active', dn === n);
        d.classList.toggle('is-done', dn < n);
      });
    }

    function titleOptions(selected) {
      return TITLES.map(function (t) {
        return '<option' + (t === selected ? ' selected' : '') + '>' + esc(t) + '</option>';
      }).join('');
    }

    function slotCardHtml(item, index) {
      return (
        '<div class="reg-slot-card blueprint" data-slot-id="' + esc(item.id) + '" data-slot-type="' + esc(item.type) + '">' +
        '<i class="corner tl"></i><i class="corner tr"></i><i class="corner bl"></i><i class="corner br"></i>' +
        '<div class="reg-slot-head"><h4>Pass ' + (index + 1) + '</h4><span class="tag">' + esc(item.type) + '</span></div>' +
        '<div class="form-grid">' +
          '<label class="form-row">Title<select class="rs-title">' + titleOptions(item.title) + '</select></label>' +
          '<label class="form-row">First name<input class="rs-firstname" type="text" required value="' + esc(item.firstname) + '"></label>' +
          '<label class="form-row">Last name<input class="rs-lastname" type="text" required value="' + esc(item.lastname) + '"></label>' +
          '<label class="form-row">Organisation<input class="rs-organisation" type="text" required value="' + esc(item.organisation) + '"></label>' +
          '<label class="form-row">Job title<input class="rs-position" type="text" required value="' + esc(item.position) + '"></label>' +
          '<label class="form-row">Email address<input class="rs-email" type="email" required value="' + esc(item.email) + '"></label>' +
          '<label class="form-row span-2">Contact number<input class="rs-contactnumber" type="tel" required value="' + esc(item.contactnumber) + '"></label>' +
          '<label class="form-row">Twitter handle <span class="opt">optional</span><input class="rs-twitter" type="text" value="' + esc(item.twitter) + '"></label>' +
          '<label class="form-row">LinkedIn handle <span class="opt">optional</span><input class="rs-linkedin" type="text" value="' + esc(item.linkedin) + '"></label>' +
          '<label class="form-row span-2">Facebook handle <span class="opt">optional</span><input class="rs-facebook" type="text" value="' + esc(item.facebook) + '"></label>' +
        '</div>' +
        '</div>'
      );
    }

    function renderSlots(profiles) {
      state.slots = profiles.map(function (p) {
        return {
          id: p.id, type: p.type || '', title: p.title || '', firstname: p.firstname || '',
          lastname: p.lastname || '', organisation: p.organisation || '', position: p.position || '',
          email: p.email || '', contactnumber: p.contactnumber || '', twitter: p.twitter || '',
          linkedin: p.linkedin || '', facebook: p.facebook || ''
        };
      });
      slotsWrap.innerHTML = state.slots.map(slotCardHtml).join('');
    }

    function collectSlotsFromDom() {
      var cards = slotsWrap.querySelectorAll('.reg-slot-card');
      return Array.prototype.map.call(cards, function (card) {
        return {
          id: card.getAttribute('data-slot-id'),
          type: card.getAttribute('data-slot-type'),
          title: card.querySelector('.rs-title').value,
          firstname: card.querySelector('.rs-firstname').value.trim(),
          lastname: card.querySelector('.rs-lastname').value.trim(),
          organisation: card.querySelector('.rs-organisation').value.trim(),
          position: card.querySelector('.rs-position').value.trim(),
          email: card.querySelector('.rs-email').value.trim(),
          contactnumber: card.querySelector('.rs-contactnumber').value.trim(),
          twitter: card.querySelector('.rs-twitter').value.trim(),
          linkedin: card.querySelector('.rs-linkedin').value.trim(),
          facebook: card.querySelector('.rs-facebook').value.trim()
        };
      });
    }

    function renderReview(slots) {
      reviewList.innerHTML = slots.map(function (s) {
        var bits = [s.organisation, s.position].filter(Boolean).join(' — ');
        return (
          '<div class="reg-review-item">' +
            '<div class="rv-type">' + esc(s.type) + '</div>' +
            '<div class="rv-name">' + esc(s.title) + ' ' + esc(s.firstname) + ' ' + esc(s.lastname) + '</div>' +
            '<div class="rv-meta">' + esc(bits) + '</div>' +
            '<div class="rv-meta">' + esc(s.email) + (s.contactnumber ? ' · ' + esc(s.contactnumber) : '') + '</div>' +
          '</div>'
        );
      }).join('');
    }

    function resetFlow() {
      state = { code: '', slots: [] };
      codeForm.reset();
      detailsForm.reset();
      slotsWrap.innerHTML = '';
      reviewList.innerHTML = '';
      hideError(codeError);
      hideError(detailsError);
      hideError(reviewError);
      successPanel.classList.remove('is-visible');
      codeForm.style.display = '';
      detailsForm.parentElement.querySelector('h3').style.display = '';
      goToStep(1);
      if (window.grecaptcha) { try { grecaptcha.reset(); } catch (e) {} }
    }

    // Step 1 -> code check
    codeForm.addEventListener('submit', function (e) {
      e.preventDefault();
      hideError(codeError);
      var code = codeInput.value.trim();
      var captchaResponse = window.grecaptcha ? grecaptcha.getResponse() : '';
      if (!captchaResponse) {
        showError(codeError, 'Please complete the captcha.');
        return;
      }
      var btn = codeForm.querySelector('button[type="submit"]');
      setLoading(btn, true);
      fetch('/api/code_auth', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
        body: new URLSearchParams({ genCode: code, 'g-recaptcha-response': captchaResponse })
      })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
          setLoading(btn, false);
          if (!res.ok || !res.j.status) {
            if (res.j.redirect_url) {
              showError(codeError, res.j.message);
            } else {
              showError(codeError, res.j.message || 'That code could not be validated.');
            }
            if (window.grecaptcha) { try { grecaptcha.reset(); } catch (err) {} }
            return;
          }
          state.code = code;
          codeLabel.textContent = code;
          renderSlots(res.j.data || []);
          goToStep(2);
        })
        .catch(function () {
          setLoading(btn, false);
          showError(codeError, 'Network error — please try again.');
        });
    });

    // Step 2 -> save registrant details
    detailsForm.addEventListener('submit', function (e) {
      e.preventDefault();
      hideError(detailsError);
      var slots = collectSlotsFromDom();
      var params = new URLSearchParams();
      slots.forEach(function (s) {
        params.append('title[]', s.title);
        params.append('firstname[]', s.firstname);
        params.append('lastname[]', s.lastname);
        params.append('organisation[]', s.organisation);
        params.append('position[]', s.position);
        params.append('email[]', s.email);
        params.append('contactnumber[]', s.contactnumber);
        params.append('type[]', s.type);
        params.append('user_id[]', s.id);
        params.append('twitter[]', s.twitter);
        params.append('linkedin[]', s.linkedin);
        params.append('facebook[]', s.facebook);
        params.append('abstractq[]', '');
        params.append('bio[]', '');
      });
      params.append('codegen', state.code);

      var btn = detailsForm.querySelector('button[type="submit"]');
      setLoading(btn, true);
      fetch('/api/code_summary', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
        body: params
      })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
          setLoading(btn, false);
          if (!res.ok || !res.j.status) {
            showError(detailsError, (res.j && res.j.message) || 'Could not save those details — please check the fields and try again.');
            return;
          }
          state.slots = slots;
          renderReview(slots);
          goToStep(3);
        })
        .catch(function () {
          setLoading(btn, false);
          showError(detailsError, 'Network error — please try again.');
        });
    });

    // Step 3 -> finalise
    finalBtn.addEventListener('click', function () {
      hideError(reviewError);
      setLoading(finalBtn, true);
      fetch('/api/final_save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'Accept': 'application/json' },
        body: new URLSearchParams({ codegen: state.code })
      })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
          setLoading(finalBtn, false);
          if (!res.ok || !res.j.status) {
            showError(reviewError, (res.j && res.j.message) || 'Could not complete registration — please try again.');
            return;
          }
          var count = state.slots.length;
          successNote.textContent = 'Registration complete for ' + count + (count === 1 ? ' pass' : ' passes') + ' on code ' + state.code + '. A confirmation with QR code will be emailed to each registrant.';
          modal.querySelectorAll('.reg-step, .reg-steps').forEach(function (el) { el.style.display = 'none'; });
          successPanel.classList.add('is-visible');
        })
        .catch(function () {
          setLoading(finalBtn, false);
          showError(reviewError, 'Network error — please try again.');
        });
    });

    // Back buttons
    modal.querySelectorAll('[data-reg-back]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        goToStep(Number(btn.getAttribute('data-reg-back')));
      });
    });

    // Reset the whole flow once the modal has finished closing
    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        setTimeout(function () {
          modal.querySelectorAll('.reg-step, .reg-steps').forEach(function (el) { el.style.display = ''; });
          resetFlow();
        }, 350);
      });
    });
  })();
})();
