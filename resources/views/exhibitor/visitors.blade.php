@extends('exhibitor.layout', ['active' => 'visitors'])

@section('title', 'Visitors')
@section('body_class', 'is-tinted')

@section('content')
  <div class="app-page">
    <div class="app-headrow">
      <div>
        <h1 class="app-title is-page">Visitors</h1>
        <p class="app-sub">{{ $total }} scanned · {{ $today }} today</p>
      </div>
      @if ($total)
        <a class="app-round" href="{{ route('exhibitor.app.export') }}" aria-label="Export visitors as CSV" title="Export as CSV"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg></a>
      @endif
    </div>

    <form class="app-search" method="GET" action="{{ route('exhibitor.app.visitors') }}" role="search">
      <label>
        <span class="visually-hidden">Search visitors</span>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Search name or organisation" autocomplete="off">
      </label>
      @if ($day)<input type="hidden" name="day" value="{{ $day }}">@endif
    </form>

    @if ($days->count() > 1)
      <div class="app-chips" role="group" aria-label="Day">
        <a class="app-chip" href="{{ route('exhibitor.app.visitors', array_filter(['q' => $q])) }}" @if ($day === '') aria-current="true" @endif>All days</a>
        @foreach ($days as $d)
          <a class="app-chip" href="{{ route('exhibitor.app.visitors', array_filter(['q' => $q, 'day' => $d])) }}" @if ($day === $d) aria-current="true" @endif>{{ \Illuminate\Support\Carbon::parse($d)->format('D j') }}</a>
        @endforeach
      </div>
    @endif

    {{-- Scans queued on this phone while offline; filled in by exhibitor-app.js. --}}
    <section class="app-pending" data-pending-list data-refresh-on-sync hidden>
      <div class="app-section-head"><h2>Waiting to sync</h2></div>
      <div class="app-list" data-pending-items></div>
    </section>

    @forelse ($groups as $date => $scans)
      <div class="app-section-head"><h2>{{ $date ? \Illuminate\Support\Carbon::parse($date)->format('l j F') : 'Earlier' }}</h2></div>
      <div class="app-list">
        @foreach ($scans as $scan)
          @include('exhibitor.partials.visitor-row')
        @endforeach
      </div>
    @empty
      <div class="app-empty">
        @if ($q !== '' || $day !== '')
          <p>No visitors match that.</p>
          <a href="{{ route('exhibitor.app.visitors') }}">Show all visitors</a>
        @else
          <p>No visitors yet. Scan a badge and they appear here.</p>
          <a class="app-button" href="{{ route('exhibitor.app.scan') }}">Scan a badge</a>
        @endif
      </div>
    @endforelse
  </div>
@endsection
