@extends('site.layout')

@section('title', 'Exhibition · HCDC 2027')
@section('description', 'Explore the HCDC 2027 exhibition at the Abuja Continental Hotel, 6–8 April 2027: 44 stands around the plenary and breakout halls. Find your way around, or find out how to exhibit.')

{{--
  Exhibition page. Visitors first: explore the exhibition on the floor plan. Then, for exhibitors:
  stand sizes, how it works, the exhibitor portal (sign in / claim a stand, see
  exhibitor-signin.blade.php) and a stand request form. The floor plan is drawn by
  assets/js/exhibition.js from the geometry in assets/js/exhibition-floor-plan.js; $allocated (from
  App\Support\Exhibition::publicAllocations) marks taken stands, with the company once claimed.
  The request form posts to StandRequestController; requests show in the host admin.
--}}

@php
  $arrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>';
  $check = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
  // Only stands nobody has been allocated can be requested.
  $freeStands = collect(\App\Support\Exhibition::freeStandIds())->groupBy(fn ($id) => $id[0]);
@endphp

@push('styles')
<style>
  .ex-hp { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
  .ex-form-error { margin: 0 0 16px; padding: 12px 14px; border-radius: 12px; background: #fbeee8; color: #8f3a1a; font-size: .88rem; }
  .ex-terms { margin-top: 18px; }
  .ex-terms .plain-consent { padding-top: 0; border-top: 0; }
  .ex-form .field-error { margin: 6px 0 0; color: #a2401b; font-size: .82rem; font-weight: 600; }
  .ex-form [aria-invalid="true"] { border-color: #c8643f; }
  .ex-wrap { width: min(var(--content-width), 100%); margin: 0 auto; }
  .ex-kicker { display: inline-flex; align-items: center; gap: 12px; margin: 0; color: #8a6418; font-size: .72rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
  .ex-kicker::before { content: ""; width: 26px; height: 2px; border-radius: 99px; background: var(--gold); }
  .ex-h2 { margin: 14px 0 0; font-size: clamp(2.1rem, 3.6vw, 2.9rem); line-height: 1.05; letter-spacing: -.02em; }
  .ex-lede { margin: 12px 0 0; max-width: 600px; color: var(--muted); font-size: .95rem; line-height: 1.65; }
  .ex-section { padding: clamp(56px, 7vw, 88px) 24px; }
  .ex-svg-icon { width: 18px; height: 18px; flex: none; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

  /* Hero */
  .ex-hero { padding: 28px 24px clamp(56px, 7vw, 76px); background: var(--paper-warm); }
  .ex-hero .plain-crumbs { margin-bottom: clamp(22px, 3vw, 34px); }
  .ex-hero-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr); gap: clamp(32px, 5vw, 56px); align-items: center; }
  .ex-hero h1 { margin: 18px 0 20px; font-size: clamp(2.75rem, 5.2vw, 4rem); line-height: 1; letter-spacing: -.025em; }
  .ex-hero-lede { max-width: 520px; margin: 0; color: var(--muted); font-size: clamp(.95rem, 1.3vw, 1.06rem); line-height: 1.7; }
  .ex-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
  .ex-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin: 36px 0 0; padding: 0; list-style: none; }
  .ex-stats li { padding-top: 14px; border-top: 1px solid var(--rule); }
  .ex-stats b { display: block; color: var(--green); font: 600 2.1rem/1 var(--serif); }
  .ex-stats span { display: block; margin-top: 8px; color: var(--muted); font-size: .8rem; font-weight: 600; }
  .ex-exhibitor-line { margin: 22px 0 0; color: var(--muted); font-size: .84rem; }
  .ex-exhibitor-line a { color: var(--green); font-weight: 800; text-underline-offset: 3px; }
  .ex-hero-media { position: relative; margin: 0; }
  .ex-hero-media img { display: block; width: 100%; height: auto; aspect-ratio: 5 / 4; object-fit: cover; border-radius: 26px; }
  .ex-hero-tags { position: absolute; left: 16px; right: 16px; bottom: 16px; display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }
  .ex-hero-tags li { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border-radius: 999px; background: rgba(255,255,255,.94); font-size: .74rem; font-weight: 700; }
  .ex-hero-tags svg { width: 15px; height: 15px; }

  /* Floor plan */
  .ex-plan-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px 40px; margin-bottom: 30px; }
  .ex-plan-head .ex-lede { max-width: 430px; margin: 0; font-size: .9rem; }
  .ex-plan-wrap { width: min(1320px, 100%); margin: 0 auto; }
  .ex-workspace { display: grid; grid-template-columns: 270px minmax(0, 1fr) 310px; grid-template-areas: "list plan detail"; gap: 16px; align-items: start; }
  .ex-panel { border: 1px solid var(--rule); border-radius: 18px; background: var(--white); }
  .ex-directory { grid-area: list; display: flex; flex-direction: column; gap: 12px; padding: 16px; }
  .ex-directory h3, .ex-detail h3 { margin: 0; font-size: .95rem; font-weight: 800; }
  .ex-search { position: relative; }
  .ex-search svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); }
  .ex-search input { width: 100%; min-height: 46px; padding: 0 14px 0 40px; border: 1px solid #d3d9d2; border-radius: 12px; background: #fbfcfa; color: var(--ink); font: 500 .88rem var(--sans); }
  .ex-search input:focus { outline: none; border-color: var(--green); background: var(--white); box-shadow: 0 0 0 4px rgba(229,189,85,.28); }
  .ex-chips { display: flex; flex-wrap: wrap; gap: 6px; }
  .ex-chip { min-height: 36px; padding: 0 12px; border: 1px solid #d5ddd6; border-radius: 999px; background: var(--white); color: var(--ink); font: 700 .74rem var(--sans); cursor: pointer; }
  .ex-chip:hover { border-color: var(--green); }
  .ex-chip[aria-pressed="true"] { border-color: var(--green); background: var(--green); color: var(--white); }
  .ex-count { margin: 2px 0 0; color: var(--muted); font-size: .76rem; font-weight: 700; }
  .ex-list { display: flex; flex-direction: column; gap: 2px; max-height: 520px; margin: 0; padding: 0 2px 0 0; overflow: auto; list-style: none; }
  .ex-row { display: flex; align-items: center; gap: 12px; width: 100%; min-height: 54px; padding: 8px 10px; border: 1px solid transparent; border-radius: 10px; background: none; color: var(--ink); font-family: var(--sans); text-align: left; cursor: pointer; }
  .ex-row:hover { background: var(--paper-warm); }
  .ex-row[aria-current="true"] { border-color: #a9cdb3; background: #e8f4e9; }
  .ex-row-tag { flex: none; display: inline-grid; place-items: center; width: 44px; height: 34px; border-radius: 8px; background: #e2f0e5; color: #1f5a3b; font-size: .74rem; font-weight: 800; }
  .ex-row.is-allocated .ex-row-tag { background: #eceeeb; color: #5d6862; }
  .ex-row.is-facility .ex-row-tag { background: #f3efdf; color: #6a5a1f; }
  .ex-row[aria-current="true"] .ex-row-tag { background: var(--green); color: var(--white); }
  .ex-row strong { display: block; font-size: .8rem; }
  .ex-row small { display: flex; align-items: center; gap: 6px; margin-top: 2px; color: var(--muted); font-size: .74rem; }
  .ex-dot { width: 7px; height: 7px; border-radius: 50%; background: #2f9e6b; }
  .is-allocated .ex-dot { background: #9aa39d; }
  .ex-empty { margin: 8px 4px; color: var(--muted); font-size: .84rem; }

  .ex-plan { grid-area: plan; display: flex; flex-direction: column; overflow: hidden; }
  .ex-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px 10px 16px; border-bottom: 1px solid var(--rule); }
  .ex-toolbar h3 { display: flex; align-items: center; gap: 8px; margin: 0; font-size: .9rem; font-weight: 800; }
  .ex-tools { display: flex; gap: 6px; }
  .ex-tool { display: inline-grid; place-items: center; min-width: 40px; height: 40px; padding: 0 10px; border: 1px solid var(--rule); border-radius: 10px; background: var(--white); color: var(--ink); font: 700 .78rem var(--sans); cursor: pointer; }
  .ex-tool:hover { border-color: var(--green); }
  .ex-stage { position: relative; height: clamp(380px, 46vw, 580px); background: radial-gradient(ellipse at center, #fbfbf7, #e9efe9); cursor: grab; touch-action: none; user-select: none; }
  .ex-stage.is-dragging { cursor: grabbing; }
  .ex-stage svg { display: block; width: 100%; height: 100%; }
  .ex-hint { position: absolute; left: 12px; top: 12px; margin: 0; padding: 6px 10px; border-radius: 8px; background: rgba(255,255,255,.94); color: #445e4c; font-size: .74rem; font-weight: 600; pointer-events: none; }
  .ex-stand { cursor: pointer; }
  .ex-stand rect { transition: fill .15s ease; }
  .ex-stand:hover rect { stroke: var(--green); stroke-width: 1.6; }
  .ex-legend { display: flex; flex-wrap: wrap; gap: 10px 18px; margin: 0; padding: 12px 16px; border-top: 1px solid var(--rule); color: var(--muted); font-size: .74rem; font-weight: 600; list-style: none; }
  .ex-legend li { display: inline-flex; align-items: center; gap: 7px; }
  .ex-legend i { width: 14px; height: 14px; border-radius: 4px; }

  .ex-detail { grid-area: detail; display: flex; flex-direction: column; gap: 14px; padding: 16px; }
  .ex-detail-img { display: block; width: 100%; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 13px; }
  .ex-booth-media { position: relative; margin-bottom: 22px; }
  .ex-booth-logo { position: absolute; left: 14px; bottom: -22px; display: grid; place-items: center; width: 64px; height: 64px; overflow: hidden; border: 3px solid #fff; border-radius: 16px; background: #fff; color: var(--green); box-shadow: 0 6px 18px rgba(6,27,22,.14); }
  .ex-booth-logo img { width: 100%; height: 100%; object-fit: contain; }
  .ex-booth-logo .ex-svg-icon { width: 30px; height: 30px; }
  .ex-gallery { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 6px; }
  .ex-thumb { padding: 0; aspect-ratio: 1; overflow: hidden; border: 2px solid transparent; border-radius: 9px; background: #e4e9e3; cursor: pointer; }
  .ex-thumb[aria-pressed="true"] { border-color: var(--gold, #e5bd55); }
  .ex-thumb img { display: block; width: 100%; height: 100%; object-fit: cover; }
  .ex-booth-site { display: inline-flex; align-items: center; gap: 6px; font-size: .86rem; font-weight: 700; overflow-wrap: anywhere; }
  .ex-booth-site .ex-svg-icon { width: 16px; height: 16px; }
  .ex-booth-about { color: #34423c; white-space: pre-line; }
  .ex-booth-contact ul { margin: 8px 0 0; padding: 0; list-style: none; border-top: 1px solid var(--rule); }
  .ex-booth-contact li { display: flex; align-items: center; gap: 10px; padding: 9px 0; border-bottom: 1px solid var(--rule); font-size: .86rem; }
  .ex-booth-contact li .ex-svg-icon { flex: none; width: 18px; height: 18px; color: var(--green); }
  .ex-booth-contact li span { display: flex; flex-direction: column; }
  .ex-booth-contact small { color: var(--muted); font-size: .78rem; }
  .ex-booth-contact a { overflow-wrap: anywhere; }
  .ex-detail-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
  .ex-detail-code { margin: 0; color: var(--muted); font-size: .7rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
  .ex-pill { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: #dcefe4; color: #17603f; font-size: .74rem; font-weight: 800; white-space: nowrap; }
  .ex-pill.is-allocated { background: #eceeeb; color: #4b5650; }
  .ex-pill.is-facility { background: #f3efdf; color: #5e4f19; }
  .ex-pill .ex-dot { background: currentColor; }
  .ex-detail h4 { margin: 0; font: 600 1.45rem/1.15 var(--serif); }
  .ex-facts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 0; }
  .ex-facts div { padding: 12px 14px; border-radius: 12px; background: var(--paper-warm); }
  .ex-facts dt { color: var(--muted); font-size: .72rem; }
  .ex-facts dd { margin: 4px 0 0; font-size: .98rem; font-weight: 800; }
  .ex-detail-text { margin: 0; color: var(--muted); font-size: .84rem; line-height: 1.6; }
  .ex-cta { display: flex; flex-direction: column; gap: 10px; padding: 16px; border-radius: 14px; background: var(--paper); }
  .ex-cta p { margin: 0; color: var(--muted); font-size: .8rem; line-height: 1.55; }
  .ex-cta p b { display: block; margin-bottom: 4px; color: var(--ink); font-size: .86rem; }
  .ex-cta .button-gold { width: 100%; min-height: 48px; }
  .ex-cta .button-gold { background: var(--green); color: var(--white); }
  .ex-cta .button-gold:hover, .ex-cta .button-gold:focus-visible { background: var(--green-deep); }

  /* Stand sizes */
  .ex-types { background: var(--paper-warm); }
  .ex-type-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin-top: 36px; }
  .ex-type { display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--rule); border-radius: 22px; background: var(--white); }
  .ex-type img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; }
  .ex-type-body { display: flex; flex-direction: column; gap: 14px; padding: clamp(20px, 2.4vw, 26px); }
  .ex-type-title { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 6px 16px; }
  .ex-type h3 { margin: 0; font: 600 1.85rem/1.1 var(--serif); }
  .ex-type-title p { margin: 0; color: var(--muted); font-size: .8rem; font-weight: 800; }
  .ex-type .ex-facts { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .ex-ticks { margin: 0; padding: 0; list-style: none; }
  .ex-ticks li { display: flex; gap: 10px; align-items: flex-start; padding: 9px 0; border-top: 1px solid var(--rule); font-size: .86rem; line-height: 1.5; }
  .ex-ticks svg { width: 18px; height: 18px; flex: none; margin-top: 1px; fill: none; stroke: #2f7d58; stroke-width: 2.4; stroke-linecap: round; stroke-linejoin: round; }

  /* Steps */
  .ex-steps { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin: 36px 0 0; padding: 0; list-style: none; counter-reset: ex-step; }
  .ex-steps li { display: flex; flex-direction: column; gap: 12px; padding: 22px; border: 1px solid var(--rule); border-radius: 18px; counter-increment: ex-step; }
  .ex-step-top { display: flex; align-items: center; justify-content: space-between; }
  .ex-step-top span { display: inline-grid; place-items: center; width: 42px; height: 42px; border-radius: 12px; background: #e7eee8; color: var(--green); }
  .ex-step-top span svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
  .ex-step-top::after { content: counter(ex-step); color: #c9d2cb; font: 600 1.9rem/1 var(--serif); }
  .ex-steps h3 { margin: 0; font-size: 1rem; font-weight: 800; }
  .ex-steps p { margin: 0; color: var(--muted); font-size: .86rem; line-height: 1.6; }

  /* Exhibitor portal band */
  .ex-portal { background: var(--green); color: var(--white); }
  .ex-portal-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(30px, 5vw, 64px); align-items: center; }
  .ex-portal .ex-kicker { color: var(--gold); }
  .ex-portal .ex-h2 { color: var(--white); }
  .ex-portal .ex-lede { color: rgba(255,255,255,.76); }
  .ex-portal .button-ghost { border-color: rgba(255,255,255,.4); background: transparent; color: var(--white); }
  .ex-portal .button-ghost:hover, .ex-portal .button-ghost:focus-visible { border-color: var(--white); }
  .ex-portal-list { margin: 0; padding: 0; list-style: none; }
  .ex-portal-list li { display: flex; gap: 14px; align-items: flex-start; padding: 16px 0; border-top: 1px solid rgba(255,255,255,.14); }
  .ex-portal-list li > span { flex: none; display: inline-grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: rgba(229,189,85,.16); color: var(--gold); }
  .ex-portal-list svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
  .ex-portal-list b { display: block; font-size: .95rem; }
  .ex-portal-list p { margin: 3px 0 0; color: rgba(255,255,255,.72); font-size: .86rem; line-height: 1.55; }
  .ex-steps a { color: var(--green); font-weight: 800; text-underline-offset: 3px; }
  .ex-cta-claim { align-self: center; display: inline-flex; align-items: center; min-height: 40px; color: var(--green); font-size: .8rem; font-weight: 800; text-underline-offset: 3px; }

  /* Request form */
  .ex-request { border-top: 1px solid var(--rule); }
  .ex-request-grid { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: clamp(30px, 5vw, 64px); align-items: start; }
  .ex-note { max-width: 420px; margin: 18px 0 0; padding: 14px 16px; border-radius: 14px; background: var(--paper-warm); font-size: .84rem; line-height: 1.6; }
  .ex-form { padding: clamp(20px, 3vw, 30px); border: 1px solid var(--rule); border-radius: 22px; }
  .ex-form .req-note { margin: 0 0 18px; color: var(--muted); font-size: .8rem; }
  .ex-form .req { color: #c62828; font-weight: 800; }
  .ex-form .opt { color: var(--muted); font-weight: 500; font-size: .92em; }
  .ex-form .field textarea { min-height: 110px; }
  .ex-form .button-gold { width: 100%; margin-top: 22px; }

  @media (max-width: 1180px) {
    .ex-workspace { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-areas: "plan plan" "list detail"; }
  }
  @media (max-width: 980px) {
    .ex-hero-grid, .ex-request-grid, .ex-portal-grid { grid-template-columns: 1fr; }
    .ex-hero-media { order: -1; }
    .ex-steps { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ex-type-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 760px) {
    .ex-workspace { grid-template-columns: 1fr; grid-template-areas: "plan" "detail" "list"; }
    .ex-list { max-height: 340px; }
    .ex-section, .ex-hero { padding-left: 16px; padding-right: 16px; }
    .ex-hero-media img { aspect-ratio: 4 / 3; border-radius: 20px; }
    .ex-actions > * { flex: 1 1 100%; }
    .ex-stage { height: 420px; }
    .ex-steps { grid-template-columns: 1fr; }
    .ex-chip { min-height: 44px; }
    .ex-tool { min-width: 44px; height: 44px; }
    .ex-type .ex-facts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ex-type .ex-facts div:last-child { grid-column: 1 / -1; }
  }
</style>
@endpush

@section('content')
  {{-- Hero --}}
  <section class="ex-hero" aria-labelledby="ex-title">
    <div class="ex-wrap">
      <ol class="plain-crumbs">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li aria-current="page">Exhibition</li>
      </ol>
      <div class="ex-hero-grid">
        <div>
          <p class="ex-kicker">Exhibition · 6–8 April 2027</p>
          <h1 id="ex-title">Explore the exhibition</h1>
          <p class="ex-hero-lede">Meet the organisations working with host communities: operators, regulators, trustees, development partners and service providers. 44 stands sit around the plenary and breakout halls at the Abuja Continental Hotel, open through all three days of the conference.</p>
          <div class="ex-actions">
            <a class="button-gold" href="#floor-plan">Explore the floor plan {!! $arrow !!}</a>
            <a class="button-ghost" href="#exhibit">Exhibit at HCDC</a>
          </div>
          <ul class="ex-stats">
            <li><b>44</b><span>exhibition stands</span></li>
            <li><b>2</b><span>stand sizes</span></li>
            <li><b>3</b><span>session halls</span></li>
          </ul>
          <p class="ex-exhibitor-line">Exhibiting? <a href="{{ route('exhibitor.portal') }}">Sign in</a> or <a href="{{ route('exhibitor.portal', ['tab' => 'claim']) }}">claim your stand</a>.</p>
        </div>
        <figure class="ex-hero-media">
          <img src="{{ asset('assets/exhibition-booth.webp') }}" width="1672" height="941" alt="An HCDC exhibition stand with branded walls, a display screen and seating">
          <ul class="ex-hero-tags">
            <li><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/></svg>Opens Tuesday 6 April</li>
            <li><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12zm0-9.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/></svg>Abuja Continental Hotel</li>
          </ul>
        </figure>
      </div>
    </div>
  </section>

  {{-- Floor plan --}}
  <section class="ex-section" id="floor-plan" aria-labelledby="plan-title">
    <div class="ex-plan-wrap">
      <div class="ex-wrap ex-plan-head">
        <div>
          <p class="ex-kicker">Floor plan</p>
          <h2 class="ex-h2" id="plan-title">Find your way around</h2>
        </div>
        <p class="ex-lede">Find the stands, the session halls and the VIP lounge. Select a stand on the plan or in the directory to see where it is. Exhibitors are added as stands are confirmed.</p>
      </div>

      <div class="ex-workspace" data-floor-plan>
        <section class="ex-panel ex-directory" aria-labelledby="directory-title">
          <h3 id="directory-title">Directory</h3>
          <div class="ex-search">
            <label class="visually-hidden" for="stand-search">Search stands</label>
            <svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14zm9 3-4.3-4.3"/></svg>
            <input id="stand-search" type="search" placeholder="Search stands or halls" autocomplete="off" data-search>
          </div>
          <div class="ex-chips" role="group" aria-label="Filter stands">
            <button class="ex-chip" type="button" data-filter="all" aria-pressed="true">All</button>
            <button class="ex-chip" type="button" data-filter="A" aria-pressed="false">9 m²</button>
            <button class="ex-chip" type="button" data-filter="B" aria-pressed="false">6 m²</button>
            <button class="ex-chip" type="button" data-filter="available" aria-pressed="false">Available</button>
            <button class="ex-chip" type="button" data-filter="facilities" aria-pressed="false">Facilities</button>
          </div>
          <p class="ex-count" data-count aria-live="polite">44 stands</p>
          <ul class="ex-list" data-list></ul>
        </section>

        <section class="ex-panel ex-plan" aria-labelledby="plan-panel-title">
          <div class="ex-toolbar">
            <h3 id="plan-panel-title"><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3zM9 3v15M15 6v15"/></svg>Exhibition floor plan</h3>
            <div class="ex-tools">
              <button class="ex-tool" type="button" data-zoom="out" aria-label="Zoom out"><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg></button>
              <button class="ex-tool" type="button" data-zoom="in" aria-label="Zoom in"><svg class="ex-svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button>
              <button class="ex-tool" type="button" data-zoom="reset">Reset</button>
            </div>
          </div>
          <div class="ex-stage" data-stage>
            {{-- The plan SVG is drawn here by exhibition.js; the stand list is the keyboard route. --}}
            <p class="ex-hint">Select a stand · Drag to move · Use + and − to zoom</p>
          </div>
          <ul class="ex-legend" aria-label="Legend">
            <li><i style="background:#78ae8a"></i>Type A · 9 m²</li>
            <li><i style="background:#c3e2cc;border:1px solid #76aa87"></i>Type B · 6 m²</li>
            <li><i style="background:repeating-linear-gradient(45deg,#e3e6e1 0 3px,#c9cec7 3px 4.5px);border:1px solid #aab3ab"></i>Allocated</li>
            <li><i style="background:#f6d585;border:1px solid #b57814"></i>Selected</li>
            <li><i style="background:#eee9d5;border:1px solid #cfc49c"></i>Session halls</li>
            <li><i style="background:#e8dced;border:1px solid #b5a4be"></i>VIP lounge</li>
          </ul>
        </section>

        <section class="ex-panel ex-detail" aria-live="polite" aria-labelledby="detail-title" data-detail>
          {{-- Filled by exhibition.js; this is the no-script fallback. --}}
          <h3 id="detail-title">Stand details</h3>
          <p class="ex-detail-text">Choose a stand on the plan or from the list.</p>
        </section>
      </div>
    </div>
  </section>

  {{-- Stand sizes --}}
  <section class="ex-section ex-types" id="exhibit" aria-labelledby="types-title">
    <div class="ex-wrap">
      <p class="ex-kicker">For exhibitors</p>
      <h2 class="ex-h2" id="types-title">Exhibit at HCDC 2027</h2>
      <p class="ex-lede">Put your organisation in front of host communities, regulators, operators, trustees and development partners. Choose from two stand sizes, each built and branded in the conference green, ready for your graphics and team.</p>
      <div class="ex-type-grid">
        <article class="ex-type">
          <img src="{{ asset('assets/stand-type-a.jpg') }}" width="900" height="804" loading="lazy" alt="Illustration of a 9 m² Type A stand with lounge chairs, a counter, a plant and a display screen">
          <div class="ex-type-body">
            <div class="ex-type-title"><h3>Type A</h3><p>4 stands</p></div>
            <dl class="ex-facts">
              <div><dt>Floor area</dt><dd>9 m²</dd></div>
              <div><dt>Dimensions</dt><dd>3 × 3 m</dd></div>
              {{-- TODO: stand rates from the organisers. --}}
              <div><dt>Rate</dt><dd>On request</dd></div>
            </dl>
            <ul class="ex-ticks">
              <li>{!! $check !!}Open lounge layout with armchairs and a coffee table</li>
              <li>{!! $check !!}Display screen, branded counter and feature wall</li>
              <li>{!! $check !!}Positions facing the main aisles</li>
            </ul>
          </div>
        </article>
        <article class="ex-type">
          <img src="{{ asset('assets/stand-type-b.jpg') }}" width="900" height="1036" loading="lazy" alt="Illustration of a 6 m² Type B stand with a counter, chair and display screen">
          <div class="ex-type-body">
            <div class="ex-type-title"><h3>Type B</h3><p>40 stands</p></div>
            <dl class="ex-facts">
              <div><dt>Floor area</dt><dd>6 m²</dd></div>
              <div><dt>Dimensions</dt><dd>2 × 3 m</dd></div>
              <div><dt>Rate</dt><dd>On request</dd></div>
            </dl>
            <ul class="ex-ticks">
              <li>{!! $check !!}Shell scheme with modular branded partitions</li>
              <li>{!! $check !!}Display screen, consultation counter and seating</li>
              <li>{!! $check !!}Six stands open on two sides</li>
            </ul>
          </div>
        </article>
      </div>
    </div>
  </section>

  {{-- How it works --}}
  <section class="ex-section" aria-labelledby="steps-title">
    <div class="ex-wrap">
      <p class="ex-kicker">How exhibiting works</p>
      <h2 class="ex-h2" id="steps-title">From request to open stand</h2>
      <ol class="ex-steps">
        <li>
          <div class="ex-step-top"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3zM9 3v15M15 6v15"/></svg></span></div>
          <h3>Choose a stand</h3>
          <p>Pick a free stand on the floor plan, or tell us the size you need.</p>
        </li>
        <li>
          <div class="ex-step-top"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12l16-8-6 16-3-7z"/></svg></span></div>
          <h3>Send a stand request</h3>
          <p>Your company, a contact person and any requirements. The exhibition team confirms availability and terms.</p>
        </li>
        <li>
          <div class="ex-step-top"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 7a4 4 0 1 1-3.9 4.9L4 19v-3h3v-3h3l1.1-1.1A4 4 0 0 1 15 7zm1.5 2.5h.01"/></svg></span></div>
          <h3>Claim your stand</h3>
          <p>Once your stand is confirmed, we email you a claim code. <a href="{{ route('exhibitor.portal', ['tab' => 'claim']) }}">Enter it here</a> to link the stand to your organisation.</p>
        </li>
        <li>
          <div class="ex-step-top"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16M5 10l1-5h12l1 5M6 10v9h12v-9M10 19v-5h4v5"/></svg></span></div>
          <h3>Set up your booth online</h3>
          <p>Add your logo, a booth photo, products and contacts in the <a href="{{ route('exhibitor.portal') }}">exhibitor portal</a>, and scan visitors’ badges at your stand.</p>
        </li>
      </ol>
    </div>
  </section>

  {{-- Exhibitor portal --}}
  <section class="ex-section ex-portal" aria-labelledby="portal-title">
    <div class="ex-wrap ex-portal-grid">
      <div>
        <p class="ex-kicker">Exhibitor portal</p>
        <h2 class="ex-h2" id="portal-title">Already have a stand?</h2>
        <p class="ex-lede">Claim it with the code from the exhibition team, then sign in to manage your booth profile and scan visitors’ badges from your phone.</p>
        <div class="ex-actions">
          <a class="button-gold" href="{{ route('exhibitor.portal') }}">Sign in to the portal {!! $arrow !!}</a>
          <a class="button-ghost" href="{{ route('exhibitor.portal', ['tab' => 'claim']) }}">Claim your stand</a>
        </div>
      </div>
      <ul class="ex-portal-list">
        <li><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 10h16M5 10l1-5h12l1 5M6 10v9h12v-9M10 19v-5h4v5"/></svg></span><div><b>Your booth profile</b><p>Logo, booth photo, about, products and services, and who to ask for at the stand.</p></div></li>
        <li><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 14h2v2h-2zM14 18h2v2h-2zM18 18h2v2h-2z"/></svg></span><div><b>Scan visitors’ badges</b><p>Point your phone at a badge to save the visitor’s name, organisation and contacts.</p></div></li>
        <li><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></span><div><b>Your visitors list</b><p>Every scan in one list, with notes, ready to download after the conference.</p></div></li>
      </ul>
    </div>
  </section>

  {{-- Stand request --}}
  <section class="ex-section ex-request" id="request" aria-labelledby="request-title">
    <div class="ex-wrap ex-request-grid">
      <div>
        <p class="ex-kicker">For exhibitors</p>
        <h2 class="ex-h2" id="request-title">Request a stand</h2>
        <p class="ex-lede">Tell us who you are and what you need. The exhibition team replies to confirm availability, the rate and next steps.</p>
        <p class="ex-note">Sending a request doesn’t reserve a stand. It’s yours once the team confirms it and sends your claim code.</p>
      </div>

      <form class="ex-form" id="stand-request" method="POST" action="{{ route('exhibition.request') }}" novalidate>
        @csrf
        <div class="ex-hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
        <p class="ex-form-error" role="alert" data-form-error hidden></p>
        <p class="req-note"><span class="req" aria-hidden="true">*</span> Required</p>
        <div class="form-fields">
          <div class="field span-2">
            <label for="company">Company / organisation <span class="req" aria-hidden="true">*</span></label>
            <input id="company" name="company" autocomplete="organization" required maxlength="190">
          </div>
          <div class="field">
            <label for="contact_name">Contact person <span class="req" aria-hidden="true">*</span></label>
            <input id="contact_name" name="contact_name" autocomplete="name" required maxlength="190">
          </div>
          <div class="field">
            <label for="email">Email address <span class="req" aria-hidden="true">*</span></label>
            <input id="email" name="email" type="email" autocomplete="email" required maxlength="190">
          </div>
          <div class="field">
            <label for="phone">Phone number <span class="req" aria-hidden="true">*</span></label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" required maxlength="40">
          </div>
          <div class="field">
            <label for="sector">Business sector <span class="opt">(optional)</span></label>
            <input id="sector" name="sector" maxlength="190">
          </div>
          <div class="field span-2">
            <label for="preferred_stand">Preferred stand <span class="opt">(optional)</span></label>
            <select id="preferred_stand" name="preferred_stand">
              <option value="">Not sure yet</option>
              <option value="Any Type A">Any Type A · 9 m²</option>
              <option value="Any Type B">Any Type B · 6 m²</option>
              @foreach (['A' => 'Type A · 9 m²', 'B' => 'Type B · 6 m²'] as $type => $groupLabel)
                @if ($freeStands->has($type))
                  <optgroup label="{{ $groupLabel }}">
                    @foreach ($freeStands[$type] as $id)<option value="{{ $id }}">Stand {{ $id }}</option>@endforeach
                  </optgroup>
                @endif
              @endforeach
            </select>
          </div>
          <div class="field span-2">
            <label for="requirements">Additional requirements <span class="opt">(optional)</span></label>
            <textarea id="requirements" name="requirements" maxlength="2000" placeholder="Power, extra furniture, a stand open on two sides…"></textarea>
          </div>
        </div>
        <div class="field ex-terms">@include('site.partials.terms-consent', ['termsId' => 'request-terms'])</div>
        @include('partials.captcha')
        <button class="button-gold" type="submit" data-loading-text="Sending request…">Send stand request {!! $arrow !!}</button>
      </form>
    </div>

    {{-- Shown after the request is saved. --}}
    <dialog class="site-modal" id="request-success" aria-labelledby="request-success-title">
      <button class="site-modal-close" type="button" data-close aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      <div class="site-modal-body done">
        <div class="done-check" aria-hidden="true">
          <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="26"></circle><path d="M15 27.5l7 7 15-16"></path></svg>
        </div>
        <h2 class="done-rise" id="request-success-title">Stand request received</h2>
        <p class="done-rise" style="--rise:.55s">Thank you, <b data-out="contact_name"></b>. The exhibition team will contact you at <b data-out="email"></b><span data-out-stand></span> to confirm availability, the rate and next steps.</p>
        <div class="site-modal-actions done-rise" style="--rise:.65s">
          <button class="button-ghost" type="button" data-close>Close</button>
          <a class="button-gold" href="{{ url('/') }}">Back to homepage</a>
        </div>
      </div>
    </dialog>
  </section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/exhibition-floor-plan.js') }}?v={{ filemtime(public_path('assets/js/exhibition-floor-plan.js')) }}"></script>
<script>
  window.HCDC_EXHIBITION = {
    images: { A: @json(asset('assets/stand-type-a.jpg')), B: @json(asset('assets/stand-type-b.jpg')) },
    claimUrl: @json(route('exhibitor.portal', ['tab' => 'claim'])),
    allocated: @json((object) ($allocated ?? [])),
  };
</script>
<script src="{{ asset('assets/js/exhibition.js') }}?v={{ filemtime(public_path('assets/js/exhibition.js')) }}"></script>
@endpush
