@extends('exhibitor.layout', ['active' => 'account'])

@section('title', 'Account')
@section('body_class', 'is-tinted')

@section('content')
  <div class="app-page">
    <h1 class="app-title is-page">Account</h1>

    <div class="app-card app-me">
      <span class="booth-logo is-account">
        @if ($a->logo_path)
          <img src="{{ route('exhibitor.app.booth.media', basename($a->logo_path)) }}" alt="{{ $a->company }} logo">
        @else
          <span role="img" aria-label="No logo yet">@include('exhibitor.partials.icon', ['name' => 'booth'])</span>
        @endif
      </span>
      <div>
        <strong>{{ $a->contact_name }}</strong>
        <span>{{ $a->email }}</span>
      </div>
    </div>
    <div class="app-list is-facts">
      <div class="app-fact"><strong>{{ $a->company }}</strong><span>Company</span></div>
      <div class="app-fact"><strong>{{ $a->label }}</strong><span>Your stand</span></div>
    </div>

    <div class="app-section-head"><h2>App</h2></div>
    <div class="app-list">
      <a class="app-row is-link" href="{{ route('exhibitor.app.install') }}" data-installed-hide>
        <span class="app-row-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg></span>
        <span class="app-row-text"><strong>Install on this phone</strong><span>Open it like an app</span></span>
        <svg class="app-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
      </a>
      <div class="app-row">
        <span class="app-row-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z"/></svg></span>
        <span class="app-row-text"><strong>Pending scans</strong><span data-pending-detail>Everything is synced</span></span>
        <span class="app-badge" data-pending-count>0</span>
      </div>
      @if ($help)
        <a class="app-row is-link" href="mailto:{{ $help }}?subject={{ rawurlencode('HCDC 2027 exhibitor help · stand '.$a->stand) }}">
      @else
        <div class="app-row">
      @endif
        <span class="app-row-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z"/></svg></span>
        <span class="app-row-text"><strong>Help</strong><span>{{ $help ? 'Email the exhibition team' : 'Ask at the exhibition desk' }}</span></span>
      @if ($help)
        <svg class="app-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg></a>
      @else
        </div>
      @endif
    </div>

    <form method="POST" action="{{ route('exhibitor.logout') }}" data-signout>
      @csrf
      <button class="app-signout" type="submit">Sign out</button>
    </form>
  </div>
@endsection
