@extends('emails.hcdc.layout')
@php
  $green = '#0d3f33'; $gold = '#e5bd55'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $stand = $allocation->stand;
  $steps = [
    ['Sign in.', 'Open Exhibitor portal on the conference website and sign in with this email address and your access code.'],
    ['Add it to your phone.', 'The portal installs like an app, so it’s ready on the exhibition floor.'],
    ['Scan visitor badges.', 'Scan the QR code on each visitor’s badge to save their details, even when the Wi-Fi drops.'],
  ];
@endphp
@section('title', 'Your HCDC 2027 stand is confirmed')
@section('preheader', 'Stand '.$stand.' is confirmed for '.$allocation->company.'.')
@section('eyebrow', 'Exhibition')
@section('heading', 'Stand '.$stand.' is confirmed')
@section('subheading', 'HCDC 2027 · Abuja Continental Hotel · 6–8 April 2027')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $allocation->contact_name }},</p>
  <p style="margin:0 0 28px">You’ve claimed <b>stand {{ $stand }}</b> (Type {{ \App\Support\Exhibition::type($stand) }}, {{ \App\Support\Exhibition::area($stand) }} m²) for {{ $allocation->company }}. Your claim code is now your access code for the exhibitor portal.</p>

  <p style="margin:0 0 6px;font-size:13px;font-weight:800;color:{{ $muted }}">Your access code</p>
  <p style="margin:0 0 14px;font-family:'Courier New',Courier,monospace;font-size:30px;font-weight:700;letter-spacing:.08em;color:{{ $green }}">{{ $allocation->claim_code }}</p>
  <p style="margin:0 0 6px">Sign in with this email address, {{ $allocation->email }}, and the code above. <a href="{{ $portalUrl }}" style="color:{{ $green }};font-weight:800;text-decoration:underline;text-decoration-color:{{ $gold }};text-underline-offset:4px">Open the exhibitor portal →</a></p>
  <p style="margin:0 0 30px;font-size:13px;color:{{ $muted }}">Link not working? Open the conference website and choose Exhibitor portal.</p>

  <p style="margin:0 0 12px;padding-top:24px;border-top:1px solid {{ $rule }};font-size:16px;font-weight:800">What happens next</p>
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    @foreach ($steps as $i => [$lead, $text])
      <tr>
        <td width="40" valign="top" style="padding:8px 0">
          <div style="width:28px;height:28px;border-radius:14px;background:#e7eee8;color:{{ $green }};font-family:{!! $sans !!};font-size:13px;font-weight:800;line-height:28px;text-align:center">{{ $i + 1 }}</div>
        </td>
        <td valign="top" style="padding:10px 0;font-family:{!! $sans !!};font-size:15px;line-height:1.55;color:{{ $ink }}"><b>{{ $lead }}</b> {{ $text }}</td>
      </tr>
    @endforeach
  </table>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;border-top:1px solid {{ $rule }};border-bottom:1px solid {{ $rule }}">
    <tr>
      <td class="stack" width="50%" style="padding:16px 0;font-family:{!! $sans !!}"><span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">Your stand</span><span style="font-size:15px;font-weight:700;color:{{ $ink }}">{{ \App\Support\Exhibition::label($stand) }}</span></td>
      <td class="stack" width="50%" style="padding:16px 0;font-family:{!! $sans !!}"><span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">Venue</span><span style="font-size:15px;font-weight:700;color:{{ $ink }}">Abuja Continental Hotel</span></td>
    </tr>
  </table>
@endsection
@section('footnote', 'Your access code signs you in to your stand on the exhibitor portal. Please don’t forward this email.')
