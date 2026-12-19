@extends('site.layout')

@section('title', 'Exhibitor portal · HCDC 2027')
@section('body_class', 'is-exhibitor-portal')
@section('description', 'Exhibitors at HCDC 2027: sign in to the exhibitor portal, or claim your stand with the code from the exhibition team.')

{{--
  Exhibitor portal entry (ExhibitorPortalController): two tabs, "Sign in" (email + access code)
  and "Claim your stand" (claim code, then company and contact details). /exhibitor-portal?tab=claim
  opens on the claim tab; the link in the claim-code email adds &code=EXH-… to fill it in.
  Signing in opens the exhibitor app (/exhibitor-portal/home, ExhibitorAppController); a signed-in
  exhibitor who comes back here is sent straight there.
--}}

@php
  $arrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>';
@endphp

@push('styles')
<style>
  /* The page area is at least a screen tall; let the panel fill it so the photo always reaches the footer. */
  .is-exhibitor-portal .page { display: flex; flex-direction: column; }
  .xp { flex: 1 0 auto; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); background: var(--white); }
  .xp [hidden] { display: none !important; }
  .xp-media { position: relative; overflow: hidden; margin: 0; background: var(--green-deep); }
  .xp-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .55; }
  .xp-media figcaption { position: absolute; left: clamp(24px, 4vw, 48px); right: clamp(24px, 4vw, 48px); bottom: clamp(24px, 4vw, 48px); color: var(--white); }
  .xp-media figcaption span { display: block; margin-bottom: 10px; color: var(--gold); font-size: .8rem; font-weight: 800; }
  .xp-media figcaption strong { display: block; font: 600 clamp(1.6rem, 2.6vw, 2.15rem)/1.1 var(--serif); letter-spacing: -.01em; }
  .xp-main { display: flex; align-items: center; justify-content: center; padding: clamp(32px, 5vw, 56px) 24px; }
  .xp-inner { width: min(420px, 100%); }
  .xp .plain-crumbs { margin-bottom: 20px; }
  .xp h1 { margin: 0 0 22px; font-size: clamp(2rem, 3.2vw, 2.4rem); line-height: 1.05; letter-spacing: -.02em; }

  .xp-tabs { display: flex; gap: 4px; padding: 4px; border-radius: 999px; background: var(--paper); }
  .xp-tab { flex: 1; min-height: 44px; padding: 0 12px; border: 0; border-radius: 999px; background: transparent; color: var(--muted); font: 800 .86rem var(--sans); cursor: pointer; }
  .xp-tab[aria-selected="true"] { background: var(--white); color: var(--green); box-shadow: 0 1px 2px rgba(7,19,15,.12); }
  .xp-tab:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
  .xp-panel { padding-top: 22px; }
  .xp-panel:focus { outline: none; }
  .xp-form { display: flex; flex-direction: column; gap: 16px; }
  .xp-lede { margin: 0; color: var(--muted); font-size: .92rem; line-height: 1.6; }
  .xp-form .button-gold { width: 100%; margin-top: 4px; }
  .xp-note { margin: 0; color: var(--muted); font-size: .8rem; line-height: 1.55; }
  .xp-note a, .xp-more a, .xp-linkbtn { color: var(--green); font-weight: 800; text-underline-offset: 3px; }
  .xp-linkbtn { display: inline; min-height: 0; padding: 0; border: 0; background: none; font: inherit; font-weight: 800; text-decoration: underline; cursor: pointer; }
  .xp-more { display: flex; flex-direction: column; gap: 8px; margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--rule); color: var(--muted); font-size: .86rem; }
  .xp-more p { margin: 0; }
  .xp-code { text-transform: uppercase; letter-spacing: .06em; }
  .xp-code::placeholder { text-transform: none; letter-spacing: 0; }
  .xp-error { margin: 0; color: #a2401b; font-size: .8rem; }
  .xp-form .field-error { margin: 6px 0 0; color: #a2401b; font-size: .8rem; }
  .xp-form [aria-invalid="true"] { border-color: #c8643f; }
  .xp-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 24px; }
  .xp-actions form { margin: 0; }
  .xp-hint { margin: 0; color: var(--muted); font-size: .76rem; line-height: 1.5; }
  .xp-terms .plain-consent { padding-top: 0; border-top: 0; font-size: .82rem; }
  .xp-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  .xp .req { color: #c62828; font-weight: 800; }
  .xp .opt { color: var(--muted); font-weight: 500; font-size: .92em; }

  .xp-stand { display: flex; align-items: center; gap: 14px; padding: 14px 16px; border: 1px solid #b9dcc4; border-radius: 14px; background: #eef7f0; }
  .xp-stand > span { flex: none; display: inline-grid; place-items: center; width: 40px; height: 40px; border-radius: 50%; background: var(--green); color: var(--white); }
  .xp-stand > span svg, .xp-done-icon svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }
  .xp-stand div { flex: 1; min-width: 0; }
  .xp-stand strong { display: block; font-size: .95rem; }
  .xp-stand small { display: block; margin-top: 2px; color: var(--muted); font-size: .8rem; }
  .xp-stand .xp-linkbtn { flex: none; min-height: 44px; font-size: .8rem; }

  .xp-done { display: flex; flex-direction: column; gap: 14px; }
  .xp-done-icon { display: inline-grid; place-items: center; width: 56px; height: 56px; border-radius: 50%; background: var(--green); color: var(--gold); }
  .xp-done-icon svg { width: 26px; height: 26px; }
  .xp-done h2 { margin: 4px 0 0; font-size: 1.7rem; line-height: 1.1; letter-spacing: -.01em; }
  .xp-done p { margin: 0; color: var(--muted); font-size: .92rem; line-height: 1.6; }
  .xp-done p b { color: var(--ink); }
  .xp-done .button-gold { align-self: flex-start; }

  @media (max-width: 900px) {
    .xp { grid-template-columns: 1fr; min-height: 0; }
    .xp-media { min-height: 200px; }
    .xp-main { padding: 28px 16px 56px; }
  }
  @media (max-width: 420px) { .xp-two { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
  <section class="xp" aria-labelledby="xp-title">
    <figure class="xp-media">
      <img src="{{ asset('assets/exhibition-booth.webp') }}" width="1672" height="941" alt="">
      <figcaption><span>HCDC 2027 Exhibition</span><strong>6–8 April 2027<br>Abuja Continental Hotel</strong></figcaption>
    </figure>

    <div class="xp-main">
      <div class="xp-inner">
        <ol class="plain-crumbs">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ route('exhibition') }}">Exhibition</a></li>
          <li aria-current="page">Exhibitor portal</li>
        </ol>
        <h1 id="xp-title">Exhibitor portal</h1>

        <div class="xp-tabs" role="tablist" aria-label="Exhibitor access">
          <button class="xp-tab" type="button" role="tab" id="tab-signin" aria-controls="panel-signin" aria-selected="{{ $claimFirst ? 'false' : 'true' }}" tabindex="{{ $claimFirst ? '-1' : '0' }}" data-tab="signin">Sign in</button>
          <button class="xp-tab" type="button" role="tab" id="tab-claim" aria-controls="panel-claim" aria-selected="{{ $claimFirst ? 'true' : 'false' }}" tabindex="{{ $claimFirst ? '0' : '-1' }}" data-tab="claim">Claim your stand</button>
        </div>

        {{-- Sign in --}}
        <div class="xp-panel" id="panel-signin" role="tabpanel" aria-labelledby="tab-signin" tabindex="-1" @if ($claimFirst) hidden @endif>
          <form class="xp-form" id="signin-form" method="POST" action="{{ route('exhibitor.login') }}" novalidate data-step="form" data-next="{{ route('exhibitor.portal') }}">
            @csrf
            <p class="xp-lede">Sign in with your email and the access code from the exhibition team.</p>
            <div class="field">
              <label for="signin-email">Email address</label>
              <input id="signin-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" required>
            </div>
            <div class="field">
              <label for="signin-code">Access code</label>
              <input class="xp-code" id="signin-code" name="access_code" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="e.g. EXH-XXXXXX" required aria-describedby="signin-error">
              <p class="xp-error" id="signin-error" hidden></p>
            </div>
            @include('partials.captcha')
            <button class="button-gold" type="submit" data-loading-text="Signing in…">Sign in {!! $arrow !!}</button>
            <p class="xp-note">Lost your access code? Contact the exhibition team.</p>
          </form>

          <div class="xp-more">
            <p>New exhibitor with a claim code? <button class="xp-linkbtn" type="button" data-go="claim">Claim your stand</button></p>
            <p>No stand yet? <a href="{{ route('exhibition') }}#request">Request one on the exhibition page</a></p>
          </div>
        </div>

        {{-- Claim your stand --}}
        <div class="xp-panel" id="panel-claim" role="tabpanel" aria-labelledby="tab-claim" tabindex="-1" @unless ($claimFirst) hidden @endunless>
          {{-- Step 1: the claim code --}}
          <form class="xp-form" id="claim-code-form" method="POST" action="{{ route('exhibitor.claim.check') }}" novalidate data-step="code">
            @csrf
            <p class="xp-lede">Once the exhibition team confirms your stand, they email you a claim code. Enter it to link the stand to your organisation and set up your portal access.</p>
            <div class="field">
              <label for="claim-code">Claim code</label>
              <input class="xp-code" id="claim-code" name="claim_code" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="e.g. EXH-XXXXXX" value="{{ $claimFirst ? $prefillCode : '' }}" required aria-describedby="claim-code-error">
              <p class="xp-error" id="claim-code-error" hidden></p>
            </div>
            @include('partials.captcha')
            <button class="button-gold" type="submit" data-loading-text="Checking code…">Check code {!! $arrow !!}</button>
            <p class="xp-note">No claim code yet? <a href="{{ route('exhibition') }}#request">Request a stand</a> and the team will send one when it’s confirmed.</p>
          </form>

          {{-- Step 2: company and contact details --}}
          <form class="xp-form" id="claim-details-form" method="POST" action="{{ route('exhibitor.claim') }}" novalidate data-step="details" hidden>
            @csrf
            <div class="xp-stand">
              <span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
              <div><strong data-out="stand"></strong><small>Code <span data-out="code"></span> accepted. Add your details to claim it.</small></div>
              <button class="xp-linkbtn" type="button" data-back>Change</button>
            </div>
            <p class="xp-hint"><span class="req" aria-hidden="true">*</span> Required</p>
            <div class="field">
              <label for="claim-company">Company / organisation <span class="req" aria-hidden="true">*</span></label>
              <input id="claim-company" name="company" autocomplete="organization" required maxlength="190">
            </div>
            <div class="xp-two">
              <div class="field">
                <label for="claim-contact">Contact person <span class="req" aria-hidden="true">*</span></label>
                <input id="claim-contact" name="contact_name" autocomplete="name" required maxlength="190">
              </div>
              <div class="field">
                <label for="claim-phone">Phone <span class="opt">(optional)</span></label>
                <input id="claim-phone" name="phone" type="tel" autocomplete="tel" maxlength="40">
              </div>
            </div>
            <div class="field">
              <label for="claim-email">Email address <span class="req" aria-hidden="true">*</span></label>
              <input id="claim-email" name="email" type="email" autocomplete="email" required maxlength="190" aria-describedby="claim-email-hint">
              <p class="xp-hint" id="claim-email-hint">You’ll sign in with this email. Your claim code becomes your access code.</p>
            </div>
            <div class="field xp-terms">@include('site.partials.terms-consent', ['termsId' => 'claim-terms'])</div>
            <p class="xp-error" role="alert" data-details-error hidden></p>
            <button class="button-gold" type="submit" data-loading-text="Claiming stand…">Claim stand {!! $arrow !!}</button>
          </form>

          {{-- Step 3: claimed --}}
          <div class="xp-done" data-step="claimed" hidden tabindex="-1">
            <span class="xp-done-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
            <h2><span data-out="stand-short"></span> is yours</h2>
            <p>We’ve linked it to <b data-out="company"></b>. From now on, sign in with <b data-out="email"></b> and your claim code, which is now your access code.</p>
            <button class="button-gold" type="button" data-go="signin" data-prefill>Go to sign in {!! $arrow !!}</button>
          </div>

          <div class="xp-more" data-claim-more>
            <p>Already claimed your stand? <button class="xp-linkbtn" type="button" data-go="signin">Sign in</button></p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    const tabs = [...document.querySelectorAll('.xp-tab')];
    const panels = { signin: document.getElementById('panel-signin'), claim: document.getElementById('panel-claim') };

    const show = (name, { focusTab = false } = {}) => {
      tabs.forEach((tab) => {
        const on = tab.dataset.tab === name;
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        if (on && focusTab) tab.focus();
      });
      Object.entries(panels).forEach(([key, panel]) => { panel.hidden = key !== name; });
      const url = new URL(location.href);
      if (name === 'claim') url.searchParams.set('tab', 'claim'); else url.searchParams.delete('tab');
      history.replaceState(null, '', url);
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => show(tab.dataset.tab));
      tab.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        const next = tabs[(i + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
        show(next.dataset.tab, { focusTab: true });
      });
    });
    document.querySelectorAll('[data-go]').forEach((link) => link.addEventListener('click', () => {
      if (link.hasAttribute('data-prefill')) document.getElementById('signin-email').value = document.getElementById('claim-email').value;
      show(link.dataset.go, { focusTab: true });
    }));

    if (!panels.signin) return; // signed in: no forms on the page
    const send = (form, body) => window.HCDC.working(form.querySelector('[type="submit"]'), window.HCDC.send(form.action, { body }));
    const out = (scope, key, value) => scope.querySelectorAll(`[data-out="${key}"]`).forEach((node) => { node.textContent = value; });
    const say = (node, input, message) => {
      node.textContent = message;
      node.hidden = false;
      if (input) { input.setAttribute('aria-invalid', 'true'); input.focus(); }
    };
    const firstError = (result, field) => (result.data.errors && result.data.errors[field] ? result.data.errors[field][0] : result.data.message);
    // A failed robot check shows under the widget; a fresh tick is needed after every attempt.
    const captchaFailed = (form, result) => {
      window.HCDC.captcha.reset(form);
      const errors = result.data.errors || {};
      if (!errors['g-recaptcha-response']) return false;
      window.HCDC.captcha.note(form, errors['g-recaptcha-response'][0]);
      return true;
    };

    // Sign in: email + access code. On success the page reloads signed in.
    const signinForm = document.getElementById('signin-form');
    const signinError = document.getElementById('signin-error');
    signinForm.addEventListener('input', () => { signinError.hidden = true; signinForm.querySelectorAll('[aria-invalid]').forEach((n) => n.removeAttribute('aria-invalid')); });
    signinForm.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!signinForm.checkValidity()) { signinForm.reportValidity(); return; }
      if (!window.HCDC.captcha.ok(signinForm)) return;
      send(signinForm, new FormData(signinForm)).then((result) => {
        if (result.ok) { window.location.assign(signinForm.dataset.next); return; }
        if (captchaFailed(signinForm, result)) return;
        const field = result.data.errors && result.data.errors.email && !result.data.errors.access_code ? 'email' : 'access_code';
        say(signinError, signinForm.elements[field], firstError(result, field));
      });
    });

    // Claim, step 1: check the code.
    const codeForm = document.getElementById('claim-code-form');
    const detailsForm = document.getElementById('claim-details-form');
    const claimed = panels.claim.querySelector('[data-step="claimed"]');
    const codeInput = document.getElementById('claim-code');
    const codeError = document.getElementById('claim-code-error');
    const detailsError = detailsForm.querySelector('[data-details-error]');
    let code = '';

    codeInput.addEventListener('input', () => { codeError.hidden = true; codeInput.removeAttribute('aria-invalid'); });
    codeForm.addEventListener('submit', (event) => {
      event.preventDefault();
      const typed = codeInput.value.trim().toUpperCase();
      if (typed.replace(/[^A-Z0-9]/g, '').length < 6) {
        say(codeError, codeInput, typed ? 'That doesn’t look like a claim code. Check the email from the exhibition team.' : 'Enter the claim code from the exhibition team.');
        return;
      }
      if (!window.HCDC.captcha.ok(codeForm)) return;
      send(codeForm, new FormData(codeForm)).then((result) => {
        window.HCDC.captcha.reset(codeForm);
        if (!result.ok) { if (!captchaFailed(codeForm, result)) say(codeError, codeInput, firstError(result, 'claim_code')); return; }
        const d = result.data;
        code = d.code;
        out(detailsForm, 'stand', d.label);
        out(detailsForm, 'code', d.code);
        ['company', 'contact_name', 'phone', 'email'].forEach((name) => { detailsForm.elements[name].value = d[name] || ''; });
        codeForm.hidden = true;
        detailsForm.hidden = false;
        document.getElementById('claim-company').focus();
      });
    });
    detailsForm.querySelector('[data-back]').addEventListener('click', () => {
      detailsForm.hidden = true;
      codeForm.hidden = false;
      codeInput.focus();
    });

    // Claim, step 2: confirm the details and claim.
    detailsForm.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!detailsForm.checkValidity()) { detailsForm.reportValidity(); return; }
      detailsError.hidden = true;
      detailsForm.querySelectorAll('.field-error').forEach((n) => n.remove());
      const body = new FormData(detailsForm);
      body.set('claim_code', code);
      send(detailsForm, body).then((result) => {
        if (!result.ok) {
          const errors = result.data.errors || {};
          let first = null;
          ['company', 'contact_name', 'phone', 'email', 'terms'].forEach((name) => {
            if (!errors[name]) return;
            const input = detailsForm.elements[name];
            input.setAttribute('aria-invalid', 'true');
            input.closest('.field').append(Object.assign(document.createElement('p'), { className: 'field-error', textContent: errors[name][0] }));
            first = first || input;
          });
          if (first) first.focus();
          else say(detailsError, null, firstError(result, 'claim_code'));
          return;
        }
        out(claimed, 'stand-short', `Stand ${result.data.stand}`);
        out(claimed, 'company', result.data.company);
        out(claimed, 'email', result.data.email);
        document.getElementById('signin-code').value = code;
        detailsForm.hidden = true;
        panels.claim.querySelector('[data-claim-more]').hidden = true;
        claimed.hidden = false;
        claimed.focus();
      });
    });
  })();
</script>
@endpush
