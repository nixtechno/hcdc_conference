{{-- Shared header for inner pages. The landing page keeps its own header inside the hero. --}}
@php
  $navLinks = [
    ['About', url('/').'#about'],
    ['Programme', url('/').'#programme'],
    ['Speakers', url('/').'#speakers'],
    ['Exhibition', route('exhibition'), 'exhibition'],
    ['Awards', url('/').'#awards'],
    ['Partners', url('/').'#partners'],
  ];
@endphp
<header class="site-header">
  <div class="site-header-inner">
    <a class="site-brand" href="{{ url('/') }}" aria-label="Host Communities Development Conference 2027, home">
      <img src="{{ asset('assets/hcdc-2027.svg') }}" width="1406" height="414" alt="HCDC 2027 — Host Communities Development Conference">
    </a>
    <nav class="site-nav" id="site-nav" aria-label="Primary navigation">
      @foreach ($navLinks as $link)
        <a href="{{ $link[1] }}" @if (isset($link[2]) && request()->routeIs($link[2])) aria-current="page" @endif>{{ $link[0] }}</a>
      @endforeach
      <a href="{{ route('speaker.registration') }}" @if (request()->routeIs('speaker.registration')) aria-current="page" @endif>Speak at HCDC</a>
    </nav>
    <div class="site-header-actions">
      <a class="site-header-cta" href="{{ url('/') }}#registration">Registration</a>
      <button class="site-menu-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </div>
</header>
