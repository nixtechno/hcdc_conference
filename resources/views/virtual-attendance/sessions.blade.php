@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding:74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .badge-upcoming { background:#bee3f8; color:#2b6cb0; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-live { background:#c6f6d5; color:#276749; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-ended { background:#fed7d7; color:#9b2c2c; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Sessions</strong></h2>
                <p class="text-muted">Manage event sessions, speakers, and live stream links.</p>
            </div>
            <button class="btn btn-primary" data-toggle="modal" data-target="#createSessionModal">
                <i class="fa fa-plus"></i> New Session
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="panel">
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover" style="min-width:800px;">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Speaker</th>
                            <th>Date &amp; Time</th>
                            <th>Track</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $s)
                            <tr>
                                <td>
                                    <strong>{{ $s->title }}</strong>
                                    <small class="text-muted" style="display:block;">{{ optional($s->event)->title }}</small>
                                </td>
                                <td>
                                    {{ $s->speaker ?: '—' }}
                                    <small class="text-muted" style="display:block;">{{ $s->speaker_title }}</small>
                                </td>
                                <td>
                                    <small>{{ optional($s->date)->format('d M Y') }}<br>{{ $s->start_time }}–{{ $s->end_time }}</small>
                                </td>
                                <td>{{ $s->track ?: '—' }}</td>
                                <td><span class="badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td>
                                <td class="text-right">
                                    <button class="btn btn-sm btn-default"
                                        data-toggle="modal"
                                        data-target="#editSessionModal"
                                        data-id="{{ $s->id }}"
                                        data-title="{{ $s->title }}"
                                        data-speaker="{{ $s->speaker }}"
                                        data-speaker_title="{{ $s->speaker_title }}"
                                        data-description="{{ $s->description }}"
                                        data-youtube_id="{{ $s->youtube_id }}"
                                        data-date="{{ optional($s->date)->format('Y-m-d') }}"
                                        data-start_time="{{ $s->start_time }}"
                                        data-end_time="{{ $s->end_time }}"
                                        data-status="{{ $s->status }}"
                                        data-track="{{ $s->track }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No sessions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">{{ $sessions->links() }}</div>
        </div>
    </div>
</div>

{{-- Create Session Modal --}}
<div class="modal fade" id="createSessionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('va.sessions.store') }}">
                @csrf
                <div class="modal-header"><h4 class="modal-title">New Session</h4></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Event *</label>
                        <select name="va_event_id" class="form-control" required>
                            <option value="">— Select Event —</option>
                            @foreach($events as $ev)
                                <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    @include('virtual-attendance.partials.session-form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Session Modal --}}
<div class="modal fade" id="editSessionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="" id="editSessionForm">
                @csrf
                <div class="modal-header"><h4 class="modal-title">Edit Session</h4></div>
                <div class="modal-body">
                    @include('virtual-attendance.partials.session-form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#editSessionModal').on('show.bs.modal', function(e) {
    var btn = $(e.relatedTarget);
    var form = $('#editSessionForm');
    form.attr('action', '/virtual-attendance/sessions/' + btn.data('id'));
    form.find('[name=title]').val(btn.data('title'));
    form.find('[name=speaker]').val(btn.data('speaker'));
    form.find('[name=speaker_title]').val(btn.data('speaker_title'));
    form.find('[name=description]').val(btn.data('description'));
    form.find('[name=youtube_id]').val(btn.data('youtube_id'));
    form.find('[name=date]').val(btn.data('date'));
    form.find('[name=start_time]').val(btn.data('start_time'));
    form.find('[name=end_time]').val(btn.data('end_time'));
    form.find('[name=status]').val(btn.data('status'));
    form.find('[name=track]').val(btn.data('track'));
});
</script>
@endsection
