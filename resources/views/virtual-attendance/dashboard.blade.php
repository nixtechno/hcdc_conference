@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding: 74px 24px 36px; }
    .va-page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .va-page-head h2 { margin-bottom: 4px; }
    .va-stat-grid { display: grid; grid-template-columns: repeat(3, minmax(170px, 1fr)); gap: 12px; margin-bottom: 18px; }
    .va-stat-card { background: #fff; border: 1px solid #e6e9ed; border-left: 4px solid #5a67d8; border-radius: 4px; padding: 16px; min-height: 92px; }
    .va-stat-card strong { display: block; color: #2b2f33; font-size: 28px; line-height: 1; }
    .va-stat-card span { display: block; color: #6f7a83; margin-top: 9px; text-transform: uppercase; font-size: 12px; letter-spacing: .04em; }
    .va-stat-card.paid { border-left-color: #38a169; }
    .va-stat-card.active { border-left-color: #dd6b20; }
    .va-stat-card.completed { border-left-color: #319db5; }
    .va-action-grid { display: grid; grid-template-columns: repeat(6, minmax(130px, 1fr)); gap: 10px; margin-bottom: 18px; }
    .va-action-tile { background: #fff; border: 1px solid #e6e9ed; border-radius: 4px; color: #2b2f33; display: block; padding: 14px; text-align: center; }
    .va-action-tile:hover { text-decoration: none; border-color: #5a67d8; color: #4c51bf; }
    .va-action-tile i { display: block; font-size: 22px; margin-bottom: 8px; }
    .va-table-wrap { width: 100%; overflow-x: auto; }
    .va-table { min-width: 760px; margin-bottom: 0; }
    .va-muted { display: block; color: #7f8a93; font-size: 12px; margin-top: 3px; }
    .badge-status { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
    .badge-pending { background: #feebc8; color: #c05621; }
    .badge-verified { background: #bee3f8; color: #2b6cb0; }
    .badge-paid { background: #c6f6d5; color: #276749; }
    .badge-active { background: #fed7aa; color: #9c4221; }
    .badge-completed { background: #e9d8fd; color: #553c9a; }
    @media (max-width:991px) { .va-page-shell { padding: 68px 18px 30px; } .va-stat-grid { grid-template-columns: repeat(2, 1fr); } .va-action-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width:560px) { .va-page-shell { padding: 64px 12px 24px; } .va-stat-grid, .va-action-grid { grid-template-columns: 1fr; } }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Dashboard</strong></h2>
                <p class="text-muted">Virtual Attendee Management — overview of attendees, sessions, Q&amp;A, polls, and certificates.</p>
            </div>
        </div>
    </div>

    {{-- Attendee stats --}}
    <div class="va-stat-grid">
        <div class="va-stat-card"><strong>{{ $stats['total'] }}</strong><span>Total Attendees</span></div>
        <div class="va-stat-card"><strong>{{ $stats['pending'] }}</strong><span>Pending Verification</span></div>
        <div class="va-stat-card"><strong>{{ $stats['verified'] }}</strong><span>Verified</span></div>
        <div class="va-stat-card paid"><strong>{{ $stats['paid'] }}</strong><span>Paid — Portal Access</span></div>
        <div class="va-stat-card active"><strong>{{ $stats['active'] }}</strong><span>Active Attendees</span></div>
        <div class="va-stat-card completed"><strong>{{ $stats['completed'] }}</strong><span>Completed</span></div>
    </div>

    {{-- Event stats (if event exists) --}}
    @if($event)
    <div class="panel" style="margin-bottom:18px;">
        <div class="panel-header">
            <h3><i class="fa fa-calendar"></i> {{ $event->title }}</h3>
        </div>
        <div class="panel-content">
            <div class="va-stat-grid" style="margin-bottom:0;">
                <div class="va-stat-card" style="border-left-color:#5a67d8;"><strong>{{ $eventStats['sessions'] }}</strong><span>Sessions</span></div>
                <div class="va-stat-card" style="border-left-color:#e53e3e;"><strong>{{ $eventStats['live'] }}</strong><span>Live Now</span></div>
                <div class="va-stat-card" style="border-left-color:#38a169;"><strong>{{ $eventStats['questions'] }}</strong><span>Questions Asked</span></div>
                <div class="va-stat-card" style="border-left-color:#dd6b20;"><strong>{{ $eventStats['certificates'] }}</strong><span>Certificates Issued</span></div>
            </div>
        </div>
    </div>
    @endif

    {{-- Quick actions --}}
    <div class="va-action-grid">
        <a class="va-action-tile" href="{{ route('va.index') }}">
            <i class="fa fa-users"></i> Attendees
        </a>
        <a class="va-action-tile" href="{{ route('va.attendees.add') }}">
            <i class="fa fa-user-plus"></i> Add Attendees
        </a>
        <a class="va-action-tile" href="{{ route('va.sessions') }}">
            <i class="fa fa-video-camera"></i> Sessions
        </a>
        <a class="va-action-tile" href="{{ route('va.questions') }}">
            <i class="fa fa-question-circle"></i> Q&amp;A
        </a>
        <a class="va-action-tile" href="{{ route('va.certificates') }}">
            <i class="fa fa-certificate"></i> Certificates
        </a>
        <a class="va-action-tile" href="{{ route('va.settings') }}">
            <i class="fa fa-cog"></i> Settings
        </a>
    </div>

    {{-- Recent attendees --}}
    <div class="panel">
        <div class="panel-header">
            <h3><i class="fa fa-clock-o"></i> Recent Attendees</h3>
        </div>
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover va-table">
                    <thead>
                        <tr>
                            <th>Attendee</th>
                            <th>Status</th>
                            <th>Paid</th>
                            <th>Registered</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDelegates as $d)
                            <tr>
                                <td>
                                    <strong>{{ $d->name }}</strong>
                                    <span class="va-muted">{{ $d->email }}</span>
                                </td>
                                <td>
                                    <span class="badge-status badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span>
                                </td>
                                <td>
                                    @if($d->paid)
                                        <span class="label label-success">Paid</span>
                                    @else
                                        <span class="label label-default">Unpaid</span>
                                    @endif
                                </td>
                                <td>{{ $d->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('va.show', $d->id) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No attendees yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
