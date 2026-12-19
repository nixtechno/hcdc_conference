@extends('host.layout', ['active' => 'speakers'])

@section('title', $application->full_name.' · Speakers')

{{-- One speaker application: the session they propose, abstract and biography, headshot and contacts. --}}

@php
  $a = $application;
  $icon = fn ($d) => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
  $twitter = $a->twitter ? 'https://x.com/'.rawurlencode($a->twitter) : null;
@endphp

@section('content')
  <p class="sp-back"><a href="{{ url()->previous() !== url()->current() && \Illuminate\Support\Str::contains(url()->previous(), '/host/speakers') ? url()->previous() : route('host.speakers') }}">← All speakers</a></p>

  <div class="sp-grid">
    <article class="host-card sp-main">
      <p class="detail-kicker">{{ $a->track_name }} · {{ $a->format }}</p>
      <h1>{{ $a->talk_title }}</h1>
      <h2>Abstract</h2>
      <p class="sp-text">{{ $a->abstract }}</p>
      <h2>Biography</h2>
      <p class="sp-text">{{ $a->bio }}</p>
      <p class="sp-received">Received {{ $a->created_at->format('j F Y, H:i') }}</p>
    </article>

    <aside class="host-card sp-side" aria-label="Speaker">
      @if ($a->photo_path)
        <img class="sp-photo" src="{{ route('host.speakers.photo', $a) }}" alt="Headshot of {{ $a->full_name }}" width="160" height="160">
      @endif
      <h2>{{ $a->full_name }}</h2>
      <p class="sp-role">{{ $a->position }}<br>{{ $a->organisation }} · {{ $a->location }}</p>
      <ul class="sp-contact">
        <li>{!! $icon('M4 6h16v12H4zM4 7l8 6 8-6') !!}<a href="mailto:{{ $a->email }}">{{ $a->email }}</a></li>
        <li>{!! $icon('M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2') !!}<a href="tel:{{ $a->contactnumber }}">{{ $a->contactnumber }}</a></li>
        @if ($a->linkedin)<li>{!! $icon('M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1') !!}<a href="{{ $a->linkedin }}" target="_blank" rel="noopener nofollow">LinkedIn</a></li>@endif
        @if ($twitter)<li>{!! $icon('M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1') !!}<a href="{{ $twitter }}" target="_blank" rel="noopener nofollow">X: {{ '@'.$a->twitter }}</a></li>@endif
        @if ($a->facebook)<li>{!! $icon('M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1') !!}<a href="{{ $a->facebook }}" target="_blank" rel="noopener nofollow">Facebook</a></li>@endif
      </ul>
      @if ($a->photo_path)<a class="host-small" href="{{ route('host.speakers.photo', $a) }}" download>{!! $icon('M12 4v11m-5-5 5 5 5-5M5 20h14') !!}Download headshot</a>@endif
    </aside>
  </div>
@endsection

@push('styles')
<style>
  .sp-back { margin: 0 0 18px; font-size: .86rem; font-weight: 700; }
  .sp-back a { color: var(--green); }
  .sp-grid { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 20px; align-items: start; }
  .sp-main { padding: clamp(20px, 3vw, 36px); }
  .sp-main h1 { margin: 8px 0 26px; font-size: clamp(1.6rem, 2.6vw, 2.2rem); line-height: 1.12; }
  .sp-main h2 { margin: 24px 0 8px; font: 800 .82rem var(--sans); }
  .sp-text { margin: 0; max-width: 72ch; font-size: .95rem; line-height: 1.7; white-space: pre-line; }
  .sp-received { margin: 28px 0 0; color: var(--muted); font-size: .8rem; }
  .sp-side { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; padding: 24px; }
  .sp-photo { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; background: var(--paper-warm); }
  .sp-side h2 { margin: 4px 0 0; font-size: 1.3rem; }
  .sp-role { margin: 0; color: var(--muted); font-size: .86rem; line-height: 1.5; }
  .sp-contact { display: grid; gap: 8px; margin: 6px 0 6px; padding: 0; list-style: none; font-size: .86rem; }
  .sp-contact li { display: flex; align-items: center; gap: 8px; min-width: 0; }
  .sp-contact a { color: var(--green); font-weight: 700; overflow-wrap: anywhere; }
  .sp-contact svg, .sp-side .host-small svg { flex: none; width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
  @media (max-width: 900px) { .sp-grid { grid-template-columns: 1fr; } .sp-side { order: -1; } }
</style>
@endpush
