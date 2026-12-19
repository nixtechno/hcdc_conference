{{-- Shared footer for every public page, the landing page included. --}}
<footer class="site-footer">
  <div class="footer-wrap">
    <div class="footer-main">
      <div class="footer-brand">
        <img src="{{ asset('assets/favicon.svg') }}" alt="">
        <div><strong>Host Communities Development Conference 2027</strong><span>From Promise to Prosperity · Abuja, Nigeria</span></div>
      </div>
      <div class="footer-column">
        <h3>Conference</h3>
        <a href="{{ url('/') }}#about">About the gathering</a>
        <a href="{{ url('/') }}#programme">Programme</a>
        <a href="{{ url('/') }}#speakers">Speakers</a>
        <a href="{{ route('exhibition') }}">Exhibition</a>
        <a href="{{ route('exhibitor.portal') }}">Exhibitor portal</a>
        <a href="{{ url('/') }}#awards">Gala &amp; Awards</a>
        <a href="{{ url('/') }}#partners">Partners</a>
      </div>
      <div class="footer-column">
        <h3>Details</h3>
        <p>6–8 April 2027</p>
        <p>Abuja Continental Hotel</p>
        <a href="https://babrochure.bcommz.com/embed/33eb00bc-43b2-4f86-bf41-4b8fead5d0bb" target="_blank" rel="noopener noreferrer">Draft programme</a>
        <a href="{{ route('registration') }}">Complete registration</a>
        <a href="{{ route('speaker.registration') }}">Speaker registration</a>
        <a href="#main">Back to top</a>
      </div>
      <div class="footer-column footer-contact">
        <h3>Contact</h3>
        <p>No 4, Masuku Close, Durban Street, Ademola Adetokunbo, Abuja, Nigeria</p>
        <p>15 Stratton Street, London W1J 8LQ, United Kingdom</p>
        <a href="mailto:info@brevityanderson.com">info@brevityanderson.com</a>
        <a href="tel:+2348036145143">+234 803 614 5143</a>
        <a href="tel:+442038908574">+44 (0)203 890 8574</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2027 Host Community Development Forum</span>
      <nav class="footer-policies" aria-label="Policies">
        <a href="{{ route('policies') }}#terms">Terms and Conditions</a>
        <a href="{{ route('policies') }}#data-protection">Data Protection</a>
        <a href="{{ route('policies') }}#cookies">Cookie Policy</a>
      </nav>
      <div class="footer-producer">
        <span>Event producers</span>
        <img src="{{ asset('assets/brevity-anderson.png') }}" width="56" height="56" alt="Brevity Anderson" loading="lazy">
      </div>
      <span>Conference details remain subject to confirmation.</span>
    </div>
  </div>
</footer>
