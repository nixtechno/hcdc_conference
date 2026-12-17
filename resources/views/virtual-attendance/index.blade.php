@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding: 74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-page-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .va-filter-bar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .va-table { min-width:860px; margin-bottom:0; }
    .va-muted { display:block; color:#7f8a93; font-size:12px; margin-top:3px; }
    .badge-status { display:inline-block; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
    .badge-pending { background:#feebc8; color:#c05621; }
    .badge-verified { background:#bee3f8; color:#2b6cb0; }
    .badge-paid { background:#c6f6d5; color:#276749; }
    .badge-active { background:#fed7aa; color:#9c4221; }
    .badge-completed { background:#e9d8fd; color:#553c9a; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Attendees</strong></h2>
                <p class="text-muted">Manage everyone with access to the virtual experience.</p>
            </div>
            <div class="va-page-actions">
                <a href="{{ route('va.attendees.add') }}" class="btn btn-primary">
                    <i class="fa fa-user-plus"></i> Add Attendees
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Status filter tabs --}}
    <ul class="nav nav-tabs" style="margin-bottom:16px;">
        <li class="{{ !request('status') ? 'active' : '' }}">
            <a href="{{ route('va.index') }}">All
                <span class="badge">{{ $statusCounts->sum() }}</span>
            </a>
        </li>
        @foreach($statusOptions as $s)
        <li class="{{ request('status') === $s ? 'active' : '' }}">
            <a href="{{ route('va.index', ['status' => $s]) }}">
                {{ ucfirst($s) }}
                <span class="badge">{{ $statusCounts->get($s, 0) }}</span>
            </a>
        </li>
        @endforeach
    </ul>

    {{-- Search --}}
    <form method="GET" action="{{ route('va.index') }}" class="va-filter-bar">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="q" class="form-control" style="max-width:280px;"
               placeholder="Search name, email, company…" value="{{ request('q') }}">
        <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
        @if(request()->hasAny(['q','status']))
            <a href="{{ route('va.index') }}" class="btn btn-default">Clear</a>
        @endif
    </form>

    <div class="panel">
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover va-table">
                    <thead>
                        <tr>
                            <th>Attendee</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th>Paid</th>
                            <th>QR Code</th>
                            <th>Registered</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($delegates as $d)
                            <tr>
                                <td>
                                    <strong>{{ $d->name }}</strong>
                                    <span class="va-muted">{{ $d->email }}</span>
                                </td>
                                <td>{{ $d->company ?: '—' }}</td>
                                <td>
                                    <span class="badge-status badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span>
                                </td>
                                <td>
                                    @if($d->paid)
                                        <span class="label label-success">Yes</span>
                                    @else
                                        <span class="label label-default">No</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $d->qr_code ?: '—' }}</small>
                                </td>
                                <td>{{ $d->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('va.show', $d->id) }}" class="btn btn-sm btn-info">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No attendees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">
                {{ $delegates->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
