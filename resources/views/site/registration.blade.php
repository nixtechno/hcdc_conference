@extends('site.layout')

@section('title', 'Complete your registration · HCDC 2027')
@section('description', 'Use the code from your invitation email to confirm your details for the Host Communities Development Conference 2027.')

@php
  // Front-end demo: codes are looked up in config/hcdc_demo.php instead of POST /api/code_auth.
  // Each invitation is for one person; the pass type is set by the backend when the invitation
  // is generated, so it is shown here but can't be changed.
  $code = strtoupper(trim((string) request('code', '')));
  $demo = config('hcdc_demo.invitees', []);
  $invitee = $code !== '' ? ($demo[$code] ?? null) : null;
  $codeNotFound = $code !== '' && ! $invitee;
  $fullName = $invitee ? trim($invitee['title'].' '.$invitee['firstname'].' '.$invitee['lastname']) : '';
@endphp

@push('styles')
<style>
  /* Code entry (layout, form groups and success styles are shared: .plain-* and .done in site.css) */
  .reg-code { margin-top: 32px; }
  .reg-code label { display: block; margin-bottom: 8px; font-size: .78rem; font-weight: 700; }
  .code-row { display: flex; gap: 10px; }
  .code-row input { flex: 1; min-width: 0; min-height: 54px; padding: 0 18px; border: 1px solid #d3d9d2; border-radius: 14px; background: #fbfcfa; color: var(--ink); font: 800 1rem var(--sans); letter-spacing: .12em; text-transform: uppercase; }
  .code-row input::placeholder { color: #9aa39e; font-weight: 600; letter-spacing: .04em; text-transform: none; }
  .code-row input:focus { outline: none; border-color: var(--green); background: var(--white); box-shadow: 0 0 0 4px rgba(229,189,85,.28); }
  .code-row input[aria-invalid="true"] { border-color: #c4572f; }
  .code-error { margin: 10px 0 0; color: #a2401b; font-size: .84rem; }
  .demo-codes { margin: 28px 0 0; color: var(--muted); font-size: .8rem; line-height: 1.8; }
  .demo-codes a { margin-left: 6px; color: var(--green); font-weight: 800; letter-spacing: .04em; text-underline-offset: 4px; }
  #registration-success { display: none; padding-top: clamp(24px, 6vw, 72px); }
  #registration-success.is-done { display: block; }
  #registration-success:focus { outline: none; }
  @media (max-width: 620px) { .code-row { flex-direction: column; } }
</style>
@endpush

@section('content')
  <section class="plain-page" aria-label="Registration">
    <div class="plain-inner">
      <ol class="plain-crumbs">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li aria-current="page">Registration</li>
      </ol>

      @if (! $invitee)
        {{-- Step 1: enter the code from the invitation email. --}}
        <h1>Complete your registration</h1>
        <p class="plain-lede">Enter the registration code from your invitation email.</p>

        <form class="reg-code" action="{{ route('registration') }}" method="GET" data-loading>
          <label for="code">Registration code</label>
          <div class="code-row">
            <input id="code" name="code" value="{{ $codeNotFound ? $code : '' }}" placeholder="e.g. HCDC-XXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required autofocus @if ($codeNotFound) aria-invalid="true" aria-describedby="code-error" @endif>
            <button class="button-gold" type="submit" data-loading-text="Checking code…">Continue <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          </div>
          @if ($codeNotFound)
            <p class="code-error" id="code-error" role="alert">We couldn’t find the code {{ $code }}. Check your invitation email and try again.</p>
          @endif
        </form>

        @if ($demo)
          {{-- Front-end demo only: remove with config/hcdc_demo.php. --}}
          <p class="demo-codes">Demo codes:
            @foreach ($demo as $demoCode => $person)
              <a href="{{ route('registration', ['code' => $demoCode]) }}" title="{{ $person['type'] }} · {{ $person['firstname'] }} {{ $person['lastname'] }}">{{ $demoCode }}</a>
            @endforeach
          </p>
        @endif
      @else
        <div id="registration-step">
          <h1>Confirm your details</h1>
          <p class="plain-lede">Invitation for <b>{{ $fullName }}</b> · code {{ $code }}. <a href="{{ route('registration') }}">Not you?</a></p>

          {{-- Step 2: confirm or edit the details from the invitation. Field names follow the
               backend's code flow (POST /api/code_summary, then /api/final_save). The pass type
               is set by the backend when the invitation is generated. --}}
          <form class="plain-form" id="registration-form" method="POST" action="#" novalidate>
            @csrf
            <input type="hidden" name="codegen" value="{{ $code }}">
            <input type="hidden" name="type" value="{{ strtolower($invitee['type']) }}">

            <fieldset class="plain-group">
              <legend>Name</legend>
              <div class="form-fields cols-3">
                <div class="field">
                  <label for="title">Title</label>
                  <select id="title" name="title" required>
                    @include('site.partials.title-options', ['selected' => $invitee['title']])
                  </select>
                </div>
                <div class="field">
                  <label for="firstname">First name</label>
                  <input id="firstname" name="firstname" value="{{ $invitee['firstname'] }}" autocomplete="given-name" required>
                </div>
                <div class="field">
                  <label for="lastname">Last name</label>
                  <input id="lastname" name="lastname" value="{{ $invitee['lastname'] }}" autocomplete="family-name" required>
                </div>
              </div>
            </fieldset>

            <fieldset class="plain-group">
              <legend>Organisation</legend>
              <div class="form-fields">
                <div class="field">
                  <label for="position">Designation / position</label>
                  <input id="position" name="position" value="{{ $invitee['position'] }}" autocomplete="organization-title" required>
                </div>
                <div class="field">
                  <label for="organisation">Organisation</label>
                  <input id="organisation" name="organisation" value="{{ $invitee['organisation'] }}" autocomplete="organization" required>
                </div>
              </div>
            </fieldset>

            <fieldset class="plain-group">
              <legend>Contact</legend>
              <div class="form-fields">
                <div class="field">
                  <label for="email">Email address</label>
                  <input id="email" name="email" type="email" value="{{ $invitee['email'] }}" autocomplete="email" required>
                </div>
                <div class="field">
                  <label for="contactnumber">Phone number</label>
                  <input id="contactnumber" name="contactnumber" type="tel" value="{{ $invitee['contactnumber'] }}" autocomplete="tel" required>
                </div>
              </div>
            </fieldset>

            <fieldset class="plain-group">
              <legend>Address</legend>
              <div class="form-fields">
                <div class="field span-2">
                  <label for="address">Street address</label>
                  <input id="address" name="address" value="{{ $invitee['address'] }}" autocomplete="street-address" required>
                </div>
                <div class="field">
                  <label for="city">City / town</label>
                  <input id="city" name="city" value="{{ $invitee['city'] }}" autocomplete="address-level2" required>
                </div>
                <div class="field">
                  <label for="state">State / region</label>
                  <input id="state" name="state" value="{{ $invitee['state'] }}" autocomplete="address-level1" required>
                </div>
                <div class="field span-2">
                  <label for="location">Country</label>
                  <select id="location" name="location" autocomplete="country-name" required>
                    @include('site.partials.country-options', ['selected' => $invitee['location']])
                  </select>
                </div>
              </div>
            </fieldset>

            <label class="plain-consent">
              <input type="checkbox" name="consent" value="1" required>
              <span>I confirm these details are correct.</span>
            </label>
            <div class="plain-submit">
              <button class="button-gold" type="submit" data-loading-text="Confirming…">Confirm registration <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
            </div>
          </form>
        </div>

        {{-- Step 3: registered. In the live flow the backend sends the confirmation email. --}}
        <section class="done" id="registration-success" aria-labelledby="success-title" tabindex="-1">
          <div class="done-check" aria-hidden="true">
            <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="26"></circle><path d="M15 27.5l7 7 15-16"></path></svg>
          </div>
          <h1 class="done-rise" id="success-title">You’re all set, <span data-out="firstname">{{ $invitee['firstname'] }}</span></h1>
          <p class="plain-lede done-rise" style="--rise:.55s">Your place at HCDC 2027 is confirmed. We’ve sent a confirmation email to <b data-out="email">{{ $invitee['email'] }}</b> with your QR code and what to do next.</p>
          <p class="done-note done-rise" style="--rise:.6s">Can’t find it? Check your spam or promotions folder.</p>
          <div class="done-actions done-rise" style="--rise:.7s">
            <a class="button-gold" href="{{ url('/') }}#programme">Explore the programme <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
            <a class="button-ghost" href="{{ asset('assets/hcdt-conference-2027.ics') }}" download>Add to calendar</a>
          </div>
        </section>
      @endif
    </div>
  </section>
@endsection

@if ($invitee)
@push('scripts')
<script>
  (function () {
    const form = document.getElementById('registration-form');
    const success = document.getElementById('registration-success');
    const value = (name) => form.elements[name].value.trim();

    // Front-end demo: validate in the browser, then show the confirmation.
    // TODO: post to /api/code_summary and /api/final_save once wired up.
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }
      HCDC.loading(event.submitter || form.querySelector('[type="submit"]')).then(() => {
        document.querySelectorAll('[data-out]').forEach((el) => { el.textContent = value(el.dataset.out); });
        document.getElementById('registration-step').hidden = true;
        document.querySelector('.plain-crumbs').hidden = true;
        success.classList.add('is-done');
        success.focus();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });
  })();
</script>
@endpush
@endif
