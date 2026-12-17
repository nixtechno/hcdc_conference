@include('errors.page', [
  'code' => 403,
  'kicker' => 'Access denied',
  'heading' => 'You don’t have access to this page.',
  'message' => 'Your account isn’t allowed to view this page. If you think that’s a mistake, contact the organisers.',
])
