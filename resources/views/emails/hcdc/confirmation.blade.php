@extends('emails.hcdc.layout')
@php
  $green = '#0d3f33'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $steps = [
    ['Bring this QR code', 'on your phone or printed on paper.'],
    ['Go to the accreditation desk', 'at the Abuja Continental Hotel from Tuesday 6 April.'],
    ['We scan it and print your badge', 'on the spot.'],
  ];
  $address = implode(', ', array_filter([$invite->address, $invite->city, $invite->state, $invite->location]));
  $details = array_filter([
    'Name' => $invite->full_name,
    'Designation' => $invite->position,
    'Organisation' => $invite->organisation,
    'Email' => $invite->email,
    'Phone' => $invite->contactnumber,
    'Address' => $address,
  ]);
@endphp
@section('title', 'You’re registered for HCDC 2027')
@section('preheader', 'Your badge QR code is inside. Show it at accreditation.')
@section('eyebrow', 'Registration confirmed')
@section('heading', 'You’re registered, '.$invite->firstname)
@section('subheading', 'Your place at HCDC 2027 is confirmed. Keep this email: it carries your badge QR code.')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $invite->full_name }},</p>
  <p style="margin:0 0 28px">Thank you for confirming your details. Show the QR code below at the accreditation desk and we’ll print your badge.</p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr><td align="center" style="padding:8px 0 30px">{!! $qr !!}</td></tr>
  </table>

  <p style="margin:0 0 12px;padding-top:24px;border-top:1px solid {{ $rule }};font-size:16px;font-weight:800">Printing your badge</p>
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

  <p style="margin:24px 0 8px;padding-top:24px;border-top:1px solid {{ $rule }};font-size:16px;font-weight:800">Your details</p>
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    @foreach ($details as $label => $value)
      <tr>
        <td width="130" valign="top" style="padding:9px 0;border-bottom:1px solid {{ $rule }};font-family:{!! $sans !!};font-size:14px;color:{{ $muted }}">{{ $label }}</td>
        <td valign="top" style="padding:9px 0;border-bottom:1px solid {{ $rule }};font-family:{!! $sans !!};font-size:14px;font-weight:700;color:{{ $ink }}">{{ $value }}</td>
      </tr>
    @endforeach
  </table>
  <p style="margin:18px 0 0;font-size:13px;color:{{ $muted }}">Something wrong? Contact the organisers and quote your code, <b style="color:{{ $ink }}">{{ $invite->code }}</b>.</p>
@endsection
@section('footnote', 'Your QR code is personal to you. Please don’t share it or forward this email.')
