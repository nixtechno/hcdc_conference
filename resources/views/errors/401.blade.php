@include('errors.page', [
  'code' => 401,
  'kicker' => 'Sign-in required',
  'heading' => 'You need to sign in first.',
  'message' => 'This page is only available to signed-in users. Sign in, then try again.',
])
