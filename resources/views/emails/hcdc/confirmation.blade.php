@extends('emails.hcdc.layout')
@php
  $green = '#0d3f33'; $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $steps = [
    ['Bring the attached QR code', 'printed, or open the PDF on your phone.'],
    ['Go to the accreditation desk', 'at the Abuja Continental Hotel from Tuesday 6 April.'],
    ['We scan it and print your badge', 'on the spot.'],
  ];
  $fullName = trim(implode(' ', array_filter([$person->title, $person->firstname, $person->lastname])));
  $address = implode(', ', array_filter([$person->address, $person->city, $person->state, $person->location]));
  $details = array_filter([
    'Name' => $fullName,
    'Pass' => ucfirst((string) $person->type),
    'Designation' => $person->position,
    'Organisation' => $person->organisation,
    'Email' => $person->email,
    'Phone' => $person->contactnumber,
    'Address' => $address,
  ]);
@endphp
@section('title', 'You’re registered for HCDC 2027')
@section('preheader', 'Your badge QR code is attached as a PDF. Show it at accreditation.')
@section('eyebrow', 'Registration confirmed')
@section('heading', 'You’re registered, '.$person->firstname)
@section('subheading', 'Your place at HCDC 2027 is confirmed. Keep this email: your badge QR code is attached.')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $fullName }},</p>
  <p style="margin:0 0 20px">Thank you for confirming your details. Please find attached your badge QR code. Show it at the accreditation desk and we’ll print your badge.</p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 28px">
    <tr>
      <td style="padding:14px 16px;border:1px solid {{ $rule }};border-radius:12px;font-family:{!! $sans !!};font-size:14px;color:{{ $ink }}">
        <b>Attached:</b> {{ $attachmentName }}<br>
        <span style="color:{{ $muted }}">Your badge code is <b style="font-family:'Courier New',monospace;color:{{ $green }};letter-spacing:2px">{{ $person->tracking_code }}</b></span>
      </td>
    </tr>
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
  <p style="margin:18px 0 0;font-size:13px;color:{{ $muted }}">Something wrong? Contact the organisers and quote your code, <b style="color:{{ $ink }}">{{ $person->tracking_code }}</b>.</p>
@endsection
@section('footnote', 'Your QR code is personal to you. Please don’t share it or forward this email.')
