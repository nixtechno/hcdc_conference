@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding: 74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
    .va-detail-row { display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding:8px 0; font-size:14px; }
    .va-detail-row:last-child { border-bottom:none; }
    .va-detail-row .label-key { color:#6f7a83; }
    .badge-status { display:inline-block; padding:3px 10px; border-radius:10px; font-size:12px; font-weight:600; }
    .badge-pending { background:#feebc8; color:#c05621; }
    .badge-verified { background:#bee3f8; color:#2b6cb0; }
    .badge-paid { background:#c6f6d5; color:#276749; }
    .badge-active { background:#fed7aa; color:#9c4221; }
    .badge-completed { background:#e9d8fd; color:#553c9a; }
    @media(max-width:768px){ .va-grid-2 { grid-template-columns:1fr; } }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>{{ $delegate->name }}</h2>
                <p class="text-muted">{{ $delegate->email }} &mdash; {{ $delegate->company ?: 'No company' }}</p>
            </div>
            <a href="{{ route('va.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="va-grid-2">
        {{-- Profile --}}
        <div class="panel">
            <div class="panel-header"><h3>Profile</h3></div>
            <div class="panel-content">
                <div class="va-detail-row">
                    <span class="label-key">Status</span>
                    <span class="badge-status badge-{{ $delegate->status }}">{{ ucfirst($delegate->status) }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Verified</span>
                    <span>{{ $delegate->verified ? 'Yes' : 'No' }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Paid</span>
                    <span>{{ $delegate->paid ? 'Yes — ' . optional($delegate->paid_at)->format('d M Y H:i') : 'No' }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Phone</span>
                    <span>{{ $delegate->phone ?: '—' }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Job Title</span>
                    <span>{{ $delegate->job_title ?: '—' }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">QR Code</span>
                    <span><code>{{ $delegate->qr_code ?: '—' }}</code></span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Payment Ref</span>
                    <span>{{ $delegate->payment_reference ?: '—' }}</span>
                </div>
                <div class="va-detail-row">
                    <span class="label-key">Registered</span>
                    <span>{{ $delegate->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="panel">
            <div class="panel-header"><h3>Admin Actions</h3></div>
            <div class="panel-content">
                {{-- Update Status --}}
                <form method="POST" action="{{ route('va.status', $delegate->id) }}" style="margin-bottom:12px;">
                    @csrf
                    <label class="control-label" style="display:block;margin-bottom:6px;">Change Status</label>
                    <div style="display:flex;gap:8px;">
                        <select name="status" class="form-control" style="flex:1;">
                            @foreach($statusOptions as $s)
                                <option value="{{ $s }}" {{ $delegate->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>

                {{-- Manual verify --}}
                @if(!$delegate->verified)
                <form method="POST" action="{{ route('va.verify', $delegate->id) }}" style="margin-bottom:12px;">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-block">
                        <i class="fa fa-check"></i> Mark Email as Verified
                    </button>
                </form>
                @endif

                {{-- Issue certificate --}}
                <form method="POST" action="{{ route('va.issue-certificate', $delegate->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fa fa-certificate"></i> Issue Certificate
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Certificate --}}
    @if($delegate->certificate)
    <div class="panel" style="margin-bottom:16px;">
        <div class="panel-header"><h3><i class="fa fa-certificate"></i> Certificate</h3></div>
        <div class="panel-content">
            <div class="va-grid-2" style="margin-bottom:0;">
                <div class="va-detail-row"><span class="label-key">Credential ID</span><strong>{{ $delegate->certificate->credential_id }}</strong></div>
                <div class="va-detail-row"><span class="label-key">Sessions Attended</span><span>{{ $delegate->certificate->sessions_attended }}</span></div>
                <div class="va-detail-row"><span class="label-key">Issued At</span><span>{{ optional($delegate->certificate->issued_at)->format('d M Y H:i') }}</span></div>
            </div>
        </div>
    </div>
    @endif

    {{-- Attendance --}}
    <div class="panel" style="margin-bottom:16px;">
        <div class="panel-header"><h3><i class="fa fa-clock-o"></i> Session Attendance</h3></div>
        <div class="panel-content">
            <table class="table table-hover" style="margin-bottom:0;">
                <thead><tr><th>Session</th><th>Joined</th><th>Left</th><th>Duration</th></tr></thead>
                <tbody>
                    @forelse($delegate->attendances as $a)
                        <tr>
                            <td>{{ optional($a->session)->title ?: '—' }}</td>
                            <td>{{ optional($a->joined_at)->format('d M Y H:i') }}</td>
                            <td>{{ optional($a->left_at)->format('H:i') ?: 'Active' }}</td>
                            <td>{{ $a->duration_minutes ? $a->duration_minutes . ' min' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No attendance records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Questions --}}
    <div class="panel" style="margin-bottom:16px;">
        <div class="panel-header"><h3><i class="fa fa-question-circle"></i> Questions Asked</h3></div>
        <div class="panel-content">
            <table class="table table-hover" style="margin-bottom:0;">
                <thead><tr><th>Session</th><th>Question</th><th>Upvotes</th><th>Answered</th></tr></thead>
                <tbody>
                    @forelse($delegate->questions as $q)
                        <tr>
                            <td><small>{{ optional($q->session)->title ?: '—' }}</small></td>
                            <td>{{ $q->body }}</td>
                            <td>{{ $q->upvotes }}</td>
                            <td>{{ $q->is_answered ? '✓' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No questions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Audit log --}}
    <div class="panel">
        <div class="panel-header"><h3><i class="fa fa-list-alt"></i> Audit Log</h3></div>
        <div class="panel-content">
            <table class="table table-hover" style="margin-bottom:0;">
                <thead><tr><th>Action</th><th>Details</th><th>By</th><th>When</th></tr></thead>
                <tbody>
                    @forelse($delegate->logs->sortByDesc('created_at') as $log)
                        <tr>
                            <td><code>{{ $log->action }}</code></td>
                            <td><small>{{ $log->details ? json_encode($log->details) : '—' }}</small></td>
                            <td>{{ optional($log->admin)->name ?: 'System' }}</td>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No log entries.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
