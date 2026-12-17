@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding:74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .badge-draft { background:#e2e8f0; color:#4a5568; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-upcoming { background:#bee3f8; color:#2b6cb0; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-live { background:#c6f6d5; color:#276749; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-ended { background:#fed7d7; color:#9b2c2c; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Events</strong></h2>
                <p class="text-muted">Manage virtual events for the Virtual Attendance app.</p>
            </div>
            <button class="btn btn-primary" data-toggle="modal" data-target="#createEventModal">
                <i class="fa fa-plus"></i> New Event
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
                            <th>Title</th>
                            <th>Status</th>
                            <th>Dates</th>
                            <th>Sessions</th>
                            <th>Attendees</th>
                            <th>Ticket Price</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>
                                    <strong>{{ $event->title }}</strong>
                                    <small class="text-muted" style="display:block;">{{ $event->organizer }}</small>
                                </td>
                                <td><span class="badge-{{ $event->status }}">{{ ucfirst($event->status) }}</span></td>
                                <td>
                                    <small>{{ optional($event->start_date)->format('d M Y') }} — {{ optional($event->end_date)->format('d M Y') }}</small>
                                </td>
                                <td>{{ $event->sessions_count }}</td>
                                <td>{{ $event->delegates_count }}</td>
                                <td>{{ $event->currency }} {{ number_format($event->ticket_price, 0) }}</td>
                                <td class="text-right">
                                    <button class="btn btn-sm btn-default"
                                        data-toggle="modal"
                                        data-target="#editEventModal"
                                        data-id="{{ $event->id }}"
                                        data-title="{{ $event->title }}"
                                        data-tagline="{{ $event->tagline }}"
                                        data-description="{{ $event->description }}"
                                        data-cover_image="{{ $event->cover_image }}"
                                        data-start_date="{{ optional($event->start_date)->format('Y-m-d') }}"
                                        data-end_date="{{ optional($event->end_date)->format('Y-m-d') }}"
                                        data-status="{{ $event->status }}"
                                        data-location="{{ $event->location }}"
                                        data-organizer="{{ $event->organizer }}"
                                        data-ticket_price="{{ $event->ticket_price }}"
                                        data-currency="{{ $event->currency }}"
                                        data-tags="{{ implode(', ', $event->tags ?? []) }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No events yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">{{ $events->links() }}</div>
        </div>
    </div>
</div>

{{-- Create Event Modal --}}
<div class="modal fade" id="createEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('va.events.store') }}">
                @csrf
                <div class="modal-header"><h4 class="modal-title">New Event</h4></div>
                <div class="modal-body">
                    @include('virtual-attendance.partials.event-form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Event Modal --}}
<div class="modal fade" id="editEventModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="" id="editEventForm">
                @csrf
                <div class="modal-header"><h4 class="modal-title">Edit Event</h4></div>
                <div class="modal-body">
                    @include('virtual-attendance.partials.event-form')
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
$('#editEventModal').on('show.bs.modal', function(e) {
    var btn = $(e.relatedTarget);
    var form = $('#editEventForm');
    form.attr('action', '/virtual-attendance/events/' + btn.data('id'));
    form.find('[name=title]').val(btn.data('title'));
    form.find('[name=tagline]').val(btn.data('tagline'));
    form.find('[name=description]').val(btn.data('description'));
    form.find('[name=cover_image]').val(btn.data('cover_image'));
    form.find('[name=start_date]').val(btn.data('start_date'));
    form.find('[name=end_date]').val(btn.data('end_date'));
    form.find('[name=status]').val(btn.data('status'));
    form.find('[name=location]').val(btn.data('location'));
    form.find('[name=organizer]').val(btn.data('organizer'));
    form.find('[name=ticket_price]').val(btn.data('ticket_price'));
    form.find('[name=currency]').val(btn.data('currency'));
    form.find('[name=tags]').val(btn.data('tags'));
});
</script>
@endsection
