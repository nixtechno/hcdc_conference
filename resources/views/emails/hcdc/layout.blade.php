{{-- Shared shell for HCDC 2027 emails: table layout and inline styles so it holds up in Gmail and Outlook. --}}
@php
  $green = '#0d3f33'; $gold = '#e5bd55'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif"; $serif = "Fraunces,Georgia,'Times New Roman',serif";
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light">
<title>@yield('title')</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  body { margin: 0; padding: 0; background: #e7ebe6; }
  a { color: {{ $green }}; }
  @media (max-width: 620px) {
    .wrap { width: 100% !important; }
    .pad { padding-left: 24px !important; padding-right: 24px !important; }
    .h1 { font-size: 30px !important; }
    .stack { display: block !important; width: 100% !important; }
  }
</style>
</head>
<body style="margin:0;padding:0;background:#e7ebe6">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">@yield('preheader')</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#e7ebe6">
<tr><td align="center" style="padding:32px 12px">
<table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#ffffff;border-radius:18px;overflow:hidden">
  <tr>
    <td class="pad" style="padding:22px 40px;border-bottom:1px solid {{ $rule }}">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
        <td><img src="{{ asset('assets/email/hcdc-2027-logo.png') }}" width="150" height="44" alt="HCDC 2027" style="display:block;border:0;width:150px;height:auto"></td>
        <td align="right" style="font-family:{!! $sans !!};font-size:13px;font-weight:700;color:{{ $muted }}">6–8 April 2027 · Abuja</td>
      </tr></table>
    </td>
  </tr>
  <tr>
    <td class="pad" style="padding:40px 40px 36px;background:{{ $green }}">
      <p style="margin:0 0 10px;font-family:{!! $sans !!};font-size:13px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:{{ $gold }}">@yield('eyebrow')</p>
      <h1 class="h1" style="margin:0;font-family:{!! $serif !!};font-size:36px;line-height:1.1;font-weight:600;color:#ffffff">@yield('heading')</h1>
      <p style="margin:12px 0 0;font-family:{!! $sans !!};font-size:15px;line-height:1.55;color:#d7e0db">@yield('subheading')</p>
    </td>
  </tr>
  <tr>
    <td class="pad" style="padding:36px 40px 8px;font-family:{!! $sans !!};font-size:15px;line-height:1.65;color:{{ $ink }}">
      @yield('content')
    </td>
  </tr>
  <tr>
    <td class="pad" style="padding:28px 40px 36px;font-family:{!! $sans !!};font-size:15px;line-height:1.6;color:{{ $ink }}">
      <p style="margin:0 0 4px">We look forward to welcoming you to Abuja.</p>
      <p style="margin:0;font-weight:800">HCDC 2027 Organising Committee</p>
      <p style="margin:0;color:{{ $muted }}">Host Community Development Forum</p>
    </td>
  </tr>
  <tr>
    <td class="pad" style="padding:22px 40px;background:#061b16;font-family:{!! $sans !!};font-size:12px;line-height:1.6;color:#9fb1a8">
      @yield('footnote')<br>
      Host Communities Development Conference 2027 · Abuja, Nigeria
    </td>
  </tr>
</table>
</td></tr>
</table>
</body>
</html>
