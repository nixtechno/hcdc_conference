@extends('layouts.master')

@section('content')
<style>
    .va-page-shell { padding:74px 24px 36px; }
    .va-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
    .va-table-wrap { width:100%; overflow-x:auto; }
    .credential-id { font-family:monospace; font-size:13px; font-weight:600; color:#4c51bf; }
</style>

<div class="va-page-shell">
    <div class="header">
        <div class="va-page-head">
            <div>
                <h2>Virtual Attendance <strong>Certificates</strong></h2>
                <p class="text-muted">All issued attendance certificates.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="panel">
        <div class="panel-content">
            <div class="va-table-wrap">
                <table class="table table-hover" style="min-width:700px;">
                    <thead>
                        <tr>
                            <th>Credential ID</th>
                            <th>Attendee</th>
                            <th>Event</th>
                            <th>Sessions Attended</th>
                            <th>Issued At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($certificates as $cert)
                            <tr>
                                <td><span class="credential-id">{{ $cert->credential_id }}</span></td>
                                <td>
                                    <strong>{{ $cert->delegate_name }}</strong>
                                    <small class="text-muted" style="display:block;">{{ optional($cert->delegate)->email }}</small>
                                </td>
                                <td>{{ $cert->event_title }}</td>
                                <td>{{ $cert->sessions_attended }}</td>
                                <td>{{ optional($cert->issued_at)->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No certificates issued yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:16px;">{{ $certificates->links() }}</div>
        </div>
    </div>
</div>
@endsection
