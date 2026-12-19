{{-- The terms and data protection tickbox shared by the public forms. Validated as `terms` => accepted. --}}
@php $termsId = $termsId ?? 'terms'; @endphp
<label class="plain-consent terms-consent">
  <input type="checkbox" id="{{ $termsId }}" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}@if ($errors->has('terms')) aria-invalid="true" aria-describedby="{{ $termsId }}-error" @endif>
  <span>I agree to the <a href="{{ route('policies') }}#terms" target="_blank" rel="noopener">Terms and Conditions</a> and the <a href="{{ route('policies') }}#data-protection" target="_blank" rel="noopener">Data Protection Policy</a>.</span>
</label>
@error('terms')<p class="field-error" id="{{ $termsId }}-error">{{ $message }}</p>@enderror
