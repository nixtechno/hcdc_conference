@extends('exhibitor.layout', ['active' => 'home'])

@section('title', 'Home')

@section('content')
  <div class="app-page">
    <div class="app-brandrow">
      <img src="{{ asset('assets/hcdc-2027.svg') }}" alt="HCDC 2027" width="106" height="30">
      <span class="app-sync" data-sync-status><span class="app-sync-dot"></span><span data-sync-text>All scans synced</span></span>
    </div>

    <p class="app-kicker">Stand {{ $a->stand }} · {{ now()->format('l j F') }}</p>
    <h1 class="app-title">{{ $a->company }}</h1>

    {{-- Shown by exhibitor-app.js when the app isn't installed yet and the banner hasn't been dismissed. --}}
    <div class="app-install-card" data-install-card hidden>
      <span class="app-install-icon"><img src="{{ asset('assets/exhibitor-app/exhibitor-app-192.png') }}" alt="" width="40" height="40"></span>
      <span class="app-install-text"><strong>Add to your home screen</strong><span>Opens like an app, even on weak Wi-Fi.</span></span>
      <a class="app-pill" href="{{ route('exhibitor.app.install') }}" data-install-button>Install</a>
      <button class="app-install-close" type="button" aria-label="Hide this" data-install-dismiss><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18 18 6M6 6l12 12"/></svg></button>
    </div>

    <div class="app-stats" data-refresh-on-sync>
      <div><p class="app-stat-num">{{ $total }}</p><p class="app-stat-label">Visitors scanned</p></div>
      <div><p class="app-stat-num is-green">{{ $today }}</p><p class="app-stat-label">Today</p></div>
    </div>

    <div class="app-section-head">
      <h2>Recent visitors</h2>
      @if ($total)<a href="{{ route('exhibitor.app.visitors') }}">See all</a>@endif
    </div>
    @if ($recent->isEmpty())
      <div class="app-empty">
        <p>No visitors yet.</p>
        <a class="app-button" href="{{ route('exhibitor.app.scan') }}">Scan your first badge</a>
      </div>
    @else
      <div class="app-list is-flush">
        @foreach ($recent as $scan)
          @include('exhibitor.partials.visitor-row', ['dayInTime' => true])
        @endforeach
      </div>
    @endif
  </div>
@endsection
