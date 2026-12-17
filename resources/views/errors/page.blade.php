{{--
  Shared HCDC 2027 error page. Each errors/{code}.blade.php includes it with its own wording:
    @include('errors.page', ['code' => 404, 'kicker' => '…', 'heading' => '…', 'message' => '…'])
  Self-contained on purpose (no site layout, routes or database), so it still renders when
  something else in the app has failed. Only asset() and url() are used.
--}}
@php
  $code = $code ?? (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500);
  $kicker = $kicker ?? 'Something went wrong';
  $heading = $heading ?? 'This page isn’t available.';
  $message = $message ?? 'Please go back, or return to the homepage.';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $kicker }} · HCDC 2027</title>
  <link rel="icon" href="{{ asset('assets/favicon.svg') }}?v=hcdc" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
  <style>
    body { background: var(--paper); }
    .error-shell { min-height: 100svh; padding: 18px; display: flex; }
    .error-panel {
      position: relative;
      isolation: isolate;
      overflow: hidden;
      flex: 1;
      display: flex;
      flex-direction: column;
      padding: clamp(18px, 2.4vw, 28px) clamp(20px, 4vw, 56px) clamp(24px, 3vw, 36px);
      border-radius: 26px;
      background:
        radial-gradient(90% 80% at 100% 0%, rgba(229,189,85,.18), transparent 55%),
        radial-gradient(70% 60% at 0% 100%, rgba(13,63,51,.9), transparent 70%),
        linear-gradient(160deg, #0d3f33 0%, #061b16 80%);
      color: var(--white);
    }
    /* Ghost of the HCDC mark behind the content. */
    .error-panel::after {
      content: "";
      position: absolute;
      z-index: -1;
      right: -8%;
      bottom: -18%;
      width: clamp(320px, 48vw, 720px);
      aspect-ratio: 1;
      background: url("{{ asset('assets/favicon.svg') }}") center / contain no-repeat;
      opacity: .06;
      pointer-events: none;
    }
    .error-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; width: min(var(--content-width), 100%); margin: 0 auto; }
    .error-brand { display: inline-flex; padding: 9px 16px; border-radius: 999px; background: rgba(255,255,255,.94); }
    .error-brand img { display: block; height: 34px; width: auto; }
    .error-top span { color: rgba(255,255,255,.62); font-size: .76rem; font-weight: 700; }

    .error-body { flex: 1; display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: clamp(24px, 5vw, 80px); width: min(var(--content-width), 100%); margin: 0 auto; padding: clamp(40px, 7vh, 80px) 0; }
    .error-body .section-kicker { color: var(--gold); margin-bottom: 14px; }
    .error-body h1 { max-width: 680px; margin: 0 0 18px; font-size: clamp(2.4rem, 5vw, 4.4rem); line-height: 1; letter-spacing: -.025em; }
    .error-body p { max-width: 540px; margin: 0; color: rgba(255,255,255,.72); font-size: 1rem; line-height: 1.7; }
    .error-code { margin: 0; font-family: var(--serif); font-size: clamp(7rem, 19vw, 16rem); font-weight: 600; line-height: .8; letter-spacing: -.05em; color: transparent; -webkit-text-stroke: 2px var(--gold); background: linear-gradient(180deg, rgba(229,189,85,.22), rgba(229,189,85,0) 75%); -webkit-background-clip: text; background-clip: text; user-select: none; }

    .error-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 34px; }
    .error-actions a, .error-actions button { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 0 26px; border-radius: 999px; font: 800 .86rem var(--sans); text-decoration: none; cursor: pointer; transition: transform .2s ease, background .2s ease, border-color .2s ease; }
    .error-actions svg { width: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .error-home { border: 0; background: var(--gold); color: var(--ink); }
    .error-home:hover, .error-home:focus-visible { background: var(--gold-soft); transform: translateY(-2px); }
    .error-back { border: 1px solid rgba(255,255,255,.3); background: transparent; color: var(--white); }
    .error-back:hover, .error-back:focus-visible { border-color: var(--white); }
    .error-actions :focus-visible { outline: 3px solid var(--gold-soft); outline-offset: 3px; }

    .error-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px; width: min(var(--content-width), 100%); margin: 0 auto; padding-top: 22px; border-top: 1px solid rgba(255,255,255,.14); font-size: .78rem; }
    .error-links nav { display: flex; flex-wrap: wrap; gap: 8px 22px; }
    .error-links a { color: rgba(255,255,255,.82); font-weight: 700; text-decoration: none; }
    .error-links a:hover, .error-links a:focus-visible { color: var(--gold); }
    .error-links small { color: rgba(255,255,255,.45); font-size: .74rem; }

    @media (max-width: 760px) {
      .error-shell { padding: 10px; }
      .error-panel { border-radius: 20px; }
      .error-top span { display: none; }
      .error-brand img { height: 28px; }
      .error-body { grid-template-columns: 1fr; align-content: center; gap: 8px; }
      .error-code { order: -1; font-size: clamp(5.5rem, 30vw, 8rem); -webkit-text-stroke-width: 1.5px; }
      .error-actions > * { flex: 1 1 100%; }
    }
  </style>
</head>
<body>
  <main class="error-shell">
    <div class="error-panel">
      <header class="error-top">
        <a class="error-brand" href="{{ url('/') }}" aria-label="HCDC 2027 home"><img src="{{ asset('assets/hcdc-2027.svg') }}" alt="HCDC 2027 — Host Communities Development Conference"></a>
        <span>6–8 April 2027 · Abuja Continental Hotel</span>
      </header>

      <section class="error-body" aria-labelledby="error-title">
        <div>
          <span class="section-kicker">{{ $code }} · {{ $kicker }}</span>
          <h1 id="error-title">{{ $heading }}</h1>
          <p>{{ $message }}</p>
          <div class="error-actions">
            <a class="error-home" href="{{ url('/') }}">Back to homepage <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
            <button class="error-back" type="button" onclick="history.length > 1 ? history.back() : (location.href = '{{ url('/') }}')">Go back</button>
          </div>
        </div>
        <div class="error-code" aria-hidden="true">{{ $code }}</div>
      </section>

      <footer class="error-links">
        <nav aria-label="Popular pages">
          <a href="{{ url('/') }}#programme">Programme</a>
          <a href="{{ url('/registration') }}">Complete registration</a>
          <a href="{{ url('/speaker-registration') }}">Speak at HCDC</a>
          <a href="{{ url('/') }}#exhibition">Exhibition</a>
        </nav>
        <small>Host Communities Development Conference 2027</small>
      </footer>
    </div>
  </main>
</body>
</html>
