@extends('exhibitor.layout', ['active' => 'scan', 'bare' => true])

@section('title', 'Scan a badge')

{{--
  Full-screen badge scanner (exhibitor-scan.js). The camera stays on between scans so badges can be
  scanned back to back: each scan shows "Visitor saved" with the name, or "Scan queued" when the
  phone has no signal (exhibitor-app.js posts it later). Notes are added from the visitors list.
--}}
@section('content')
  <div class="scan" data-scanner data-count="{{ $total }}">
    <video class="scan-video" playsinline muted autoplay data-video></video>
    <canvas hidden data-canvas></canvas>

    <div class="scan-top">
      <a class="scan-close" href="{{ route('exhibitor.app.home') }}" aria-label="Back to home"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.75 19.5 8.25 12l7.5-7.5"/></svg></a>
      <h1 class="scan-title">Scan a badge</h1>
      <span class="scan-count" aria-label="{{ $total }} visitors scanned" data-count-text>{{ $total }}</span>
    </div>

    <div class="scan-offline" data-offline-pill hidden>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z"/></svg>
      <span data-offline-text>No signal · scans will sync later</span>
    </div>

    <div class="scan-frame" data-frame aria-hidden="true"><i></i><i></i><i></i><i></i></div>

    <div class="scan-bottom">
      <div class="scan-card" role="status" aria-live="assertive" data-result hidden>
        <span class="scan-card-icon" data-result-icon></span>
        <span class="scan-card-text">
          <small data-result-kicker></small>
          <strong data-result-title></strong>
          <span data-result-sub></span>
        </span>
      </div>
      <p class="scan-hint" data-hint>Point the camera at the QR code on a visitor’s badge.</p>
      <div class="scan-controls">
        <button class="scan-pill" type="button" aria-pressed="false" data-torch hidden>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/></svg>Torch
        </button>
      </div>
    </div>

    {{-- Shown instead of the camera when it can't start. --}}
    <div class="scan-blocked" data-blocked hidden>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M12 18.75H4.5a2.25 2.25 0 0 1-2.25-2.25V9m12.841 9.091L16.5 19.5m-1.409-1.409c.407-.407.659-.97.659-1.591v-9a2.25 2.25 0 0 0-2.25-2.25h-9c-.621 0-1.184.252-1.591.659m12.182 12.182L2.909 5.909M1.5 4.5l1.409 1.409"/></svg>
      <h1>Camera unavailable</h1>
      <p data-blocked-text>Allow camera access for this site in your browser settings, then try again.</p>
      <button class="app-button" type="button" data-retry>Try again</button>
      <a href="{{ route('exhibitor.app.home') }}">Back to home</a>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/exhibitor-scan.js') }}?v={{ \App\Http\Controllers\ExhibitorAppController::assetVersion() }}" data-jsqr="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
@endpush
