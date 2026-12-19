@extends('host.layout', ['bare' => true])

@section('title', 'Sign in')

{{-- Host admin sign in: staff accounts with invitation or exhibition rights (Host\AuthController).
     reCAPTCHA shows when its keys are set (partials.captcha). --}}

@section('content')
  <div class="host-login">
    <aside class="host-login-art" aria-label="About the host admin">
      <img src="{{ asset('assets/favicon.svg') }}" alt="">
      <p class="kicker">HCDC 2027 · Host admin</p>
      <div>
        <h2>Invitations and the exhibition, in one place.</h2>
        <ul>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v3a2 2 0 0 0 0 4v3H4v-3a2 2 0 0 0 0-4zM14 7v10"/></svg>Create, email and track invitations</li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13h4l2 3h4l2-3h4M4 13l2-8h12l2 8v6H4z"/></svg>Review stand requests from the website</li>
          <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16M5 10l1-5h12l1 5M6 10v9h12v-9M10 19v-5h4v5"/></svg>Allocate stands and send claim codes</li>
        </ul>
      </div>
      <p class="foot">6–8 April 2027 · Abuja Continental Hotel</p>
    </aside>

    <div class="host-login-main" id="sign-in">
      <form class="host-login-form" id="host-login" method="POST" action="{{ route('host.login.submit') }}" novalidate>
        @csrf
        <img src="{{ asset('assets/hcdc-2027.svg') }}" width="160" height="44" alt="HCDC 2027">
        <div>
          <h1>Host admin</h1>
          <p class="lede">Sign in with your organiser account.</p>
        </div>
        @if (session('status'))<p class="form-ok" role="status">{{ session('status') }}</p>@endif
        <p class="form-error" role="alert" data-login-error @unless ($errors->hasAny(['email', 'password'])) hidden @endunless>{{ $errors->first('email') ?: ($errors->first('password') ?: 'Enter your email address and password.') }}</p>
        <div class="field">
          <label for="login-email">Email address</label>
          <input id="login-email" name="email" type="email" autocomplete="username" placeholder="you@example.com" value="{{ old('email') }}" required @error('email') aria-invalid="true" autofocus @enderror>
        </div>
        <div class="field">
          <div class="label-row"><label for="login-password">Password</label><a href="{{ route('password.request') }}">Forgot password?</a></div>
          <input id="login-password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <label class="host-check"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Keep me signed in on this computer</label>
        @include('partials.captcha')
        <button class="button-gold" type="submit" data-loading-text="Signing in…">Sign in <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></button>
        <p class="host-login-note">Exhibitors sign in on the <a href="{{ route('exhibitor.portal') }}">exhibitor portal</a>. Guests register with the code in their invitation.</p>
      </form>
    </div>
  </div>
@endsection
