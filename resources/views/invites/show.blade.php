@extends('layouts.master')

@section('content')
@include('invites.partials.styles')
@php
  $address = implode(', ', array_filter([$invite->address, $invite->city, $invite->state, $invite->location]));
  $details = [
    'Pass type' => $invite->type,
    'Designation' => $invite->position,
    'Organisation' => $invite->organisation,
    'Email' => $invite->email,
    'Phone' => $invite->contactnumber,
    'Address' => $address,
    'Note' => $invite->note,
  ];
@endphp
<div class="page-content inv">
  <p style="margin:0 0 10px"><a href="{{ route('invites.index') }}"><i class="fa fa-angle-left"></i> All invitations</a></p>
  <div class="inv-head">
    <div>
      <h2><strong>{{ $invite->full_name }}</strong></h2>
      <p class="inv-sub">{{ $invite->type }} invitation · created {{ $invite->created_at->format('j M Y') }}@if ($invite->creator) by {{ $invite->creator->name }}@endif</p>
    </div>
  </div>

  @include('invites.partials.flash')

  <div class="row">
    <div class="col-lg-4">
      <p class="inv-muted" style="margin:0;font-weight:700">Registration code</p>
      <p class="inv-code inv-bigcode">{{ $invite->code }}</p>
      @include('invites.partials.status')

      <div class="inv-stack" style="margin:22px 0">
        <a href="{{ route('invites.letter', $invite) }}?print=1" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Print letter</a>
        @unless ($invite->is_registered)
          <form method="POST" action="{{ route('invites.send', $invite) }}">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fa fa-envelope"></i> {{ $invite->emailed_at ? 'Resend email' : 'Email invitation' }}</button>
          </form>
          <a href="{{ route('invites.edit', $invite) }}" class="btn btn-default"><i class="fa fa-pencil"></i> Edit details</a>
        @endunless
      </div>

      <p class="inv-muted">
        @if ($invite->email_count) Emailed {{ $invite->email_count }} {{ \Illuminate\Support\Str::plural('time', $invite->email_count) }}, last on {{ $invite->emailed_at->format('j M Y, H:i') }}.<br>@endif
        @if ($invite->printed_at) Letter last opened for printing {{ $invite->printed_at->format('j M Y, H:i') }}.<br>@endif
        @if ($invite->is_registered) Registered {{ $invite->registered_at->format('j M Y, H:i') }}@if ($invite->profile_id) (profile #{{ $invite->profile_id }})@endif. The QR code holds this registration code.@endif
      </p>

      <div class="inv-group" style="margin-top:20px">
        <h4>{{ $invite->is_registered ? 'Registered details' : 'Details on the invitation' }}</h4>
        <dl class="inv-dl">
          @foreach ($details as $label => $value)
            @if ($value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endif
          @endforeach
        </dl>
      </div>

      @unless ($invite->is_registered)
        <form method="POST" action="{{ route('invites.destroy', $invite) }}" onsubmit="return confirm('Delete this invitation? Its code will stop working.')" style="margin-top:24px">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-link" style="color:#a2401b;padding:0">Delete invitation</button>
        </form>
      @endunless
    </div>
    <div class="col-lg-8">
      <h4 style="margin-top:0">Email preview</h4>
      <iframe class="inv-frame" src="{{ route('invites.preview', $invite) }}" title="Invitation email preview" loading="lazy"></iframe>
    </div>
  </div>
</div>
@endsection
