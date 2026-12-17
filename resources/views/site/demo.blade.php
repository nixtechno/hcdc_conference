@extends('site.layout')

@section('title', 'Demo walkthrough · HCDC 2027')

{{-- Front-end demo hub for presentations. Remove with config/hcdc_demo.php once the
     registration pages are wired to the backend. --}}
@php
  $demo = config('hcdc_demo.invitees', []);
@endphp

@push('styles')
<meta name="robots" content="noindex">
<style>
  .demo-steps { display: grid; gap: 16px; margin: 0; padding: 0; list-style: none; counter-reset: demo; }
  .demo-step { display: grid; grid-template-columns: 56px minmax(0, 1fr); gap: 22px; padding: clamp(22px, 3vw, 32px); border: 1px solid var(--rule); border-radius: 24px; background: var(--white); counter-increment: demo; }
  .demo-step::before { content: counter(demo); display: grid; place-items: center; width: 56px; height: 56px; border-radius: 50%; background: var(--green); color: var(--gold); font-family: var(--serif); font-size: 1.5rem; font-weight: 600; }
  .demo-step h2 { margin: 6px 0 8px; font-size: clamp(1.4rem, 2.2vw, 1.8rem); line-height: 1.1; letter-spacing: -.015em; }
  .demo-step p { max-width: 640px; margin: 0; color: var(--muted); font-size: .9rem; line-height: 1.65; }
  .demo-where { display: inline-flex; margin-bottom: 4px; color: #99681e; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
  .demo-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
  .demo-actions .button-gold, .demo-actions .button-ghost { min-height: 46px; padding: 0 20px; font-size: .8rem; }
  .demo-table { width: 100%; margin-top: 18px; border-collapse: collapse; font-size: .84rem; }
  .demo-table th { padding: 0 12px 10px 0; color: var(--muted); font-size: .68rem; letter-spacing: .08em; text-align: left; text-transform: uppercase; }
  .demo-table td { padding: 12px 12px 12px 0; border-top: 1px solid var(--rule); vertical-align: middle; }
  .demo-table code { font: 800 .82rem var(--sans); letter-spacing: .08em; }
  .demo-table a { color: var(--green); font-weight: 800; text-underline-offset: 4px; }
  .demo-type { display: inline-flex; padding: 3px 10px; border-radius: 999px; background: var(--paper-warm); font-size: .7rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
  @media (max-width: 620px) {
    .demo-step { grid-template-columns: 1fr; gap: 14px; }
    .demo-table th:nth-child(3), .demo-table td:nth-child(3) { display: none; }
  }
</style>
@endpush

@section('content')
  <section class="page-hero" aria-labelledby="demo-title">
    <div class="page-hero-panel">
      <div class="site-container">
        <ol class="page-crumbs">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li aria-current="page">Demo</li>
        </ol>
        <span class="section-kicker">Front-end demo</span>
        <h1 id="demo-title">Registration, <span>step by step</span>.</h1>
        <p class="page-hero-lede">Walk through invitation, registration and confirmation exactly as a guest will. Nothing here is saved or sent: the sample codes below stand in for invitations from bcommz.</p>
      </div>
    </div>
  </section>

  <section class="page-body" aria-label="Demo steps">
    <div class="site-container">
      <ol class="demo-steps">
        <li class="demo-step">
          <div>
            <span class="demo-where">bcommz · email</span>
            <h2>Invitation email with a registration code</h2>
            <p>The organisers enter the guest’s basic details in bcommz and choose their pass type (VIP, Delegate, Speaker…). bcommz emails a letter of invitation carrying the guest’s registration code. The email design is in Claude Design.</p>
          </div>
        </li>
        <li class="demo-step">
          <div>
            <span class="demo-where">Website · /registration</span>
            <h2>Enter the code and confirm details</h2>
            <p>The guest enters their code on the homepage or the registration page. Their details arrive prefilled; they confirm or edit their name, designation, organisation, contact details and address. The pass type is fixed by the invitation.</p>
            <table class="demo-table">
              <thead><tr><th>Code</th><th>Pass</th><th>Guest</th><th></th></tr></thead>
              <tbody>
                @foreach ($demo as $code => $person)
                  <tr>
                    <td><code>{{ $code }}</code></td>
                    <td><span class="demo-type">{{ $person['type'] }}</span></td>
                    <td>{{ $person['title'] }} {{ $person['firstname'] }} {{ $person['lastname'] }}</td>
                    <td><a href="{{ route('registration', ['code' => $code]) }}">Open</a></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <div class="demo-actions">
              <a class="button-ghost" href="{{ url('/') }}#registration">Start from the homepage</a>
              <a class="button-ghost" href="{{ route('registration', ['code' => 'HCDC-WRONG']) }}">Try an unknown code</a>
            </div>
          </div>
        </li>
        <li class="demo-step">
          <div>
            <span class="demo-where">Website, then email</span>
            <h2>Registration confirmed, with a QR code</h2>
            <p>After confirming, the guest sees a confirmation and is asked to check their email. bcommz then emails a confirmation letter carrying their QR code, which the guest shows at accreditation to print their badge. The email design is in Claude Design.</p>
          </div>
        </li>
        <li class="demo-step">
          <div>
            <span class="demo-where">Website · /speaker-registration</span>
            <h2>Speaker application</h2>
            <p>Speakers apply on their own page. On submit, a confirmation shows that their details have been recorded.</p>
            <div class="demo-actions">
              <a class="button-gold" href="{{ route('speaker.registration') }}">Open speaker application <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg></a>
            </div>
          </div>
        </li>
      </ol>
    </div>
  </section>
@endsection
