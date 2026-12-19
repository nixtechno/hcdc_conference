@extends('exhibitor.layout', ['active' => 'booth'])

@php $words = \App\Models\StandAllocation::ABOUT_WORDS; @endphp

@section('title', 'Edit booth')

@section('content')
  <form class="app-editor" method="POST" action="{{ route('exhibitor.app.booth.update') }}" enctype="multipart/form-data" novalidate>
    @csrf
    <header class="app-bar is-split">
      <a class="app-back is-plain" href="{{ route('exhibitor.app.booth') }}">Cancel</a>
      <h1>Edit booth</h1>
      <button class="app-pill" type="submit">Save</button>
    </header>

    <div class="app-page">
      @if ($errors->any())
        <div class="app-error-box" role="alert">Check the highlighted fields.</div>
      @endif

      <p class="app-hint">Everything here, including the booth contact, is shown to visitors on the exhibition floor plan on the conference website.</p>
      <div class="app-logo-edit">
        <span class="app-logo" data-logo-preview>
          @if ($a->logo_path)
            <img src="{{ route('exhibitor.app.booth.media', basename($a->logo_path)) }}" alt="Current logo">
          @else
            <span role="img" aria-label="No logo yet">@include('exhibitor.partials.icon', ['name' => 'booth'])</span>
          @endif
        </span>
        <label class="app-linkbtn">
          {{ $a->logo_path ? 'Change logo' : 'Add logo' }}
          <input class="visually-hidden" type="file" name="logo" accept="image/jpeg,image/png,image/webp" data-logo-input>
        </label>
        @error('logo')<p class="app-error">{{ $message }}</p>@enderror
      </div>

      @foreach ([
        ['company', 'Company name', 'text', 'organization', true],
        ['website', 'Website', 'url', 'url', false],
      ] as [$name, $label, $type, $auto, $required])
        <label class="app-field">
          <span>{{ $label }} @if ($required)<b class="req" aria-hidden="true">*</b>@endif</span>
          <input class="app-input @error($name) is-invalid @enderror" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $a->$name) }}" autocomplete="{{ $auto }}" @if ($required) required @endif @if ($type === 'url') inputmode="url" placeholder="www.example.com" @endif>
          @error($name)<small class="app-error">{{ $message }}</small>@enderror
        </label>
      @endforeach

      <label class="app-field">
        <span>About your company</span>
        <textarea class="app-input @error('about') is-invalid @enderror" name="about" rows="5" data-word-limit="{{ $words }}" aria-describedby="about-count">{{ old('about', $a->about) }}</textarea>
        <small class="app-count" id="about-count" data-word-count>Up to {{ $words }} words</small>
        @error('about')<small class="app-error">{{ $message }}</small>@enderror
      </label>

      <h2 class="app-form-head">Contact at the booth</h2>
      @foreach ([
        ['booth_contact_name', 'Contact person', 'text', 'name'],
        ['booth_contact_role', 'Role', 'text', 'organization-title'],
        ['booth_contact_email', 'Email', 'email', 'email'],
        ['booth_contact_phone', 'Phone', 'tel', 'tel'],
      ] as [$name, $label, $type, $auto])
        <label class="app-field">
          <span>{{ $label }}</span>
          <input class="app-input @error($name) is-invalid @enderror" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $a->$name) }}" autocomplete="{{ $auto }}">
          @error($name)<small class="app-error">{{ $message }}</small>@enderror
        </label>
      @endforeach
    </div>
  </form>
@endsection
