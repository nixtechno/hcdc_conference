@php
  $pillClass = ['Registered' => 'is-registered', 'Emailed' => 'is-emailed', 'Not sent' => 'is-not-sent'][$invite->status];
  $when = $invite->registered_at ?? $invite->emailed_at;
@endphp
<span class="inv-pill {{ $pillClass }}">{{ $invite->status }}</span>
@if ($when)<div class="inv-muted" style="margin-top:3px">{{ $when->format('j M Y, H:i') }}</div>@endif
