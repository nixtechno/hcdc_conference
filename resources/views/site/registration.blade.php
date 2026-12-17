@extends('site.layout')

@section('title', 'Complete your registration · HCDC 2027')
@section('description', 'Use the code from your invitation email to confirm your details for the Host Communities Development Conference 2027.')

@php
  // From RegistrationController: $state is enter (type the code), details (confirm the prefilled
  // invitation), done (just registered) or used (this code has already been registered).
  // The pass type comes from the invitation and can't be changed here.
  $notFound = $notFound ?? false;
  $val = fn ($field) => old($field, $invite->{$field} ?? '');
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
  #registration-success { padding-top: clamp(24px, 6vw, 72px); }
  #registration-success:focus { outline: none; }
  .field-error { margin: 0; color: #a2401b; font-size: .8rem; }
  .field [aria-invalid="true"] { border-color: #c4572f; }
  .form-alert { margin: 28px 0 0; padding: 14px 18px; border-left: 3px solid #c4572f; background: #fbf1ec; color: #7a2f14; font-size: .88rem; line-height: 1.55; }
  @media (max-width: 620px) { .code-row { flex-direction: column; } }
</style>
@endpush

@section('content')
  <section class="plain-page" aria-label="Registration">
    <div class="plain-inner">
      @if ($state !== 'done')
        <ol class="plain-crumbs">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li aria-current="page">Registration</li>
        </ol>
      @endif

      @if ($state === 'enter')
        {{-- Step 1: enter the code from the invitation. --}}
        <h1>Complete your registration</h1>
        <p class="plain-lede">Enter the registration code from your invitation email or letter.</p>

        @if (session('error'))<p class="form-alert" role="alert">{{ session('error') }}</p>@endif

        <form class="reg-code" action="{{ route('registration') }}" method="GET" data-loading>
          <label for="code">Registration code</label>
          <div class="code-row">
            <input id="code" name="code" value="{{ $notFound ? $code : '' }}" placeholder="e.g. HCDC-XXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required autofocus @if ($notFound) aria-invalid="true" aria-describedby="code-error" @endif>
            <button class="button-gold" type="submit" data-loading-text="Checking code…">Continue <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          </div>
          @if ($notFound)
            <p class="code-error" id="code-error" role="alert">We couldn’t find the code {{ $code }}. Check your invitation and try again.</p>
          @endif
        </form>

      @elseif ($state === 'used')
        <h1>You’ve already registered</h1>
        <p class="plain-lede">The code {{ $code }} has already been used to confirm a registration. Your QR code was sent to the email address you gave; check your spam or promotions folder if you can’t find it.</p>
        <p class="plain-lede">If something is wrong, contact the organisers and quote your code.</p>
        <div class="done-actions" style="justify-content:flex-start;margin-top:28px">
          <a class="button-ghost" href="{{ route('registration') }}">Enter a different code</a>
        </div>

      @elseif ($state === 'details')
        @php
          $err = fn ($field) => $errors->has($field) ? ' aria-invalid="true" aria-describedby="'.$field.'-error"' : '';
        @endphp
        <h1>Confirm your details</h1>
        <p class="plain-lede">Invitation for <b>{{ $invite->full_name }}</b> · code {{ $code }}. <a href="{{ route('registration') }}">Not you?</a></p>

        @if ($errors->any())
          <p class="form-alert" role="alert">Please check the highlighted {{ $errors->count() === 1 ? 'field' : 'fields' }} below.</p>
        @endif

        {{-- Step 2: confirm or correct the details from the invitation. --}}
        <form class="plain-form" id="registration-form" method="POST" action="{{ route('registration.store') }}" data-loading>
          @csrf
          <input type="hidden" name="code" value="{{ $code }}">

          <fieldset class="plain-group">
            <legend>Name</legend>
            <div class="form-fields cols-3">
                <div class="field">
                  <label for="title">Title</label>
                  <select id="title" name="title" {!! $err('title') !!}>
                    @include('site.partials.title-options', ['selected' => $val('title')])
                  </select>
                  @error('title')<p class="field-error" id="title-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="firstname">First name</label>
                  <input id="firstname" name="firstname" value="{{ $val('firstname') }}" autocomplete="given-name" required{!! $err('firstname') !!}>
                  @error('firstname')<p class="field-error" id="firstname-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="lastname">Last name</label>
                  <input id="lastname" name="lastname" value="{{ $val('lastname') }}" autocomplete="family-name" required{!! $err('lastname') !!}>
                  @error('lastname')<p class="field-error" id="lastname-error">{{ $message }}</p>@enderror
                </div>
            </div>
          </fieldset>

          <fieldset class="plain-group">
            <legend>Organisation</legend>
            <div class="form-fields">
                <div class="field">
                  <label for="position">Designation / position</label>
                  <input id="position" name="position" value="{{ $val('position') }}" autocomplete="organization-title" required{!! $err('position') !!}>
                  @error('position')<p class="field-error" id="position-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="organisation">Organisation</label>
                  <input id="organisation" name="organisation" value="{{ $val('organisation') }}" autocomplete="organization" required{!! $err('organisation') !!}>
                  @error('organisation')<p class="field-error" id="organisation-error">{{ $message }}</p>@enderror
                </div>
            </div>
          </fieldset>

          <fieldset class="plain-group">
            <legend>Contact</legend>
            <div class="form-fields">
                <div class="field">
                  <label for="email">Email address</label>
                  <input id="email" name="email" type="email" value="{{ $val('email') }}" autocomplete="email" required{!! $err('email') !!}>
                  @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="contactnumber">Phone number</label>
                  <input id="contactnumber" name="contactnumber" type="tel" value="{{ $val('contactnumber') }}" autocomplete="tel" required{!! $err('contactnumber') !!}>
                  @error('contactnumber')<p class="field-error" id="contactnumber-error">{{ $message }}</p>@enderror
                </div>
            </div>
          </fieldset>

          <fieldset class="plain-group">
            <legend>Address</legend>
            <div class="form-fields">
                <div class="field span-2">
                  <label for="address">Street address</label>
                  <input id="address" name="address" value="{{ $val('address') }}" autocomplete="street-address" required{!! $err('address') !!}>
                  @error('address')<p class="field-error" id="address-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="city">City / town</label>
                  <input id="city" name="city" value="{{ $val('city') }}" autocomplete="address-level2" required{!! $err('city') !!}>
                  @error('city')<p class="field-error" id="city-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                  <label for="state">State / region</label>
                  <input id="state" name="state" value="{{ $val('state') }}" autocomplete="address-level1" required{!! $err('state') !!}>
                  @error('state')<p class="field-error" id="state-error">{{ $message }}</p>@enderror
                </div>
                <div class="field span-2">
                  <label for="location">Country</label>
                  <select id="location" name="location" autocomplete="country-name" required{!! $err('location') !!}>
                    @include('site.partials.country-options', ['selected' => $val('location')])
                  </select>
                  @error('location')<p class="field-error" id="location-error">{{ $message }}</p>@enderror
                </div>
            </div>
          </fieldset>

          <label class="plain-consent">
            <input type="checkbox" name="consent" value="1" required {{ old('consent') ? 'checked' : '' }}{!! $err('consent') !!}>
            <span>I confirm these details are correct.</span>
          </label>
          @error('consent')<p class="field-error" id="consent-error">{{ $message }}</p>@enderror
          <div class="plain-submit">
            <button class="button-gold" type="submit" data-loading-text="Confirming…">Confirm registration <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          </div>
        </form>

      @else
        {{-- Step 3: registered. The confirmation email with the QR code has been sent. --}}
        <section class="done is-done" id="registration-success" aria-labelledby="success-title" tabindex="-1">
          <div class="done-check" aria-hidden="true">
            <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="26"></circle><path d="M15 27.5l7 7 15-16"></path></svg>
          </div>
          <h1 class="done-rise" id="success-title">You’re all set, {{ $invite->firstname }}</h1>
          <p class="plain-lede done-rise" style="--rise:.55s">Your place at HCDC 2027 is confirmed. We’ve sent a confirmation email to <b>{{ $invite->email }}</b> with your QR code and what to do next.</p>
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

@if ($state === 'done')
@push('scripts')
<script>document.getElementById('registration-success').focus({ preventScroll: true });</script>
@endpush
@endif
