@extends('host.layout', ['active' => 'stands'])

@section('title', 'Stands')

{{-- Stands: the floor plan coloured by status, the selected stand's details and actions (allocate,
     resend or cancel a claim code, release a claimed stand), and the list of allocated stands.
     Host\ExhibitionController; /host/stands#stand-B07 opens a stand. --}}

@section('content')
  <div class="host-head">
    <div>
      <h1>Stands</h1>
      <p>Allocate stands, send claim codes and see which exhibitors have claimed theirs.</p>
    </div>
    <div class="host-actions">
      <a class="button-ghost" href="{{ route('exhibition') }}" target="_blank" rel="noopener">View public page</a>
      <button class="button-ghost" type="button" data-export><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m-5-5 5 5 5-5M5 20h14"/></svg>Export list</button>
    </div>
  </div>

  <div data-stands>
    <div class="st-stats">
      <div class="host-card"><b data-stat="all">44</b><span>stands in all</span></div>
      <div class="host-card is-available"><b data-stat="available"></b><span>available</span></div>
      <div class="host-card is-sent"><b data-stat="sent"></b><span>claim code sent</span></div>
      <div class="host-card is-claimed"><b data-stat="claimed"></b><span>claimed</span></div>
      <a class="host-card is-requests" href="{{ route('host.requests') }}"><b data-stat="requests"></b><span>new requests →</span></a>
    </div>

    <div class="st-grid">
      <section class="host-card st-plan" aria-labelledby="plan-title">
        <div class="host-card-bar">
          <h2 id="plan-title">Floor plan</h2>
          <form class="host-search" style="width: 260px" data-find>
            <label class="visually-hidden" for="find-stand">Find a stand or exhibitor</label>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14zm9 2-4.3-4.3"/></svg>
            <input id="find-stand" type="search" placeholder="Find a stand or exhibitor" list="stand-options" autocomplete="off">
            <datalist id="stand-options" data-options></datalist>
          </form>
        </div>
        <div class="st-stage" data-stage></div>
        <div class="st-legend">
          <span><i class="is-available"></i>Available</span>
          <span><i class="is-sent"></i>Code sent</span>
          <span><i class="is-claimed"></i>Claimed</span>
          <span><i class="is-selected"></i>Selected</span>
          <span class="st-tip">Select a stand to manage it</span>
        </div>
      </section>
      <aside class="host-card st-panel" aria-label="Selected stand" aria-live="polite" data-panel></aside>
    </div>

    <section class="host-card st-table" aria-labelledby="alloc-title">
      <div class="host-card-bar"><h2 id="alloc-title">Allocated stands</h2><span data-alloc-count></span></div>
      <div class="host-table-wrap">
        <table class="host-table">
          <thead><tr><th scope="col">Stand</th><th scope="col">Size</th><th scope="col">Exhibitor</th><th scope="col">Status</th><th scope="col">Date</th></tr></thead>
          <tbody data-alloc></tbody>
        </table>
      </div>
    </section>
  </div>
@endsection

@push('styles')
<style>
  .st-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
  .st-stats > * { padding: 16px 18px; color: var(--ink); text-decoration: none; }
  .st-stats b { display: block; font: 600 1.85rem var(--serif); }
  .st-stats span { display: block; margin-top: 2px; color: var(--muted); font-size: .8rem; font-weight: 700; }
  .st-stats .is-available b { color: #2c6a45; }
  .st-stats .is-sent b { color: #7a5410; }
  .st-stats .is-claimed b { color: var(--green); }
  .st-stats .is-requests { border-color: #ecd9a4; background: #fffaf0; }
  .st-stats .is-requests b, .st-stats .is-requests span { color: #7a5410; }
  .st-stats .is-requests:hover { border-color: #c99a2e; }
  .st-grid { display: grid; grid-template-columns: minmax(0, 1fr) 420px; gap: 20px; align-items: start; }
  .st-plan { overflow: hidden; }
  .st-stage { margin: 14px; aspect-ratio: 742 / 644; }
  .st-stage svg { display: block; width: 100%; height: 100%; }
  .st-stage .stand { cursor: pointer; }
  .st-stage .stand:hover rect { stroke: var(--green-deep); stroke-width: 2; }
  .st-stage .stand:focus { outline: none; }
  .st-stage .stand:focus-visible rect { stroke: var(--gold); stroke-width: 3.4; }
  .st-legend { display: flex; flex-wrap: wrap; gap: 10px 20px; padding: 12px 16px; border-top: 1px solid var(--rule); color: var(--muted); font-size: .78rem; font-weight: 600; }
  .st-legend span { display: inline-flex; align-items: center; gap: 8px; }
  .st-legend i { width: 14px; height: 14px; border: 1px solid; border-radius: 3px; }
  .st-legend .is-available { border-color: #86b195; background: #fff; }
  .st-legend .is-sent { border-color: #c99a2e; background: #f7e4ad; }
  .st-legend .is-claimed { border-color: var(--green); background: var(--green); }
  .st-legend .is-selected { border: 2px solid var(--green-deep); background: var(--gold); }
  .st-legend .st-tip { margin-left: auto; }
  .st-panel { display: flex; flex-direction: column; gap: 16px; padding: 22px; }
  .st-panel .buttons { display: flex; flex-wrap: wrap; gap: 10px; }
  .st-table { margin-top: 20px; overflow: hidden; }
  .st-table .host-link { font-size: .88rem; }
  @media (max-width: 1100px) { .st-grid { grid-template-columns: 1fr; } .st-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
  @media (max-width: 560px) { .st-stats { grid-template-columns: 1fr 1fr; } .st-stage { margin: 8px; } .st-legend .st-tip { margin-left: 0; } }
</style>
@endpush

@push('scripts')
  <script src="{{ asset('assets/js/exhibition-floor-plan.js') }}?v={{ filemtime(public_path('assets/js/exhibition-floor-plan.js')) }}"></script>
  <script>
    window.HOST_DATA = {
      state: @json($state),
      urls: {
        requests: @json(route('host.requests')),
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
