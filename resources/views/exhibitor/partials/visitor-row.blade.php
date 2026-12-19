{{-- One scanned visitor in a list: user icon, name, organisation, a note marker, time. --}}
<a class="app-row" href="{{ route('exhibitor.app.visitor', $scan) }}">
  <span class="app-avatar" aria-hidden="true">@include('exhibitor.partials.icon', ['name' => 'user'])</span>
  <span class="app-row-text">
    <strong>{{ $scan->visitor_name }}</strong>
    <span>{{ optional($scan->profile)->organisation ?: optional($scan->profile)->position }}</span>
  </span>
  <span class="app-row-meta">
    @if ($scan->note)
      <span class="app-note-mark" title="Has a note"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg><span class="visually-hidden">Has a note</span></span>
    @endif
    <time datetime="{{ optional($scan->scanned_at)->toIso8601String() }}">{{ optional($scan->scanned_at)->format(($dayInTime ?? false) && $scan->scanned_at && ! $scan->scanned_at->isToday() ? 'D H:i' : 'H:i') }}</time>
  </span>
</a>
