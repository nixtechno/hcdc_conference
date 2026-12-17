@extends('emails.hcdc.layout')
@php
  $green = '#0d3f33'; $gold = '#e5bd55'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $steps = [
    ['Enter your code.', 'Use the link above, or the registration box on the conference website.'],
    ['Confirm your details.', 'Check or update your name, designation, organisation and address.'],
    ['Get your QR code.', 'We’ll email it to you. Show it at accreditation to print your badge.'],
  ];
@endphp
@section('title', 'You’re invited to HCDC 2027')
@section('preheader', 'Your registration code: '.$invite->code)
@section('eyebrow', 'Letter of invitation')
@section('heading', 'You’re invited to HCDC 2027')
@section('subheading', 'From Promise to Prosperity · Host Communities Development Conference')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $invite->full_name }},</p>
  <p style="margin:0 0 16px">On behalf of the Host Community Development Forum, we are pleased to invite you to the Host Communities Development Conference 2027 at the Abuja Continental Hotel, from 6 to 8 April 2027.</p>
  <p style="margin:0 0 28px">Three days of plenaries, breakout tracks, an exhibition and the Gala &amp; Awards Night, celebrating Host Communities Development Trusts under the Petroleum Industry Act and shaping the road ahead.</p>

  <p style="margin:0 0 6px;font-size:13px;font-weight:800;color:{{ $muted }}">Your registration code</p>
  <p style="margin:0 0 14px;font-family:'Courier New',Courier,monospace;font-size:30px;font-weight:700;letter-spacing:.08em;color:{{ $green }}">{{ $invite->code }}</p>
  <p style="margin:0 0 6px">Enter this code on the conference website to confirm your details. <a href="{{ $registerUrl }}" style="color:{{ $green }};font-weight:800;text-decoration:underline;text-decoration-color:{{ $gold }};text-underline-offset:4px">Complete your registration →</a></p>
  <p style="margin:0 0 30px;font-size:13px;color:{{ $muted }}">Link not working? Open the conference website, choose Registration and enter the code above.</p>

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
      <td class="stack" width="50%" style="padding:16px 0;font-family:{!! $sans !!}"><span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">Dates</span><span style="font-size:15px;font-weight:700;color:{{ $ink }}">6–8 April 2027</span></td>
      <td class="stack" width="50%" style="padding:16px 0;font-family:{!! $sans !!}"><span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">Venue</span><span style="font-size:15px;font-weight:700;color:{{ $ink }}">Abuja Continental Hotel</span></td>
    </tr>
  </table>
@endsection
@section('footnote', 'This invitation and its code are personal to you. Please don’t forward this email.')
