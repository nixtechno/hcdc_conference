@extends('site.layout')

@section('title', 'Complete your registration · HCDC 2027')
@section('description', 'Use the code from your invitation email to confirm your details for the Host Communities Development Conference 2027.')

@php
  // From RegistrationController: $state is enter (type the code), details (confirm the prefilled
  // invitation), done (just registered) or used (this code has already been registered).
  // The passes (how many people, and each one's type) come from the invitation and can't be changed here.
  $notFound = $notFound ?? false;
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
  .reg-code .captcha-field { display: flex; flex-direction: column; margin-top: 18px; }
  .reg-code-submit { margin-top: 18px; }
  #registration-success { padding-top: clamp(24px, 6vw, 72px); }
  #registration-success:focus { outline: none; }
  .field-error { margin: 0; color: #a2401b; font-size: .8rem; }
  .req { color: #c62828; font-weight: 800; }
  .opt { color: var(--muted, #6b746f); font-weight: 500; font-size: .92em; }
  .req-note { margin: 0 0 18px; color: var(--muted, #6b746f); font-size: .8rem; }
  .field [aria-invalid="true"] { border-color: #c4572f; }
  .reg-person + .reg-person { margin-top: 40px; padding-top: 34px; border-top: 1px solid #e2e5df; }
  .reg-person-head { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
  .reg-person-head h2 { margin: 0; font: 600 1.35rem/1.15 var(--serif); }
  .reg-person-head div span { display: block; margin-top: 3px; color: var(--muted, #6b746f); font-size: .82rem; font-weight: 700; }
  .reg-person-num { flex: none; display: grid; place-items: center; width: 38px; height: 38px; border-radius: 50%; background: #e7eee8; color: var(--green); font-weight: 800; }
  .form-fields.cols-4 { grid-template-columns: .7fr 1fr 1fr .8fr; }
  @media (max-width: 760px) { .form-fields.cols-4 { grid-template-columns: 1fr 1fr; } }
  .plain-consents { display: grid; gap: 14px; margin-top: 30px; padding-top: 22px; border-top: 1px solid var(--rule); }
  .plain-consents .plain-consent { margin: 0; padding: 0; border: 0; }
  @media (max-width: 620px) { .plain-page .form-fields.cols-4 { grid-template-columns: 1fr; } }
  .done-people { max-width: 560px; margin: 16px auto 0; padding: 0; list-style: none; text-align: left; }
  .done-people li { padding: 10px 0; border-bottom: 1px solid #e2e5df; font-size: .92rem; }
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

        @php
          $codeError = $errors->first('code') ?: ($notFound ? 'We couldn’t find the code '.$code.'. Check your invitation and try again.' : null);
        @endphp
        <form class="reg-code" action="{{ route('registration.code') }}" method="POST" data-loading>
          @csrf
          <label for="code">Registration code</label>
          <div class="code-row">
            <input id="code" name="code" value="{{ old('code', $code) }}" placeholder="e.g. HCDC-XXXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required @unless ($code) autofocus @endunless @if ($codeError) aria-invalid="true" aria-describedby="code-error" @endif>
          </div>
          @if ($codeError)
            <p class="code-error" id="code-error" role="alert">{{ $codeError }}</p>
          @endif
          @include('partials.captcha')
          <button class="button-gold reg-code-submit" type="submit" data-loading-text="Checking code…">Continue <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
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
          // Everyone on the code, as the host entered them (invitee first); each form starts from that.
          $people = $invite->people;
          $passes = array_column($people, 'type');
          $many = count($passes) > 1;
          $id = fn ($i, $field) => "p{$i}-{$field}";
          $val = fn ($i, $field) => old("people.$i.$field", $i === 0 ? ($invite->{$field} ?? '') : ($people[$i][$field] ?? ''));
          $nameOf = fn ($i) => trim(($people[$i]['firstname'] ?? '').' '.($people[$i]['lastname'] ?? ''));
          $err = fn ($i, $field) => $errors->has("people.$i.$field") ? ' aria-invalid="true" aria-describedby="p'.$i.'-'.$field.'-error"' : '';
          $fieldError = fn ($i, $field) => $errors->first("people.$i.$field");
          $req = '<span class="req" aria-hidden="true">*</span>';
          $opt = '<span class="opt">(optional)</span>';
        @endphp
        <h1>{{ $many ? 'Register your group' : 'Confirm your details' }}</h1>
        <p class="plain-lede">
          Invitation for <b>{{ $invite->full_name }}</b> · code {{ $code }}. <a href="{{ route('registration') }}">Not you?</a>
          @if ($many)<br>This code registers {{ count($passes) }} people ({{ $invite->pass_summary }}). Check each person’s details and fill in what’s missing, then confirm. Everyone gets their own badge QR code by email.@endif
        </p>

        @if ($errors->any())
          <p class="form-alert" role="alert">Please check the highlighted {{ $errors->count() === 1 ? 'field' : 'fields' }} below.</p>
        @endif

        <form class="plain-form" id="registration-form" method="POST" action="{{ route('registration.store') }}" data-loading novalidate>
          @csrf
          <input type="hidden" name="code" value="{{ $code }}">

          <p class="req-note"><span class="req" aria-hidden="true">*</span> Required</p>

          @foreach ($passes as $i => $pass)
            <section class="reg-person" aria-labelledby="p{{ $i }}-heading">
              @if ($many)
                <header class="reg-person-head">
                  <span class="reg-person-num" aria-hidden="true">{{ $i + 1 }}</span>
                  <div>
                    <h2 id="p{{ $i }}-heading">{{ $nameOf($i) ?: 'Person '.($i + 1) }}</h2>
                    <span>{{ $pass }} pass{{ $i === 0 ? ' · invitee' : '' }}</span>
                  </div>
                </header>
              @else
                <h2 class="visually-hidden" id="p{{ $i }}-heading">Your details · {{ $pass }} pass</h2>
              @endif

              <fieldset class="plain-group">
                <legend>Name</legend>
                <div class="form-fields cols-4">
                  <div class="field">
                    <label for="{{ $id($i, 'title') }}">Title {!! $req !!}</label>
                    <select id="{{ $id($i, 'title') }}" name="people[{{ $i }}][title]" required{!! $err($i, 'title') !!}>
                      @include('site.partials.title-options', ['selected' => $val($i, 'title')])
                    </select>
                    @if ($m = $fieldError($i, 'title'))<p class="field-error" id="{{ $id($i, 'title') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field">
                    <label for="{{ $id($i, 'firstname') }}">First name {!! $req !!}</label>
                    <input id="{{ $id($i, 'firstname') }}" name="people[{{ $i }}][firstname]" @if ($i === 0) autocomplete="given-name" @endif value="{{ $val($i, 'firstname') }}" required maxlength="100"{!! $err($i, 'firstname') !!}>
                    @if ($m = $fieldError($i, 'firstname'))<p class="field-error" id="{{ $id($i, 'firstname') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field">
                    <label for="{{ $id($i, 'lastname') }}">Last name {!! $req !!}</label>
                    <input id="{{ $id($i, 'lastname') }}" name="people[{{ $i }}][lastname]" @if ($i === 0) autocomplete="family-name" @endif value="{{ $val($i, 'lastname') }}" required maxlength="100"{!! $err($i, 'lastname') !!}>
                    @if ($m = $fieldError($i, 'lastname'))<p class="field-error" id="{{ $id($i, 'lastname') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field">
                    <label for="{{ $id($i, 'gender') }}">Gender {!! $req !!}</label>
                    <select id="{{ $id($i, 'gender') }}" name="people[{{ $i }}][gender]" required{!! $err($i, 'gender') !!}>
                      <option value="">Select</option>
                      @foreach (\App\Models\Invite::GENDERS as $g)<option {{ $val($i, 'gender') === $g ? 'selected' : '' }}>{{ $g }}</option>@endforeach
                    </select>
                    @if ($m = $fieldError($i, 'gender'))<p class="field-error" id="{{ $id($i, 'gender') }}-error">{{ $m }}</p>@endif
                  </div>
                </div>
              </fieldset>

              <fieldset class="plain-group">
                <legend>Organisation</legend>
                <div class="form-fields">
                  <div class="field">
                    <label for="{{ $id($i, 'position') }}">Designation / position {!! $req !!}</label>
                    <input id="{{ $id($i, 'position') }}" name="people[{{ $i }}][position]" @if ($i === 0) autocomplete="organization-title" @endif value="{{ $val($i, 'position') }}" required maxlength="190"{!! $err($i, 'position') !!}>
                    @if ($m = $fieldError($i, 'position'))<p class="field-error" id="{{ $id($i, 'position') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field">
                    <label for="{{ $id($i, 'organisation') }}">Organisation {!! $req !!}</label>
                    <input id="{{ $id($i, 'organisation') }}" name="people[{{ $i }}][organisation]" autocomplete="organization" value="{{ $val($i, 'organisation') ?: ($i > 0 ? old('people.0.organisation', $invite->organisation) : '') }}" required maxlength="190"{!! $err($i, 'organisation') !!}>
                    @if ($m = $fieldError($i, 'organisation'))<p class="field-error" id="{{ $id($i, 'organisation') }}-error">{{ $m }}</p>@endif
                  </div>
                </div>
              </fieldset>

              <fieldset class="plain-group">
                <legend>Contact</legend>
                <div class="form-fields">
                  <div class="field span-2">
                    <label for="{{ $id($i, 'email') }}">Email address {!! $req !!}</label>
                    <input id="{{ $id($i, 'email') }}" name="people[{{ $i }}][email]" type="email" @if ($i === 0) autocomplete="email" @endif value="{{ $val($i, 'email') }}" required maxlength="190"{!! $err($i, 'email') !!}>
                    @if ($m = $fieldError($i, 'email'))<p class="field-error" id="{{ $id($i, 'email') }}-error">{{ $m }}</p>@endif
                  </div>
                </div>
              </fieldset>

              <fieldset class="plain-group">
                <legend>Address</legend>
                <div class="form-fields">
                  <div class="field">
                    <label for="{{ $id($i, 'location') }}">Country {!! $req !!}</label>
                    <select id="{{ $id($i, 'location') }}" name="people[{{ $i }}][location]" @if ($i === 0) autocomplete="country-name" @endif required{!! $err($i, 'location') !!}>
                      <option value="Nigeria" selected>Nigeria</option>
                    </select>
                    @if ($m = $fieldError($i, 'location'))<p class="field-error" id="{{ $id($i, 'location') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field">
                    <label for="{{ $id($i, 'state') }}">State {!! $req !!}</label>
                    <select id="{{ $id($i, 'state') }}" name="people[{{ $i }}][state]" @if ($i === 0) autocomplete="address-level1" @endif required{!! $err($i, 'state') !!}>
                      <option value="">Select state</option>
                      @foreach (\App\Models\Invite::NIGERIAN_STATES as $st)
                        <option {{ $val($i, 'state') === $st ? 'selected' : '' }}>{{ $st }}</option>
                      @endforeach
                    </select>
                    @if ($m = $fieldError($i, 'state'))<p class="field-error" id="{{ $id($i, 'state') }}-error">{{ $m }}</p>@endif
                  </div>
                  <div class="field span-2">
                    <label for="{{ $id($i, 'address') }}">Street address {!! $opt !!}</label>
                    <input id="{{ $id($i, 'address') }}" name="people[{{ $i }}][address]" @if ($i === 0) autocomplete="street-address" @endif value="{{ $val($i, 'address') }}" maxlength="190"{!! $err($i, 'address') !!}>
                    @if ($m = $fieldError($i, 'address'))<p class="field-error" id="{{ $id($i, 'address') }}-error">{{ $m }}</p>@endif
                  </div>
                </div>
              </fieldset>

              <fieldset class="plain-group">
                <legend>Social media {!! $opt !!}</legend>
                <div class="form-fields cols-socials">
                  @foreach (['twitter' => ['X (Twitter)', '@handle'], 'linkedin' => ['LinkedIn', 'Profile link'], 'facebook' => ['Facebook', 'Profile link']] as $field => [$label, $hint])
                    <div class="field">
                      <label for="{{ $id($i, $field) }}">{{ $label }}</label>
                      <input id="{{ $id($i, $field) }}" name="people[{{ $i }}][{{ $field }}]" value="{{ $val($i, $field) }}" placeholder="{{ $hint }}" maxlength="190" autocapitalize="off" spellcheck="false"{!! $err($i, $field) !!}>
                      @if ($m = $fieldError($i, $field))<p class="field-error" id="{{ $id($i, $field) }}-error">{{ $m }}</p>@endif
                    </div>
                  @endforeach
                </div>
              </fieldset>
            </section>
          @endforeach

          <div class="plain-consents">
            <label class="plain-consent">
              <input type="checkbox" name="consent" value="1" required {{ old('consent') ? 'checked' : '' }}@if ($errors->has('consent')) aria-invalid="true" aria-describedby="consent-error" @endif>
              <span>I confirm {{ $many ? 'these details are' : 'my details are' }} correct.</span>
            </label>
            @error('consent')<p class="field-error" id="consent-error">{{ $message }}</p>@enderror
            @include('site.partials.terms-consent')
          </div>
          @include('partials.captcha')
          <div class="plain-submit">
            <button class="button-gold" type="submit" data-loading-text="Confirming…">{{ $many ? 'Register '.count($passes).' people' : 'Confirm registration' }} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
          </div>
        </form>

      @else
        {{-- Step 3: registered. The confirmation email with the QR code has been sent. --}}
        <section class="done is-done" id="registration-success" aria-labelledby="success-title" tabindex="-1">
          <div class="done-check" aria-hidden="true">
            <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="26"></circle><path d="M15 27.5l7 7 15-16"></path></svg>
          </div>
          @php $people = $invite->profiles()->orderBy('id')->get(); @endphp
          <h1 class="done-rise" id="success-title">You’re all set, {{ $invite->firstname }}</h1>
          @if ($people->count() > 1)
            <p class="plain-lede done-rise" style="--rise:.55s">{{ $people->count() }} places at HCDC 2027 are confirmed. Each person has been emailed their own badge QR code as a PDF:</p>
            <ul class="done-people done-rise" style="--rise:.58s">
              @foreach ($people as $person)<li><b>{{ trim($person->firstname.' '.$person->lastname) }}</b> · {{ ucfirst($person->type) }} · {{ $person->email }}</li>@endforeach
            </ul>
          @else
            <p class="plain-lede done-rise" style="--rise:.55s">Your place at HCDC 2027 is confirmed. We’ve sent a confirmation email to <b>{{ $invite->email }}</b> with your badge QR code attached as a PDF.</p>
          @endif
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
