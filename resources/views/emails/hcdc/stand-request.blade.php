@extends('emails.hcdc.layout')
@php
  $ink = '#13211c'; $muted = '#55635c'; $rule = '#e2e5df';
  $sans = "'Plus Jakarta Sans',Arial,Helvetica,sans-serif";
  $preferred = $standRequest->preferred_stand;
  $rows = array_filter([
    ['Organisation', $standRequest->company],
    ['Contact person', $standRequest->contact_name],
    ['Phone', $standRequest->phone],
    ['Sector', $standRequest->sector],
    ['Preferred stand', $preferred ? (\App\Support\Exhibition::exists($preferred) ? \App\Support\Exhibition::label($preferred) : $preferred) : 'Not sure yet'],
    ['Requirements', $standRequest->requirements],
  ], fn ($row) => filled($row[1]));
@endphp
@section('title', 'Your HCDC 2027 stand request')
@section('preheader', 'We’ve received your request to exhibit, '.$standRequest->company.'.')
@section('eyebrow', 'Exhibition')
@section('heading', 'Thank you for your stand request')
@section('subheading', 'HCDC 2027 · Abuja Continental Hotel · 6–8 April 2027')
@section('content')
  <p style="margin:0 0 16px">Dear {{ $standRequest->contact_name }},</p>
  <p style="margin:0 0 24px">We’ve received your request to exhibit at the Host Communities Development Conference 2027. The exhibition team will review it and contact you about availability and next steps. When a stand is allocated to you, we’ll email you a claim code for the exhibitor portal.</p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {{ $rule }}">
    @foreach ($rows as [$label, $value])
      <tr>
        <td style="padding:14px 0;border-bottom:1px solid {{ $rule }};font-family:{!! $sans !!}">
          <span style="display:block;font-size:12px;font-weight:800;color:{{ $muted }}">{{ $label }}</span>
          <span style="font-size:15px;font-weight:700;color:{{ $ink }}">{!! nl2br(e($value)) !!}</span>
        </td>
      </tr>
    @endforeach
  </table>

  <p style="margin:24px 0 0;font-size:13px;color:{{ $muted }}">You don’t need to do anything else for now. Please don’t send the request again.</p>
@endsection
@section('footnote', 'You’re receiving this because you requested a stand on the HCDC 2027 website.')
