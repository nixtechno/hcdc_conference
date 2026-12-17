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
        <a href="{{ url('/') }}#exhibition">Exhibition</a>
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
    </div>
    <div class="footer-bottom"><span>© 2027 Host Community Development Forum</span><span>Conference details remain subject to confirmation.</span></div>
  </div>
</footer>
