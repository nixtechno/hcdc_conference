@extends('emails.hcdc.layout')
@php
  $green = '#0d3f33'; $gold = '#e5bd55'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $stand = $allocation->stand;
  $steps = [
    ['Claim your stand.', 'Use the link above, or open Exhibitor portal on the conference website and choose Claim your stand.'],
    ['Confirm your details.', 'Check your organisation name and contact details.'],
    ['Sign in.', 'From then on, your email and this code sign you in to the exhibitor portal.'],
  ];
@endphp
@section('title', 'Your HCDC 2027 exhibition stand')
@section('preheader', 'Stand '.$stand.' · claim code '.$allocation->claim_code)
@section('eyebrow', 'Exhibition')
@section('heading', 'Stand '.$stand.' is reserved for you')
@section('subheading', 'HCDC 2027 · Abuja Continental Hotel · 6–8 April 2027')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $allocation->contact_name }},</p>
  <p style="margin:0 0 28px">Thank you for exhibiting at the Host Communities Development Conference 2027. We have allocated <b>stand {{ $stand }}</b> (Type {{ \App\Support\Exhibition::type($stand) }}, {{ \App\Support\Exhibition::area($stand) }} m²) to {{ $allocation->company }}.</p>

  <p style="margin:0 0 6px;font-size:13px;font-weight:800;color:{{ $muted }}">Your claim code</p>
  <p style="margin:0 0 14px;font-family:'Courier New',Courier,monospace;font-size:30px;font-weight:700;letter-spacing:.08em;color:{{ $green }}">{{ $allocation->claim_code }}</p>
  <p style="margin:0 0 6px">Enter this code on the exhibitor portal to claim the stand. <a href="{{ $claimUrl }}" style="color:{{ $green }};font-weight:800;text-decoration:underline;text-decoration-color:{{ $gold }};text-underline-offset:4px">Claim your stand →</a></p>
  <p style="margin:0 0 30px;font-size:13px;color:{{ $muted }}">Link not working? Open the conference website, choose Exhibitor portal, then Claim your stand, and enter the code above.</p>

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
@endsection
@section('footnote', 'This code gives access to your stand on the exhibitor portal. Please don’t forward this email.')
