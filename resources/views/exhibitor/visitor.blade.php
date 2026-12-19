@extends('exhibitor.layout', ['active' => 'visitors'])

@php $p = $scan->profile; @endphp

@section('title', $scan->visitor_name)
@section('body_class', 'is-tinted')

@section('content')
  <header class="app-bar">
    <a class="app-back" href="{{ route('exhibitor.app.visitors') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>Visitors</a>
  </header>
  <div class="app-page">
    <div class="app-person">
      <span class="app-avatar is-large" aria-hidden="true">@include('exhibitor.partials.icon', ['name' => 'user'])</span>
      <h1>{{ $scan->visitor_name }}</h1>
      <p>{{ implode(' · ', array_filter([optional($p)->position, optional($p)->organisation])) }}</p>
    </div>

    <div class="app-actions">
      @if (optional($p)->contactnumber)
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $p->contactnumber) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>Call</a>
      @endif
      @if (optional($p)->email)
        <a href="mailto:{{ $p->email }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>Email</a>
      @endif
      <a href="{{ route('exhibitor.app.contact', $scan) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>Save contact</a>
    </div>

    <div class="app-list is-facts">
      @if (optional($p)->email)<div class="app-fact"><strong>{{ $p->email }}</strong><span>Email</span></div>@endif
      @if (optional($p)->contactnumber)<div class="app-fact"><strong>{{ $p->contactnumber }}</strong><span>Phone</span></div>@endif
      <div class="app-fact"><strong>{{ optional($scan->scanned_at)->format('D j F, H:i') }}</strong><span>Scanned at stand {{ $a->stand }}</span></div>
    </div>

    <div class="app-section-head"><h2><label for="note">Note</label></h2><span class="app-saved" data-note-status aria-live="polite"></span></div>
    <textarea class="app-input app-note" id="note" name="note" rows="4" placeholder="e.g. Wants supplier training details" data-note-url="{{ route('exhibitor.app.note', $scan) }}">{{ $scan->note }}</textarea>
    <p class="app-hint">Saved as you type.</p>
  </div>
@endsection
