@extends('layouts.master')

@section('content')
@include('invites.partials.styles')
@php $editing = $invite->exists; @endphp
<div class="page-content inv">
  <div class="inv-head">
    <div>
      <h2><strong>{{ $editing ? 'Edit invitation' : 'New invitation' }}</strong></h2>
      <p class="inv-sub">
        @if ($editing)
          Code <span class="inv-code">{{ $invite->code }}</span> stays the same. The guest can still correct their details when they register.
        @else
          Enter the guest’s details. A registration code is created when you save; the guest can correct their details when they register.
        @endif
      </p>
    </div>
    <a href="{{ $editing ? route('invites.show', $invite) : route('invites.index') }}">Cancel</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <strong>Please fix the following:</strong>
      <ul style="margin:6px 0 0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ $editing ? route('invites.update', $invite) : route('invites.store') }}" style="max-width:860px">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="inv-group">
      <h4>Pass</h4>
      <div class="row">
        <div class="col-sm-4 form-group">
          <label for="type">Pass type</label>
          <select id="type" name="type" class="form-control form-white" required>
            @foreach (\App\Models\Invite::TYPES as $option)
              <option {{ old('type', $invite->type) === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <div class="inv-group">
      <h4>Guest</h4>
      <div class="row">
        <div class="col-sm-2 form-group">
          <label for="title">Title</label>
          <select id="title" name="title" class="form-control form-white">@include('site.partials.title-options', ['selected' => old('title', $invite->title)])</select>
        </div>
        <div class="col-sm-5 form-group">
          <label for="firstname">First name</label>
          <input id="firstname" name="firstname" value="{{ old('firstname', $invite->firstname) }}" class="form-control form-white" required autofocus>
        </div>
        <div class="col-sm-5 form-group">
          <label for="lastname">Last name</label>
          <input id="lastname" name="lastname" value="{{ old('lastname', $invite->lastname) }}" class="form-control form-white" required>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6 form-group">
          <label for="position">Designation</label>
          <input id="position" name="position" value="{{ old('position', $invite->position) }}" class="form-control form-white">
        </div>
        <div class="col-sm-6 form-group">
          <label for="organisation">Organisation</label>
          <input id="organisation" name="organisation" value="{{ old('organisation', $invite->organisation) }}" class="form-control form-white">
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6 form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $invite->email) }}" class="form-control form-white" required>
        </div>
        <div class="col-sm-6 form-group">
          <label for="contactnumber">Phone</label>
          <input id="contactnumber" name="contactnumber" type="tel" value="{{ old('contactnumber', $invite->contactnumber) }}" class="form-control form-white">
        </div>
      </div>
    </div>

    <div class="inv-group">
      <h4>Address <small class="inv-muted">(printed on the letter)</small></h4>
      <div class="form-group">
        <label for="address">Street address</label>
        <input id="address" name="address" value="{{ old('address', $invite->address) }}" class="form-control form-white">
      </div>
      <div class="row">
        <div class="col-sm-4 form-group">
          <label for="city">City</label>
          <input id="city" name="city" value="{{ old('city', $invite->city) }}" class="form-control form-white">
        </div>
        <div class="col-sm-4 form-group">
          <label for="state">State</label>
          <input id="state" name="state" value="{{ old('state', $invite->state) }}" class="form-control form-white">
        </div>
        <div class="col-sm-4 form-group">
          <label for="location">Country</label>
          <select id="location" name="location" class="form-control form-white">@include('site.partials.country-options', ['selected' => old('location', $invite->location)])</select>
        </div>
      </div>
    </div>

    <div class="inv-group">
      <h4>Internal note <small class="inv-muted">(optional, staff only)</small></h4>
      <div class="form-group">
        <label for="note" class="sr-only">Internal note</label>
        <textarea id="note" name="note" rows="3" class="form-control form-white" placeholder="e.g. Invited by the Chairman’s office">{{ old('note', $invite->note) }}</textarea>
      </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;padding:18px 0 40px;border-top:1px solid #e3e6e1">
      @if ($editing)
        <button type="submit" class="btn btn-primary">Save changes</button>
      @else
        <button type="submit" class="btn btn-primary" name="then" value="email"><i class="fa fa-envelope"></i> Create and email</button>
        <button type="submit" class="btn btn-default" name="then" value="view">Create only</button>
      @endif
    </div>
  </form>
</div>
@endsection
