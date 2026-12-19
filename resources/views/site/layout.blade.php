{{--
  Shared layout for the public HCDC 2027 site.

  Usage in a page:
    @extends('site.layout')
    @section('title', 'Page title · HCDC 2027')
    @section('description', 'One-line summary for search results.')
    @push('styles') <style>…page styles…</style> @endpush
    @section('content') …page sections… @endsection
    @push('scripts') <script>…page script…</script> @endpush

  Inner pages get the shared header automatically. The landing page passes
  ['heroHeader' => true] because its header lives inside the hero.
  Every page gets the shared footer.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('description', 'Host Communities Development Conference 2027 in Abuja — three days of plenaries, technical papers and practical commitments for host community development.')">
  <meta name="theme-color" content="#061b16">
  <title>@yield('title', 'Host Communities Development Conference 2027 · Abuja')</title>
  <link rel="icon" href="{{ asset('assets/favicon.svg') }}?v=hcdc" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>document.documentElement.classList.add('motion-ready');</script>
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
  @stack('styles')
</head>
<body class="@yield('body_class')">
  <a class="skip-link" href="#main">Skip to content</a>

  @unless ($heroHeader ?? false)
    @include('site.partials.header')
  @endunless

  <main class="page" id="main">
    @yield('content')
  </main>

  @include('site.partials.footer')
  @include('site.partials.cookie-banner')

  <script src="{{ asset('assets/js/site.js') }}?v={{ filemtime(public_path('assets/js/site.js')) }}"></script>
  @stack('scripts')
</body>
</html>
