{{-- The PDF attached to the registration confirmation email: the person's badge QR code. --}}
@php
  $name = trim(implode(' ', array_filter([$person->title, $person->firstname, $person->lastname])));
  $pass = ucfirst((string) $person->type);
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>HCDC 2027 badge QR code · {{ $person->tracking_code }}</title>
<style>
  @page { margin: 0; }
  body { margin: 0; font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif; color: #13211c; }
  .top { padding: 34px 56px 26px; border-bottom: 1px solid #e2e5df; }
  .top img { height: 46px; }
  .top .when { float: right; margin-top: 14px; font-size: 11px; color: #55635c; }
  .hero { padding: 30px 56px 34px; background: #0d3f33; color: #ffffff; }
  .hero .eyebrow { font-size: 10px; font-weight: bold; letter-spacing: 1.6px; text-transform: uppercase; color: #e5bd55; }
  .hero h1 { margin: 8px 0 6px; font-size: 26px; line-height: 1.2; }
  .hero p { margin: 0; font-size: 12px; color: #d7e3dc; }
  .card { margin: 40px 56px 0; padding: 30px 0 26px; border: 1px solid #e2e5df; border-radius: 14px; text-align: center; }
  .card .qr { width: 220px; height: 220px; }
  .card .name { margin: 22px 0 4px; font-size: 20px; font-weight: bold; }
  .card .org { margin: 0; font-size: 12px; color: #55635c; }
  .card .pass { display: inline-block; margin-top: 14px; padding: 5px 14px; border-radius: 12px; background: #e7eee8; color: #0d3f33; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
  .card .code { margin: 14px 0 0; font-family: 'DejaVu Sans Mono', monospace; font-size: 15px; letter-spacing: 3px; color: #0d3f33; }
  .steps { margin: 34px 56px 0; font-size: 12px; line-height: 1.6; }
  .steps h2 { margin: 0 0 8px; font-size: 13px; }
  .steps ol { margin: 0; padding-left: 18px; }
  .foot { position: absolute; left: 56px; right: 56px; bottom: 34px; padding-top: 14px; border-top: 1px solid #e2e5df; font-size: 10px; color: #55635c; }
</style>
</head>
<body>
  <div class="top">
    <span class="when">6–8 April 2027 · Abuja Continental Hotel</span>
    <img src="{{ $logo }}" alt="HCDC 2027">
  </div>
  <div class="hero">
    <div class="eyebrow">Badge QR code</div>
    <h1>Host Communities Development Conference 2027</h1>
    <p>From Promise to Prosperity</p>
  </div>
  <div class="card">
    <img class="qr" src="{{ $qr }}" alt="QR code {{ $person->tracking_code }}">
    <p class="name">{{ $name }}</p>
    @if ($person->position || $person->organisation)
      <p class="org">{{ implode(' · ', array_filter([$person->position, $person->organisation])) }}</p>
    @endif
    <span class="pass">{{ $pass }}</span>
    <p class="code">{{ $person->tracking_code }}</p>
  </div>
  <div class="steps">
    <h2>Printing your badge</h2>
    <ol>
      <li>Bring this page printed, or open it on your phone.</li>
      <li>Go to the accreditation desk at the Abuja Continental Hotel from Tuesday 6 April.</li>
      <li>We scan the QR code and print your badge on the spot.</li>
    </ol>
  </div>
  <div class="foot">This QR code is personal to {{ $person->firstname }}. Please don’t share it. · HCDC 2027 Organising Committee</div>
</body>
</html>
