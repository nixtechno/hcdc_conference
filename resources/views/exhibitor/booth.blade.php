@extends('exhibitor.layout', ['active' => 'booth'])

{{-- Booth profile (design: Exhibitor portal → 8 · Booth profile). The first photo is the cover. --}}
@php
  $photos = $a->photos ?: [];
  $media = fn ($path) => route('exhibitor.app.booth.media', basename($path));
  $max = \App\Models\StandAllocation::MAX_PHOTOS;
  $hasContact = $a->booth_contact_name || $a->booth_contact_email || $a->booth_contact_phone;
@endphp

@section('title', 'Booth')
@section('body_class', 'is-tinted')

@section('content')
  <header class="app-bar is-titled">
    <span></span>
    <h1>Booth profile</h1>
    <a class="app-bar-action" href="{{ route('exhibitor.app.booth.edit') }}">@include('exhibitor.partials.icon', ['name' => 'pencil'])Edit</a>
  </header>

  <div class="app-page booth">
    <div class="booth-cover">
      @if ($photos)
        <img src="{{ $media($photos[0]) }}" alt="{{ $a->company }} booth">
      @else
        <span class="booth-cover-empty" role="img" aria-label="No cover photo yet">@include('exhibitor.partials.icon', ['name' => 'photo'])</span>
      @endif
    </div>

    <div class="booth-id">
      <span class="booth-logo">
        @if ($a->logo_path)
          <img src="{{ $media($a->logo_path) }}" alt="{{ $a->company }} logo">
        @else
          <span role="img" aria-label="No logo yet">@include('exhibitor.partials.icon', ['name' => 'booth'])</span>
        @endif
      </span>
      <span class="booth-pill">Booth {{ $a->stand }}</span>
    </div>

    <h2 class="booth-name">{{ $a->company }}</h2>
    @if ($a->website)
      <a class="booth-site" href="{{ $a->website }}" rel="noopener" target="_blank">@include('exhibitor.partials.icon', ['name' => 'globe']){{ preg_replace('#^https?://(www\.)?#i', '', rtrim($a->website, '/')) }}</a>
    @endif
    @if ($a->about)
      <p class="booth-about">{{ $a->about }}</p>
    @else
      <p class="booth-about is-empty">Tell visitors what you do in up to {{ \App\Models\StandAllocation::ABOUT_WORDS }} words. <a href="{{ route('exhibitor.app.booth.edit') }}">Add it</a></p>
    @endif

    <div class="app-section-head"><h2>Booth photos</h2><span class="app-muted">{{ count($photos) }} of {{ $max }}</span></div>
    @error('photo')<p class="app-error" role="alert">{{ $message }}</p>@enderror
    <div class="app-photos">
      @foreach ($photos as $i => $path)
        <figure class="app-photo">
          <img src="{{ $media($path) }}" alt="Booth photo {{ $i + 1 }}" loading="lazy">
          @if ($i === 0)<figcaption>Cover</figcaption>@endif
          <form method="POST" action="{{ route('exhibitor.app.booth.photos.destroy', $i) }}" data-confirm="Remove this photo?">
            @csrf @method('DELETE')
            <button type="submit" aria-label="Remove photo {{ $i + 1 }}">@include('exhibitor.partials.icon', ['name' => 'x'])</button>
          </form>
        </figure>
      @endforeach
      @if (count($photos) < $max)
        <form class="app-photo is-add" method="POST" action="{{ route('exhibitor.app.booth.photos.store') }}" enctype="multipart/form-data" data-photo-form>
          @csrf
          <label>
            @include('exhibitor.partials.icon', ['name' => 'plus'])
            <span>Add photo</span>
            <input class="visually-hidden" type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-autosubmit>
          </label>
        </form>
      @endif
    </div>
    @unless ($photos)<p class="app-hint">Your first photo becomes the cover.</p>@endunless

    <div class="app-section-head"><h2>Contact at the booth</h2></div>
    @if ($hasContact)
      <div class="app-list booth-contact">
        @if ($a->booth_contact_name)
          <div class="app-row">
            <span class="app-avatar is-small">@include('exhibitor.partials.icon', ['name' => 'user'])</span>
            <span class="app-row-text"><strong>{{ $a->booth_contact_name }}</strong>@if ($a->booth_contact_role)<span>{{ $a->booth_contact_role }}</span>@endif</span>
          </div>
        @endif
        @if ($a->booth_contact_email)
          <a class="app-row" href="mailto:{{ $a->booth_contact_email }}"><span class="booth-contact-icon">@include('exhibitor.partials.icon', ['name' => 'envelope'])</span><span class="app-row-text"><strong>{{ $a->booth_contact_email }}</strong></span></a>
        @endif
        @if ($a->booth_contact_phone)
          <a class="app-row" href="tel:{{ preg_replace('/[^0-9+]/', '', $a->booth_contact_phone) }}"><span class="booth-contact-icon">@include('exhibitor.partials.icon', ['name' => 'phone'])</span><span class="app-row-text"><strong>{{ $a->booth_contact_phone }}</strong></span></a>
        @endif
      </div>
    @else
      <p class="booth-about is-empty">Who should visitors ask for? <a href="{{ route('exhibitor.app.booth.edit') }}">Add a contact</a></p>
    @endif
  </div>
@endsection
