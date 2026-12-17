{{-- <option>s for a "Country" select (field name "location" in the backend), Nigeria first.
     Usage: @include('site.partials.country-options', ['selected' => $value ?? '']) --}}
<option value="">Select country</option>
@foreach (['Nigeria', 'Angola', 'Benin', 'Cameroon', "Côte d'Ivoire", 'Egypt', 'Equatorial Guinea', 'Gabon', 'Ghana', 'Kenya', 'Morocco', 'Senegal', 'South Africa', 'Togo', 'Brazil', 'Canada', 'China', 'France', 'Germany', 'India', 'Italy', 'Netherlands', 'Norway', 'Saudi Arabia', 'United Arab Emirates', 'United Kingdom', 'United States', 'Other'] as $option)
  <option {{ ($selected ?? '') === $option ? 'selected' : '' }}>{{ $option }}</option>
@endforeach
