@extends('host.layout', ['active' => 'requests'])

@section('title', 'Stand requests')

{{-- Stand requests from the exhibition page's form: allocate a stand (emails a claim code),
     decline, reopen or undo. Host\ExhibitionController; /host/stand-requests#r12 opens a request. --}}

@section('content')
  <div class="host-head">
    <div>
      <h1>Stand requests</h1>
      <p>Requests sent from the stand request form on the exhibition page.</p>
    </div>
    <div class="host-actions">
      <a class="button-ghost" href="{{ route('exhibition') }}#request" target="_blank" rel="noopener">View the form</a>
    </div>
  </div>

  <div class="rq-grid" data-requests>
    <section class="host-card rq-list" aria-label="Requests">
      <div class="host-seg rq-filter" role="group" aria-label="Filter requests">
        <button type="button" aria-pressed="true" data-filter="new">New <span data-count="new"></span></button>
        <button type="button" aria-pressed="false" data-filter="allocated">Allocated <span data-count="allocated"></span></button>
        <button type="button" aria-pressed="false" data-filter="declined">Declined <span data-count="declined"></span></button>
        <button type="button" aria-pressed="false" data-filter="all">All <span data-count="all"></span></button>
      </div>
      <ul class="rq-items" data-list></ul>
    </section>
    <article class="host-card rq-detail" aria-live="polite" data-detail>
      <noscript><p>This page needs JavaScript.</p></noscript>
    </article>
  </div>
@endsection

@push('styles')
<style>
  .rq-grid { display: grid; grid-template-columns: 400px minmax(0, 1fr); gap: 20px; align-items: start; }
  .rq-filter { margin: 12px; }
  .rq-items { margin: 0; padding: 0; list-style: none; }
  .rq-items li { border-top: 1px solid var(--rule); }
  .rq-items button { display: block; width: 100%; padding: 14px 18px; border: 0; background: transparent; color: var(--ink); text-align: left; cursor: pointer; }
  .rq-items button:hover { background: #fbfcfa; }
  .rq-items button[aria-current="true"] { background: #fffaf0; box-shadow: inset 3px 0 0 var(--gold); }
  .rq-items .top { display: flex; justify-content: space-between; gap: 10px; }
  .rq-items strong { font-size: .92rem; }
  .rq-items .date { color: var(--muted); font-size: .74rem; white-space: nowrap; }
  .rq-items .sub { display: block; margin: 3px 0 8px; color: var(--muted); font-size: .8rem; }
  .rq-items .bottom { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
  .rq-items .wants { color: var(--green); font-size: .78rem; font-weight: 700; }
  .rq-empty { padding: 28px 18px; border-top: 1px solid var(--rule); color: var(--muted); font-size: .86rem; text-align: center; }
  .rq-detail { padding: 28px; }
  .rq-rows { margin-top: 18px; }
  .rq-row { display: grid; grid-template-columns: 160px 1fr; gap: 12px; padding: 12px 0; border-top: 1px solid var(--rule); font-size: .88rem; }
  .rq-row > span { color: var(--muted); }
  .rq-row b { font-weight: 600; }
  .rq-row a { color: var(--green); }
  .rq-req { margin: 6px 0 0; padding: 12px 14px; border-radius: 12px; background: var(--paper-warm); line-height: 1.6; }
  .rq-box { display: flex; flex-direction: column; gap: 14px; margin-top: 8px; padding: 20px; border: 1px solid var(--rule); border-radius: 14px; background: #fbfcfa; }
  .rq-box h3 { font-family: var(--sans); font-size: 1rem; font-weight: 800; }
  .rq-box > p { margin: -8px 0 0; color: var(--muted); font-size: .84rem; }
  .rq-box.is-done { border-color: #b9dcc4; background: #eef7f0; }
  .rq-box .two { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .rq-box .buttons { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
  .rq-box .buttons .push { margin-left: auto; }
  .rq-done-head { display: flex; gap: 12px; align-items: flex-start; }
  .rq-done-head > span { flex: none; display: inline-grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--green); color: var(--gold); }
  .rq-done-head svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
  .rq-done-head p { margin: 4px 0 0; color: #2f4a3c; font-size: .84rem; line-height: 1.6; }
  @media (max-width: 1000px) { .rq-grid { grid-template-columns: 1fr; } }
  @media (max-width: 560px) { .rq-row { grid-template-columns: 1fr; gap: 2px; } .rq-box .two { grid-template-columns: 1fr; } .rq-detail { padding: 20px; } }
</style>
@endpush

@push('scripts')
  <script src="{{ asset('assets/js/exhibition-floor-plan.js') }}?v={{ filemtime(public_path('assets/js/exhibition-floor-plan.js')) }}"></script>
  <script>
    window.HOST_DATA = {
      state: @json($state),
      urls: {
        stands: @json(route('host.stands')),
        allocate: @json(route('host.stands.allocate', '__ID__')),
        resend: @json(route('host.stands.resend', '__ID__')),
        release: @json(route('host.stands.release', '__ID__')),
        decline: @json(route('host.requests.decline', '__ID__')),
        reopen: @json(route('host.requests.reopen', '__ID__')),
      },
    };
  </script>
  <script src="{{ asset('assets/js/host-exhibition.js') }}?v={{ filemtime(public_path('assets/js/host-exhibition.js')) }}"></script>
@endpush
