@include('errors.page', [
  'code' => 429,
  'kicker' => 'Too many requests',
  'heading' => 'Please slow down a little.',
  'message' => 'You’ve made a lot of requests in a short time. Wait a minute, then try again.',
])
