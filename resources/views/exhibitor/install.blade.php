@extends('exhibitor.layout', ['active' => 'account'])

@section('title', 'Install the app')

@section('content')
  <div class="app-page app-install">
    <img class="app-install-mark" src="{{ asset('assets/exhibitor-app/exhibitor-app-192.png') }}" alt="" width="88" height="88">
    <h1 class="app-title">Add HCDC Exhibitor to your home screen</h1>
    <p class="app-sub">It opens full screen like an app, keeps you signed in, and saves scans even when the hall Wi-Fi drops.</p>

    <div data-install-done hidden>
      <p class="app-done"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4.5 12.75 6 6 9-13.5"/></svg>Installed. Open it from your home screen.</p>
    </div>

    {{-- Android / desktop Chrome and Edge: the browser's own install prompt. --}}
    <div data-install-prompt hidden>
      <button class="app-button is-wide" type="button" data-install-button>Install app</button>
    </div>

    {{-- iPhone / iPad Safari: Apple has no install prompt, so show the steps. --}}
    <ol class="app-steps" data-install-ios hidden>
      <li><span class="app-step-num">1</span><span>Tap <strong>Share</strong> <svg class="app-inline-icon" viewBox="0 0 24 24" aria-label="share icon"><path d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3V15"/></svg> in Safari’s toolbar</span></li>
      <li><span class="app-step-num">2</span><span>Scroll down and tap <strong>Add to Home Screen</strong></span></li>
      <li><span class="app-step-num">3</span><span>Tap <strong>Add</strong></span></li>
    </ol>

    {{-- Any other browser. --}}
    <p class="app-hint" data-install-other hidden>Open your browser’s menu and choose <strong>Install app</strong> or <strong>Add to Home screen</strong>. On iPhone, use Safari.</p>

    <a class="app-notnow" href="{{ route('exhibitor.app.home') }}">Not now</a>
  </div>
@endsection
