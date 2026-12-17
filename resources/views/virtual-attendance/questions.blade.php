@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding:74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-filter-bar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .answered { color:#276749; font-weight:600; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Q&amp;A</strong></h2>
                <p class="text-muted">Moderate attendee questions across all sessions.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('va.questions') }}" class="va-filter-bar">
        <select name="session_id" class="form-control" style="max-width:280px;">
            <option value="">All Sessions</option>
            @foreach($sessions as $s)
                <option value="{{ $s->id }}" {{ request('session_id') == $s->id ? 'selected' : '' }}>{{ $s->title }}</option>
            @endforeach
        </select>
        <label class="checkbox-inline" style="margin-top:8px;">
            <input type="checkbox" name="unanswered" value="1" {{ request('unanswered') ? 'checked' : '' }}> Unanswered only
        </label>
        <button type="submit" class="btn btn-default"><i class="fa fa-filter"></i> Filter</button>
        <a href="{{ route('va.questions') }}" class="btn btn-default">Clear</a>
    </form>

    <div class="panel">
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover" style="min-width:700px;">
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Attendee</th>
                            <th>Session</th>
                            <th>Upvotes</th>
                            <th>Answered</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questions as $q)
                            <tr>
                                <td>{{ $q->body }}</td>
                                <td>{{ $q->delegate_name }}</td>
                                <td><small>{{ optional($q->session)->title ?: '—' }}</small></td>
                                <td><strong>{{ $q->upvotes }}</strong></td>
                                <td>
                                    @if($q->is_answered)
                                        <span class="answered">✓ Yes</span>
                                    @else
                                        <span class="text-muted">No</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('va.questions.answer', $q->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $q->is_answered ? 'btn-default' : 'btn-success' }}">
                                            {{ $q->is_answered ? 'Unmark' : 'Mark Answered' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No questions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">{{ $questions->links() }}</div>
        </div>
    </div>
</div>
@endsection
