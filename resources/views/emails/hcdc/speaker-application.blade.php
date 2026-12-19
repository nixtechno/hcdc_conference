@extends('emails.hcdc.layout')
@php
  $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $rows = [
    ['Proposed title', $application->talk_title],
    ['Track', $application->track_name],
    ['Format', $application->format],
  ];
@endphp
@section('title', 'Your HCDC 2027 speaker application')
@section('preheader', 'We’ve received your application: '.$application->talk_title)
@section('eyebrow', 'Speaker application')
@section('heading', 'Thank you for applying to speak')
@section('subheading', 'HCDC 2027 · Abuja Continental Hotel · 6–8 April 2027')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $application->full_name }},</p>
  <p style="margin:0 0 24px">We’ve received your application to speak at the Host Communities Development Conference 2027. The programme committee will review it and contact you at this email address about next steps.</p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {{ $rule }}">
    @foreach ($rows as [$label, $value])
      <tr>
        <td style="padding:14px 0;border-bottom:1px solid {{ $rule }};font-family:{!! $sans !!}">
          <span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">{{ $label }}</span>
          <span style="font-size:15px;font-weight:700;color:{{ $ink }}">{{ $value }}</span>
        </td>
      </tr>
    @endforeach
  </table>

  <p style="margin:24px 0 0;font-size:13px;color:{{ $muted }}">You don’t need to do anything else for now. Please don’t send the application again.</p>
@endsection
@section('footnote', 'You’re receiving this because you applied to speak on the HCDC 2027 website.')
