{{-- Cookie notice shown until the visitor chooses (site.js stores the choice in localStorage). --}}
<div class="cookie-banner" role="region" aria-label="Cookie notice" data-cookie-banner hidden>
  <div class="cookie-banner-inner">
    <div class="cookie-banner-text">
      <strong>We use cookies</strong>
      <p>Essential cookies keep our forms secure and the exhibitor portal signed in. We don’t use advertising cookies. <a href="{{ route('policies') }}#cookies">Cookie policy</a></p>
    </div>
    <div class="cookie-banner-actions">
      <button class="button-gold" type="button" data-cookie-choice="accepted">Accept all</button>
      <button class="cookie-banner-secondary" type="button" data-cookie-choice="essential">Essential only</button>
    </div>
  </div>
</div>
