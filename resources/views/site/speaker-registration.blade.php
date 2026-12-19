@extends('site.layout')

@section('title', 'Speaker registration · HCDC 2027')
@section('description', 'Apply to speak at the Host Communities Development Conference 2027, 6–8 April in Abuja.')

{{-- Speaker application (SpeakerApplicationController): three steps, sent with JavaScript, with
     reCAPTCHA on the last step. $tracks and $formats come from App\Support\SpeakerProgramme. --}}

@push('styles')
<style>
  .sr-form .field-error { margin: 6px 0 0; color: #a2401b; font-size: .8rem; font-weight: 600; }
  .sr-form .form-alert { margin: 18px 0 0; padding: 14px 18px; border-left: 3px solid #c4572f; background: #fbf1ec; color: #7a2f14; font-size: .88rem; line-height: 1.55; }
  .sr-form .captcha-field { margin-top: 18px; }
  /* Track choice: a plain radio list (layout and groups are shared .plain-* styles in site.css). */
  .sr-tracks { display: grid; gap: 2px; margin: 0 0 22px; padding: 0; border: 0; }
  .sr-tracks > legend { margin-bottom: 8px; padding: 0; font-size: .78rem; font-weight: 700; }
  .sr-track { display: flex; gap: 12px; align-items: baseline; padding: 8px 0; font-size: .9rem; cursor: pointer; }
  .sr-track input { flex: none; width: 18px; height: 18px; margin: 0; accent-color: var(--green); transform: translateY(3px); }
  .sr-track small { margin-left: 6px; color: var(--muted); font-size: .78rem; }
  /* Headshot: round preview beside the file name. */
  .sr-upload { display: flex; gap: 16px; align-items: center; cursor: pointer; }
  .sr-upload input { position: absolute; width: 1px; height: 1px; opacity: 0; }
  .sr-upload:focus-within .sr-upload-thumb { box-shadow: 0 0 0 4px rgba(229,189,85,.35); }
  .sr-upload-thumb { display: grid; place-items: center; flex: none; width: 72px; height: 72px; overflow: hidden; border: 1.5px dashed #c5cdc6; border-radius: 50%; background: #fbfcfa; color: var(--green); }
  .sr-upload.is-dragging .sr-upload-thumb, .sr-upload:hover .sr-upload-thumb { border-color: var(--green); }
  .sr-upload-thumb svg { width: 28px; height: 28px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
  .sr-upload-thumb img { width: 100%; height: 100%; object-fit: cover; }
  .sr-upload strong { display: block; font-size: .88rem; }
  .sr-upload strong u { color: var(--green); text-decoration-color: var(--gold); text-decoration-thickness: 2px; text-underline-offset: 4px; }
  .sr-upload small { display: block; margin-top: 4px; color: var(--muted); font-size: .76rem; line-height: 1.5; }
  /* Two columns: intro and step list on the left (sticky), the current step on the right. */
  .plain-inner.is-wide { width: min(1080px, 100%); }
  .sr-layout { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: clamp(40px, 6vw, 88px); align-items: start; }
  .sr-intro { position: sticky; top: 110px; }
  .sr-steps { margin: 32px 0 0; padding: 0; list-style: none; }
  .sr-steps li { position: relative; }
  .sr-steps li:not(:last-child)::before { content: ""; position: absolute; left: 15px; top: 46px; bottom: -6px; width: 1.5px; background: var(--rule); }
  .sr-step { display: flex; gap: 14px; align-items: flex-start; width: 100%; padding: 12px 0; border: 0; background: none; color: var(--muted); font: inherit; text-align: left; cursor: pointer; }
  .sr-step:disabled { cursor: default; }
  .sr-step-num { display: grid; place-items: center; flex: none; width: 32px; height: 32px; border: 1.5px solid #c5cdc6; border-radius: 50%; background: var(--white); font-size: .82rem; font-weight: 800; transition: background .25s ease, border-color .25s ease, color .25s ease; }
  .sr-step-num svg { display: none; width: 16px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
  .sr-step strong { display: block; margin-top: 5px; color: var(--ink); font-size: .9rem; }
  .sr-step small { display: block; margin-top: 2px; font-size: .78rem; }
  .sr-step.is-current .sr-step-num { border-color: var(--green); background: var(--green); color: var(--gold); }
  .sr-step.is-done .sr-step-num { border-color: var(--gold); background: var(--gold); color: var(--ink); }
  .sr-step.is-done .sr-step-num span { display: none; }
  .sr-step.is-done .sr-step-num svg { display: block; }
  .sr-step:disabled strong { color: var(--muted); font-weight: 700; }
  .sr-step:not(:disabled):not(.is-current):hover strong { color: var(--green); }
  .sr-step:focus-visible { outline: 3px solid var(--gold); outline-offset: 4px; border-radius: 8px; }
  .sr-form { margin-top: 0; }
  .sr-form .plain-group { padding-top: 0; border-top: 0; }
  .sr-form .plain-group[hidden] { display: none; }
  .sr-form .plain-group > legend { margin-bottom: 22px; font-family: var(--serif); font-size: clamp(1.5rem, 2.4vw, 1.9rem); font-weight: 600; letter-spacing: -.01em; }
  .sr-count { display: block; margin-bottom: 6px; color: var(--muted); font-size: .78rem; font-weight: 700; }
  .sr-count:focus { outline: none; }
  .sr-form .plain-consent { margin-top: 26px; }
  .sr-form .terms-consent { margin-top: 14px; padding-top: 0; border-top: 0; }
  .sr-nav { display: flex; flex-wrap: wrap; gap: 12px; padding-top: 24px; border-top: 1px solid var(--rule); }
  .sr-nav [hidden] { display: none; }
  .sr-nav .sr-next, .sr-nav [type="submit"] { margin-left: auto; }
  .sr-form .plain-group.is-entering { animation: sr-step-in .35s ease-out both; }
  @keyframes sr-step-in { from { opacity: 0; transform: translateX(14px); } }
  @media (prefers-reduced-motion: reduce) { .sr-form .plain-group.is-entering { animation: none; } }
  @media (max-width: 900px) {
    .sr-layout { grid-template-columns: 1fr; gap: 28px; }
    .sr-intro { position: static; }
    .sr-steps { display: flex; gap: 8px; margin-top: 24px; }
    .sr-steps li { flex: 1; }
    .sr-steps li:not(:last-child)::before { display: none; }
    .sr-step { flex-direction: column; gap: 8px; padding: 0; }
    .sr-step small { display: none; }
    .sr-step strong { margin-top: 0; font-size: .78rem; }
  }
  @media (max-width: 620px) {
    .sr-nav > * { flex: 1; }
    .sr-nav .sr-next, .sr-nav [type="submit"] { margin-left: 0; }
  }
  /* Success modal: the shared animated checkmark. */
  #speaker-success .done-check { width: 88px; height: 88px; margin-bottom: 22px; }
</style>
@endpush

@section('content')
  <section class="plain-page" aria-label="Speaker application">
    <div class="plain-inner is-wide sr-layout">
      <div class="sr-intro">
        <ol class="plain-crumbs">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li aria-current="page">Speaker registration</li>
        </ol>
        <h1>Apply to speak</h1>
        <p class="plain-lede">Share evidence and practical lessons from host community development at HCDC 2027, 6–8 April in Abuja. The programme committee reviews every application.</p>
        <ol class="sr-steps" aria-label="Application steps">
          @foreach ([['About you', 'Name, contact and organisation'], ['Your session', 'Track, format and abstract'], ['Your profile', 'Biography, photo and consent']] as $i => [$stepName, $stepHint])
            <li>
              <button class="sr-step" type="button" data-goto="{{ $i + 1 }}" @if ($i > 0) disabled @endif>
                <span class="sr-step-num"><span>{{ $i + 1 }}</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
                <span><strong>{{ $stepName }}</strong><small>{{ $stepHint }}</small></span>
              </button>
            </li>
          @endforeach
        </ol>
      </div>

      <form class="plain-form sr-form" id="speaker-form" method="POST" action="{{ route('speaker.registration.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <span class="sr-count" id="sr-count" tabindex="-1" aria-live="polite">Step 1 of 3</span>
        <fieldset class="plain-group" data-step="1">
          <legend>About you</legend>
          <div class="form-fields cols-3">
            <div class="field">
              <label for="title">Title</label>
              <select id="title" name="title" required>
                @include('site.partials.title-options')
              </select>
            </div>
            <div class="field">
              <label for="firstname">First name</label>
              <input id="firstname" name="firstname" autocomplete="given-name" required>
            </div>
            <div class="field">
              <label for="lastname">Last name</label>
              <input id="lastname" name="lastname" autocomplete="family-name" required>
            </div>
          </div>
          <div class="form-fields">
            <div class="field">
              <label for="email">Email address</label>
              <input id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="field">
              <label for="contactnumber">Phone number</label>
              <input id="contactnumber" name="contactnumber" type="tel" autocomplete="tel" placeholder="+234" required>
            </div>
            <div class="field">
              <label for="organisation">Organisation</label>
              <input id="organisation" name="organisation" autocomplete="organization" required>
            </div>
            <div class="field">
              <label for="position">Position / role</label>
              <input id="position" name="position" autocomplete="organization-title" required>
            </div>
            <div class="field span-2">
              <label for="location">Country</label>
              <select id="location" name="location" required>
                @include('site.partials.country-options')
              </select>
            </div>
          </div>
        </fieldset>

        <fieldset class="plain-group" data-step="2" hidden>
          <legend>Your session</legend>
          <fieldset class="sr-tracks">
            <legend>Preferred track</legend>
            @foreach ($tracks as $value => [$label, $hall])
              <label class="sr-track" for="track-{{ $value }}">
                <input type="radio" id="track-{{ $value }}" name="track" value="{{ $value }}" required>
                <span><strong>{{ $label }}</strong><small>{{ $hall }}</small></span>
              </label>
            @endforeach
          </fieldset>
          <div class="form-fields">
            <div class="field">
              <label for="format">Session format</label>
              <select id="format" name="format" required>
                <option value="">Select format</option>
                @foreach ($formats as $format)<option>{{ $format }}</option>@endforeach
              </select>
            </div>
            <div class="field">
              <label for="talk_title">Proposed title</label>
              <input id="talk_title" name="talk_title" maxlength="140" required>
            </div>
            <div class="field span-2">
              <label for="abstractq">Abstract</label>
              <textarea id="abstractq" name="abstractq" data-word-limit="300" placeholder="What will you share, and what should delegates take away?" required></textarea>
              <div class="field-meta"><span>Up to 300 words</span><span data-word-count-for="abstractq">0 / 300 words</span></div>
            </div>
          </div>
        </fieldset>

        <fieldset class="plain-group" data-step="3" hidden>
          <legend>Your profile</legend>
          <div class="form-fields">
            <div class="field span-2">
              <label for="bio">Short biography</label>
              <textarea id="bio" name="bio" data-word-limit="150" placeholder="Written in the third person" required></textarea>
              <div class="field-meta"><span>Up to 150 words</span><span data-word-count-for="bio">0 / 150 words</span></div>
            </div>
            <div class="field span-2">
              <span class="field-label">Headshot</span>
              <label class="sr-upload" id="photo-drop">
                <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" required>
                <span class="sr-upload-thumb" id="photo-thumb"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                <span>
                  <strong id="photo-name">Drop a photo here or <u>browse</u></strong>
                  <small>JPG, PNG or WebP, under 5 MB</small>
                </span>
              </label>
            </div>
          </div>
          <div class="form-fields cols-socials">
            <div class="field">
              <label for="linkedin">LinkedIn <span style="color:var(--muted);font-weight:600">(optional)</span></label>
              <input id="linkedin" name="linkedin" type="url" placeholder="https://linkedin.com/in/…">
            </div>
            <div class="field">
              <label for="twitter">X <span style="color:var(--muted);font-weight:600">(optional)</span></label>
              <div class="with-prefix"><span>@</span><input id="twitter" name="twitter" placeholder="handle"></div>
            </div>
            <div class="field">
              <label for="facebook">Facebook <span style="color:var(--muted);font-weight:600">(optional)</span></label>
              <input id="facebook" name="facebook" type="url" placeholder="https://facebook.com/…">
            </div>
          </div>
          <label class="plain-consent">
            <input type="checkbox" name="consent" value="1" required>
            <span>I confirm these details are accurate and agree that, if selected, HCDC 2027 may publish my name, photo, organisation and biography.</span>
          </label>
          @include('site.partials.terms-consent', ['termsId' => 'sr-terms'])
          <p class="form-alert" role="alert" data-form-error hidden></p>
          @include('partials.captcha')
        </fieldset>

        <div class="sr-nav">
          <button class="button-ghost" type="button" data-back hidden>Back</button>
          <button class="button-gold sr-next" type="button" data-next>Continue <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          <button class="button-gold" type="submit" data-loading-text="Submitting…" hidden>Submit application <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
        </div>
      </form>
    </div>

    {{-- Shown once the application is saved. --}}
    <dialog class="site-modal" id="speaker-success" aria-labelledby="speaker-success-title">
      <button class="site-modal-close" type="button" data-close aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      <div class="site-modal-body done">
        <div class="done-check" aria-hidden="true">
          <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="26"></circle><path d="M15 27.5l7 7 15-16"></path></svg>
        </div>
        <h2 class="done-rise" id="speaker-success-title">Your details have been recorded</h2>
        <p class="done-rise" style="--rise:.55s">Thank you, <b data-out="firstname"></b>. The programme committee will review your application and contact you at <b data-out="email"></b> about next steps.</p>
        <div class="site-modal-actions done-rise" style="--rise:.65s">
          <button class="button-ghost" type="button" data-close>Close</button>
          <a class="button-gold" href="{{ url('/') }}">Back to homepage</a>
        </div>
      </div>
    </dialog>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    // Live word counts for fields with data-word-limit.
    document.querySelectorAll('[data-word-limit]').forEach((field) => {
      const limit = Number(field.dataset.wordLimit);
      const counter = document.querySelector(`[data-word-count-for="${field.id}"]`);
      const update = () => {
        const words = field.value.trim() ? field.value.trim().split(/\s+/).length : 0;
        counter.textContent = `${words} / ${limit} words`;
        counter.classList.toggle('is-over', words > limit);
        field.setCustomValidity(words > limit ? `Please keep this to ${limit} words or fewer.` : '');
      };
      field.addEventListener('input', update);
      update();
    });

    // Headshot: show the chosen file's name and a round preview; support drag and drop.
    const photo = document.getElementById('photo');
    const drop = document.getElementById('photo-drop');
    const thumb = document.getElementById('photo-thumb');
    const photoName = document.getElementById('photo-name');
    const showPhoto = () => {
      const file = photo.files[0];
      if (!file) return;
      photoName.textContent = file.name;
      const img = document.createElement('img');
      img.alt = '';
      img.src = URL.createObjectURL(file);
      thumb.replaceChildren(img);
    };
    photo.addEventListener('change', showPhoto);
    ['dragenter', 'dragover'].forEach((type) => drop.addEventListener(type, (event) => { event.preventDefault(); drop.classList.add('is-dragging'); }));
    ['dragleave', 'drop'].forEach((type) => drop.addEventListener(type, () => drop.classList.remove('is-dragging')));
    drop.addEventListener('drop', (event) => {
      event.preventDefault();
      if (event.dataTransfer.files.length) { photo.files = event.dataTransfer.files; showPhoto(); }
    });

    // Validate each step in the browser, send the whole form, then confirm in a modal. Server
    // errors take you back to the step with the first problem. Closing the modal clears the form.
    const form = document.getElementById('speaker-form');
    const modal = document.getElementById('speaker-success');

    // Steps: one fieldset at a time. Continue checks only the current step; finished steps
    // in the left-hand list can be revisited.
    const steps = [...form.querySelectorAll('[data-step]')];
    const stepButtons = [...document.querySelectorAll('.sr-step')];
    const count = document.getElementById('sr-count');
    const backButton = form.querySelector('[data-back]');
    const nextButton = form.querySelector('[data-next]');
    const submitButton = form.querySelector('[type="submit"]');
    let current = 1;
    let reached = 1;
    const showStep = (n, { focus = true } = {}) => {
      current = n;
      reached = Math.max(reached, n);
      steps.forEach((step) => {
        const active = Number(step.dataset.step) === n;
        step.hidden = !active;
        step.classList.toggle('is-entering', active && focus);
      });
      stepButtons.forEach((button, i) => {
        const index = i + 1;
        button.disabled = index > reached;
        button.classList.toggle('is-current', index === n);
        button.classList.toggle('is-done', index < reached && index !== n);
        if (index === n) button.setAttribute('aria-current', 'step'); else button.removeAttribute('aria-current');
      });
      count.textContent = `Step ${n} of ${steps.length}`;
      backButton.hidden = n === 1;
      nextButton.hidden = n === steps.length;
      submitButton.hidden = n !== steps.length;
      if (focus) {
        count.focus({ preventScroll: true });
        if (count.getBoundingClientRect().top < 90) window.scrollTo({ top: count.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
      }
    };
    const stepIsValid = (n) => {
      for (const field of steps[n - 1].querySelectorAll('input, select, textarea')) {
        if (!field.checkValidity()) { field.reportValidity(); return false; }
      }
      return true;
    };
    const goNext = () => { if (stepIsValid(current)) showStep(current + 1); };
    nextButton.addEventListener('click', goNext);
    backButton.addEventListener('click', () => showStep(current - 1));
    stepButtons.forEach((button) => button.addEventListener('click', () => {
      const target = Number(button.dataset.goto);
      if (target === current) return;
      if (target > current && !stepIsValid(current)) return;
      showStep(target);
    }));
    showStep(1, { focus: false });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (current < steps.length) { goNext(); return; } // Enter in an earlier step moves on
      if (!form.checkValidity()) { form.reportValidity(); return; }
      clearErrors();
      if (!HCDC.captcha.ok(form)) return;
      const values = {
        firstname: form.elements.firstname.value.trim(),
        email: form.elements.email.value.trim(),
      };
      HCDC.working(submitButton, HCDC.send(form.action, { body: new FormData(form) })).then((result) => {
        HCDC.captcha.reset(form);
        if (!result.ok) { showErrors(result); return; }
        modal.querySelectorAll('[data-out]').forEach((el) => { el.textContent = values[el.dataset.out]; });
        const body = modal.querySelector('.done');
        body.classList.remove('is-done');
        modal.showModal();
        void body.offsetWidth; // restart the checkmark animation on every open
        body.classList.add('is-done');
      });
    });
    // Server errors: a note under each field; jump to the step holding the first one.
    const formError = form.querySelector('[data-form-error]');
    const clearErrors = () => {
      form.querySelectorAll('.field-error').forEach((n) => n.remove());
      form.querySelectorAll('[aria-invalid]').forEach((n) => n.removeAttribute('aria-invalid'));
      formError.hidden = true;
    };
    const showErrors = (result) => {
      const errors = result.data.errors || {};
      let first = null;
      Object.entries(errors).forEach(([name, messages]) => {
        if (name === 'g-recaptcha-response') { HCDC.captcha.note(form, messages[0]); return; }
        const input = form.elements[name];
        const node = input && (input.length && !input.tagName ? input[0] : input);
        const box = node && (node.closest('.field') || node.closest('.sr-tracks') || node.closest('.plain-consent'));
        if (!box) return;
        node.setAttribute('aria-invalid', 'true');
        box.after(Object.assign(document.createElement('p'), { className: 'field-error', textContent: messages[0] }));
        if (!first) first = node;
      });
      if (first) {
        const step = Number(first.closest('[data-step]').dataset.step);
        if (step !== current) showStep(step);
        first.focus();
      } else if (!errors['g-recaptcha-response']) {
        formError.textContent = result.data.message;
        formError.hidden = false;
      }
    };

    modal.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => modal.close()));
    modal.addEventListener('click', (event) => { if (event.target === modal) modal.close(); });
    modal.addEventListener('close', () => {
      form.reset();
      clearErrors();
      form.querySelectorAll('[data-word-limit]').forEach((field) => field.dispatchEvent(new Event('input')));
      thumb.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>';
      photoName.innerHTML = 'Drop a photo here or <u>browse</u>';
      reached = 1;
      showStep(1, { focus: false });
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  })();
</script>
@endpush
