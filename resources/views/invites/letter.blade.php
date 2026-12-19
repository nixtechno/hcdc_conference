{{-- Printable letter of invitation (A4). Opened from bcommz → Invitations → Print. --}}
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Invitation · {{ $invite->full_name }} · {{ $invite->code }}</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
  @page { size: A4; margin: 0; }
  :root { --green: #0d3f33; --gold: #e5bd55; --ink: #13211c; --muted: #55635c; --rule: #e2e5df; }
  * { box-sizing: border-box; }
  body { margin: 0; background: #e7ebe6; color: var(--ink); font: 400 10.5pt/1.6 'Plus Jakarta Sans', Arial, sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .toolbar { position: sticky; top: 0; z-index: 2; display: flex; justify-content: center; gap: 10px; padding: 14px; background: #061b16; }
  .toolbar a, .toolbar button { min-height: 40px; padding: 0 20px; border: 1px solid rgba(255,255,255,.3); border-radius: 999px; background: transparent; color: #fff; font: 800 13px 'Plus Jakarta Sans', Arial, sans-serif; text-decoration: none; display: inline-flex; align-items: center; cursor: pointer; }
  .toolbar button { background: var(--gold); border-color: var(--gold); color: #061b16; }
  .sheet { width: 210mm; min-height: 297mm; margin: 24px auto; padding: 16mm 20mm 14mm; background: #fff; display: flex; flex-direction: column; box-shadow: 0 6px 30px rgba(0,0,0,.12); }
  .lh { display: flex; justify-content: space-between; align-items: center; gap: 12mm; padding-bottom: 7mm; border-bottom: 2px solid var(--green); }
  .lh-logo { height: 18mm; width: auto; }
  .lh-meta { display: flex; flex-direction: column; text-align: right; font-size: 8.5pt; line-height: 1.5; color: var(--muted); }
  .lh-meta b { color: var(--green); font-size: 9.5pt; }
  .meta { display: flex; justify-content: space-between; gap: 10mm; margin-top: 10mm; }
  .to { font-size: 10pt; line-height: 1.55; }
  .to b { font-size: 10.5pt; }
  .date { white-space: nowrap; color: var(--muted); }
  .eyebrow { margin: 11mm 0 2mm; color: #9a7a1f; font-size: 8.5pt; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
  h1 { margin: 0 0 7mm; font-family: Fraunces, Georgia, serif; font-size: 22pt; line-height: 1.1; font-weight: 600; color: var(--green); }
  p { margin: 0 0 4mm; }
  .code { display: flex; align-items: center; gap: 10mm; margin: 6mm 0 7mm; padding: 6mm 0; border-top: 1px solid var(--rule); border-bottom: 1px solid var(--rule); }
  .code-label { margin: 0 0 1mm; font-size: 8.5pt; font-weight: 800; color: var(--muted); }
  .code > div { flex: none; }
  .code-value { margin: 0; white-space: nowrap; font: 700 22pt/1 'Courier New', Courier, monospace; letter-spacing: .08em; color: var(--green); }
  .code-how { margin: 0; font-size: 9.5pt; color: var(--muted); }
  .code-how b { color: var(--ink); }
  .people { width: 100%; margin: 0 0 6mm; border-collapse: collapse; font-size: 10pt; }
  .people td { padding: 2mm 0; border-top: 1px solid var(--rule); vertical-align: top; }
  .people td span { display: block; font-size: 9pt; color: var(--muted); }
  .people .n { width: 7mm; color: var(--muted); }
  .people .t { text-align: right; font-weight: 700; color: var(--green); white-space: nowrap; }
  ol { margin: 0 0 6mm; padding-left: 5mm; }
  ol li { margin-bottom: 1.5mm; padding-left: 1mm; }
  .sign { margin-top: 8mm; }
  .sign b { display: block; }
  .sign span { color: var(--muted); }
  .lf { margin-top: auto; padding-top: 5mm; border-top: 1px solid var(--rule); display: flex; justify-content: space-between; font-size: 8pt; color: var(--muted); }
  @media print {
    body { background: #fff; }
    .toolbar { display: none; }
    .sheet { margin: 0; box-shadow: none; width: 210mm; height: 297mm; }
  }
</style>
</head>
<body>
  <nav class="toolbar" aria-label="Letter actions">
    <a href="{{ route('invites.show', $invite) }}">Back to invitation</a>
    <button type="button" onclick="window.print()">Print letter</button>
  </nav>

  <article class="sheet">
    @include('invites.partials.letterhead')

    <div class="meta">
      <div class="to">
        <b>{{ $invite->full_name }}</b><br>
        @if ($invite->position){{ $invite->position }}<br>@endif
        @if ($invite->organisation){{ $invite->organisation }}<br>@endif
        @if ($invite->address){{ $invite->address }}<br>@endif
        {{ implode(', ', array_filter([$invite->city, $invite->state, $invite->location])) }}
      </div>
      <div class="date">{{ now()->format('j F Y') }}</div>
    </div>

    <p class="eyebrow">Letter of invitation</p>
    <h1>Invitation to the Host Communities Development Conference 2027</h1>

    <p>Dear {{ $invite->full_name }},</p>
    <p>On behalf of the Host Community Development Forum, we are pleased to invite you to the Host Communities Development Conference 2027, <i>From Promise to Prosperity</i>, at the Abuja Continental Hotel from 6 to 8 April 2027.</p>
    <p>Three days of plenaries, breakout tracks, an exhibition and the Gala &amp; Awards Night, celebrating Host Communities Development Trusts under the Petroleum Industry Act and shaping the road ahead.</p>

    <div class="code">
      <div>
        <p class="code-label">Your registration code</p>
        <p class="code-value">{{ $invite->code }}</p>
      </div>
      <p class="code-how">Go to <b>{{ preg_replace('#^https?://#', '', url('/registration')) }}</b> and enter this code to confirm your details.</p>
    </div>

    @php $people = $invite->people; @endphp
    @if (count($people) > 1)
      <p style="margin-bottom: 2mm">This code registers <b>{{ count($people) }} people</b>:</p>
      <table class="people">
        @foreach ($people as $n => $person)
          <tr>
            <td class="n">{{ $n + 1 }}.</td>
            <td><b>{{ trim(($person['title'] ? $person['title'].' ' : '').$person['firstname'].' '.$person['lastname']) }}</b>@if ($person['organisation'] || $person['position'])<span>{{ implode(' · ', array_filter([$person['position'], $person['organisation']])) }}</span>@endif</td>
            <td class="t">{{ $person['type'] }}</td>
          </tr>
        @endforeach
      </table>
    @endif

    <ol>
      <li><b>Enter your code</b> on the conference website.</li>
      <li><b>Confirm your details:</b> name, designation, organisation and address{{ count($people) > 1 ? ', for each person listed' : '' }}.</li>
      <li><b>{{ count($people) > 1 ? 'Everyone receives their own QR code' : 'Receive your QR code' }}</b> by email{{ count($people) > 1 ? ' and shows it' : ', and show it' }} at accreditation to print {{ count($people) > 1 ? 'their' : 'your' }} badge.</li>
    </ol>

    <p>{{ count($people) > 1 ? 'This code is for the people listed above only.' : 'This invitation and its code are personal to you.' }} We look forward to welcoming you to Abuja.</p>

    <div class="sign">
      <p style="margin:0">Yours faithfully,</p>
      <b style="margin-top: 12mm">HCDC 2027 Organising Committee</b>
      <span>Host Community Development Forum</span>
    </div>

    @include('invites.partials.letterfoot')
  </article>

  @if (request()->boolean('print'))
    <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });</script>
  @endif
</body>
</html>
