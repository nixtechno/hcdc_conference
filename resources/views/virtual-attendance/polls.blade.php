@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding:74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .badge-active { background:#c6f6d5; color:#276749; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-closed { background:#fed7d7; color:#9b2c2c; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .poll-options { list-style:none; padding:0; margin:0; }
    .poll-options li { font-size:13px; color:#555; line-height:1.6; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Polls</strong></h2>
                <p class="text-muted">Create and manage live polls for each session.</p>
            </div>
            <button class="btn btn-primary" data-toggle="modal" data-target="#createPollModal">
                <i class="fa fa-plus"></i> New Poll
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="panel">
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover" style="min-width:700px;">
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Session</th>
                            <th>Options &amp; Votes</th>
                            <th>Status</th>
                            <th>Ends At</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($polls as $poll)
                            <tr>
                                <td><strong>{{ $poll->question }}</strong></td>
                                <td><small>{{ optional($poll->session)->title ?: '—' }}</small></td>
                                <td>
                                    <ul class="poll-options">
                                        @foreach($poll->options as $opt)
                                            <li>{{ $opt->label }} — <strong>{{ $opt->votes }}</strong></li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td><span class="badge-{{ $poll->status }}">{{ ucfirst($poll->status) }}</span></td>
                                <td>{{ optional($poll->ends_at)->format('d M Y H:i') ?: '—' }}</td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('va.polls.toggle', $poll->id) }}" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $poll->status === 'active' ? 'btn-warning' : 'btn-success' }}">
                                            {{ $poll->status === 'active' ? 'Close' : 'Reopen' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No polls yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">{{ $polls->links() }}</div>
        </div>
    </div>
</div>

{{-- Create Poll Modal --}}
<div class="modal fade" id="createPollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('va.polls.store') }}" id="createPollForm">
                @csrf
                <div class="modal-header"><h4 class="modal-title">New Poll</h4></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Session *</label>
                        <select name="va_session_id" class="form-control" required>
                            <option value="">— Select Session —</option>
                            @foreach($sessions as $s)
                                <option value="{{ $s->id }}">{{ $s->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Question *</label>
                        <textarea name="question" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Ends At</label>
                        <input type="datetime-local" name="ends_at" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Options (one per line, minimum 2) *</label>
                        <div id="poll-options">
                            <input type="text" name="options[]" class="form-control" style="margin-bottom:6px;" placeholder="Option 1" required>
                            <input type="text" name="options[]" class="form-control" style="margin-bottom:6px;" placeholder="Option 2" required>
                        </div>
                        <button type="button" class="btn btn-xs btn-default" id="addOptionBtn">+ Add Option</button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Poll</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('addOptionBtn').addEventListener('click', function() {
    var wrap = document.getElementById('poll-options');
    var count = wrap.querySelectorAll('input').length + 1;
    var inp = document.createElement('input');
    inp.type = 'text'; inp.name = 'options[]'; inp.className = 'form-control';
    inp.style.marginBottom = '6px'; inp.placeholder = 'Option ' + count;
    wrap.appendChild(inp);
});
</script>
@endsection
