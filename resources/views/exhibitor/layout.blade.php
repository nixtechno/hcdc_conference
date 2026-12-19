{{--
  Exhibitor app layout (ExhibitorAppController): a phone-first installable web app. Pages set
  $active ('home', 'visitors', 'scan', 'booth', 'account') for the tab bar; the scan page passes
  ['bare' => true] for a full-screen camera with no tab bar. On wide screens the tab bar sits at
  the top. exhibitor-app.js queues scans made offline, syncs them, and registers the service
  worker (resources/exhibitor-app/sw.js, served at /exhibitor-portal/sw.js).
--}}
@php
  $v = \App\Http\Controllers\ExhibitorAppController::assetVersion();
  $tabs = [
    ['home', 'Home', route('exhibitor.app.home'), 'm2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
    ['visitors', 'Visitors', route('exhibitor.app.visitors'), 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'],
    ['scan', 'Scan', route('exhibitor.app.scan'), 'M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z'],
    ['booth', 'Booth', route('exhibitor.app.booth'), 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z'],
    ['account', 'Account', route('exhibitor.app.account'), 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'],
  ];
  $active = $active ?? '';
  $bare = $bare ?? false;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="{{ $bare ? '#101a16' : '#ffffff' }}">
  <meta name="robots" content="noindex">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="HCDC Exhibitor">
  <meta name="apple-mobile-web-app-status-bar-style" content="{{ $bare ? 'black-translucent' : 'default' }}">
  <title>@yield('title') · HCDC 2027 Exhibitor</title>
  <link rel="manifest" href="{{ route('exhibitor.app.manifest') }}">
  <link rel="icon" href="{{ asset('assets/favicon.svg') }}?v=hcdc" type="image/svg+xml">
  <link rel="apple-touch-icon" href="{{ asset('assets/exhibitor-app/exhibitor-app-apple-180.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/exhibitor-app.css') }}?v={{ $v }}">
  @stack('styles')
</head>
<body class="app {{ $bare ? 'app-bare' : '' }} @yield('body_class')"
      data-stand-id="{{ $a->id }}"
      data-scan-url="{{ route('exhibitor.app.scans.store') }}"
      data-session-url="{{ route('exhibitor.app.session') }}"
      data-signin-url="{{ route('exhibitor.portal') }}"
      data-sw-url="{{ route('exhibitor.app.worker') }}"
      data-warm="{{ implode(' ', [route('exhibitor.app.home'), route('exhibitor.app.visitors'), route('exhibitor.app.scan'), route('exhibitor.app.booth'), route('exhibitor.app.account'), route('exhibitor.app.install')]) }}">

  @unless ($bare)
    <nav class="app-nav" aria-label="App">
      <a class="app-nav-brand" href="{{ route('exhibitor.app.home') }}"><img src="{{ asset('assets/hcdc-2027.svg') }}" alt="HCDC 2027" width="120" height="34"></a>
      @foreach ($tabs as [$key, $label, $href, $d])
        <a class="app-tab {{ $key === 'scan' ? 'is-scan' : '' }}" href="{{ $href }}" @if ($active === $key) aria-current="page" @endif>
          <span class="app-tab-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $d }}"/></svg></span>{{ $label }}
        </a>
      @endforeach
    </nav>
  @endunless

  <main class="app-main" id="main">
    @yield('content')
  </main>

  <div class="app-toast" role="status" aria-live="polite" data-toast @unless (session('app_toast')) hidden @endunless>{{ session('app_toast') }}</div>

  <script src="{{ asset('assets/js/exhibitor-app.js') }}?v={{ $v }}"></script>
  @stack('scripts')
</body>
</html>
