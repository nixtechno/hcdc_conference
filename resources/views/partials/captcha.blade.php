{{--
  reCAPTCHA checkbox for a public form (see App\Support\Captcha). Renders nothing when the keys
  aren't set. Place it inside the <form>; the widget adds the g-recaptcha-response field itself.
  site.js renders the widgets (explicit render, so pages with two forms work) and provides
  HCDC.captcha.ok(form) / HCDC.captcha.reset(form) for forms sent with JavaScript.
--}}
@if (\App\Support\Captcha::enabled())
  <div class="field captcha-field">
    <div class="g-recaptcha" data-sitekey="{{ config('captcha.sitekey') }}"></div>
    @error('g-recaptcha-response')<p class="field-error">{{ $message }}</p>@enderror
  </div>
  @once
    @push('scripts')
      <script src="https://www.google.com/recaptcha/api.js?onload=hcdcCaptchaReady&render=explicit&hl=en-GB" async defer></script>
    @endpush
  @endonce
@endif
