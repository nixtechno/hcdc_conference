{{--
  Layout for the host admin pages (/host/...): invitations and the exhibition, for staff accounts
  with the invite-manage, exhibition-manage or speaker-manage permission. The nav shows only what the user can use.

  Usage:
    @extends('host.layout')
    @section('title', 'Invitations')
    @section('content') … @endsection
    @push('scripts') … @endpush

  Pages set $active ('invites', 'requests', 'stands' or 'speakers') to highlight the nav. The sign-in page
  passes ['bare' => true] to drop the top bar. A session flash 'host_toast' (['html', 'kind'])
  shows as the toast when the page loads; its html must already be escaped.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#061b16">
  <title>@yield('title') · HCDC 2027 host admin</title>
  <link rel="icon" href="{{ asset('assets/favicon.svg') }}?v=hcdc" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
  <link rel="stylesheet" href="{{ asset('assets/css/host.css') }}?v={{ filemtime(public_path('assets/css/host.css')) }}">
  @stack('styles')
</head>
<body class="host-body">
  <a class="skip-link" href="#main">Skip to content</a>

  @unless ($bare ?? false)
    @php
      $user = auth()->user();
      $canExhibition = $user && $user->can('exhibition-manage');
      $navLinks = array_filter([
        $user && $user->can('invite-manage') ? ['Invitations', route('host.invites'), 'invites', 0] : null,
        $canExhibition ? ['Stands', route('host.stands'), 'stands', 0] : null,
        $canExhibition ? ['Stand requests', route('host.requests'), 'requests', \App\Models\StandRequest::where('status', 'new')->count()] : null,
        $user && $user->can('speaker-manage') ? ['Speakers', route('host.speakers'), 'speakers', 0] : null,
      ]);
    @endphp
    <header class="host-top">
     <div class="host-top-inner">
      <div class="host-brand">
        <img src="{{ asset('assets/hcdc-2027.svg') }}" width="132" height="36" alt="HCDC 2027">
        <span>Host admin</span>
      </div>
      <nav class="host-nav" aria-label="Admin">
        @foreach ($navLinks as [$label, $href, $key, $badge])
          <a href="{{ $href }}" @if (($active ?? '') === $key) aria-current="page" @endif>
            {{ $label }}
            @if ($key === 'requests')<span class="host-badge" data-new-badge @if (! $badge) hidden @endif>{{ $badge }}<span class="visually-hidden"> new</span></span>@endif
          </a>
        @endforeach
      </nav>
      <div class="host-user">
        <div><strong>{{ optional($user)->name }}</strong><span>{{ optional($user)->email }}</span></div>
        <form method="POST" action="{{ route('host.logout') }}">@csrf<button type="submit">Sign out</button></form>
      </div>
     </div>
    </header>
  @endunless

  <main id="main" class="host-main">
    @yield('content')
  </main>

  @php $flash = session('host_toast'); @endphp
  <div class="host-toast @if (($flash['kind'] ?? '') === 'error') is-error @endif" role="status" aria-live="polite" data-toast @unless ($flash) hidden @endunless>
    <span class="host-toast-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
    <span data-toast-text>{!! $flash['html'] ?? '' !!}</span>
    <button type="button" data-toast-close aria-label="Dismiss">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
    </button>
  </div>

  <script src="{{ asset('assets/js/site.js') }}?v={{ filemtime(public_path('assets/js/site.js')) }}"></script>
  <script src="{{ asset('assets/js/host.js') }}?v={{ filemtime(public_path('assets/js/host.js')) }}"></script>
  @stack('scripts')
</body>
</html>
