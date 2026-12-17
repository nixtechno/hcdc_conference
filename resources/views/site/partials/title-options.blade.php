{{-- <option>s for a "Title" select. Same values as the backend's speaker and code forms.
     Usage: @include('site.partials.title-options', ['selected' => $value ?? '']) --}}
<option value="">Select</option>
@foreach (['Mr', 'Mrs', 'Ms', 'Dr', 'Professor', 'Engr', 'Hon', 'HE', 'Dame', 'Sir', 'Other'] as $option)
  <option {{ ($selected ?? '') === $option ? 'selected' : '' }}>{{ $option }}</option>
@endforeach
