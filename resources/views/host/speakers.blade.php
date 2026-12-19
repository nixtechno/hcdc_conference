@extends('host.layout', ['active' => 'speakers'])

@section('title', 'Speakers')

{{-- Speakers: applications from the public speaker form (Host\SpeakerController). Filter by track,
     search, open one for the full abstract and biography, or export them all as CSV. --}}

@php
  $tracks = \App\Support\SpeakerProgramme::TRACKS;
  $icon = fn ($d) => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
  $filtered = $track || $q;
@endphp

@section('content')
  <div class="host-head">
    <div>
      <h1>Speakers</h1>
      <p>Applications to speak, sent from the speaker form on the website.</p>
    </div>
    <div class="host-actions">
      <a class="button-ghost" href="{{ route('speaker.registration') }}" target="_blank" rel="noopener">View the form</a>
      @if ($total)<a class="button-ghost" href="{{ route('host.speakers.export') }}">{!! $icon('M12 4v11m-5-5 5 5 5-5M5 20h14') !!}Export all (.csv)</a>@endif
    </div>
  </div>

  <section class="host-card" aria-label="Speaker applications">
    <div class="host-card-bar">
      <h2 class="sp-count">{{ $total }} {{ \Illuminate\Support\Str::plural('application', $total) }}</h2>
      <form class="host-actions" method="GET" action="{{ route('host.speakers') }}" role="search" data-filters>
        <label class="host-search" style="width: 280px">
          <span class="visually-hidden">Search applications</span>
          {!! $icon('M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14zm9 2-4.3-4.3') !!}
          <input type="search" name="q" value="{{ $q }}" placeholder="Search name, organisation or title">
        </label>
        <label><span class="visually-hidden">Track</span>
          <select class="host-select" name="track" data-autosubmit>
            <option value="">All tracks</option>
            @foreach ($tracks as $value => [$label])
              <option value="{{ $value }}" @if ($track === $value) selected @endif>{{ $label }} ({{ $counts[$value] ?? 0 }})</option>
            @endforeach
          </select>
        </label>
        <noscript><button class="host-small" type="submit">Filter</button></noscript>
      </form>
    </div>

    <div class="host-table-wrap">
      <table class="host-table sp-table">
        <thead>
          <tr><th scope="col">Speaker</th><th scope="col">Proposed title</th><th scope="col">Track</th><th scope="col">Received</th></tr>
        </thead>
        <tbody>
          @forelse ($applications as $application)
            <tr>
              <td class="host-who">
                <strong><a class="sp-link" href="{{ route('host.speakers.show', $application) }}">{{ $application->full_name }}</a></strong>
                <span>{{ $application->position }} · {{ $application->organisation }}</span>
              </td>
              <td class="sp-title" data-label="Proposed title">{{ $application->talk_title }}<span>{{ $application->format }}</span></td>
              <td class="sp-track" data-label="Track"><span class="pill is-type">{{ $application->track_name }}</span></td>
              <td class="host-when" data-label="Received">{{ $application->created_at->format('j M') }}</td>
            </tr>
          @empty
            <tr><td class="host-empty" colspan="4">
              @if ($filtered)
                No applications match that. <a href="{{ route('host.speakers') }}">Show all applications</a>
              @else
                No applications yet. They appear here when someone sends the <a href="{{ route('speaker.registration') }}" target="_blank" rel="noopener">speaker form</a>.
              @endif
            </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="host-card-foot">
      <span>@if ($applications->total()) Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }} of {{ $applications->total() }} @else Showing 0 @endif</span>
      @if ($applications->hasPages())
        <nav class="host-pager" aria-label="Pages">
          @if ($applications->onFirstPage())<span aria-disabled="true">Previous</span>@else<a href="{{ $applications->previousPageUrl() }}" rel="prev">Previous</a>@endif
          <span>Page {{ $applications->currentPage() }} of {{ $applications->lastPage() }}</span>
          @if ($applications->hasMorePages())<a href="{{ $applications->nextPageUrl() }}" rel="next">Next</a>@else<span aria-disabled="true">Next</span>@endif
        </nav>
      @endif
    </div>
  </section>
@endsection

@push('styles')
<style>
  .sp-count { margin: 0; font: 800 .95rem var(--sans); }
  .sp-link { color: var(--ink); text-decoration: none; }
  .sp-link:hover { color: var(--green); text-decoration: underline; text-underline-offset: 3px; }
  .sp-title { min-width: 180px; max-width: 380px; font-weight: 600; }
  .sp-track .pill { white-space: normal; line-height: 1.3; }
  .sp-track { min-width: 130px; max-width: 200px; }
  .host-table.sp-table { min-width: 560px; }
  @media (max-width: 600px) {
    /* Phones: each application becomes a short stacked block instead of a sideways-scrolling row. */
    .host-table.sp-table { min-width: 0; }
    .sp-table thead { display: none; }
    .sp-table tr { display: grid; gap: 8px; padding: 14px 16px; border-top: 1px solid var(--rule); }
    .sp-table td { padding: 0; border: 0; max-width: none; min-width: 0; }
    .sp-table td.host-empty { padding: 8px 0; }
    .sp-table .host-when::before { content: "Received "; color: var(--muted); }
  }
  .sp-title span { display: block; margin-top: 3px; color: var(--muted); font-size: .76rem; font-weight: 500; }
</style>
@endpush
