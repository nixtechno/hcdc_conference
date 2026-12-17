@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }

    $priorityOptions = ['VVIP', 'VIP', 'Delegate'];

    $statusClass = function ($status) {
        if (in_array($status, ['Completed', 'Guest Departed'])) {
            return 'label-success';
        }

        if (in_array($status, ['Registered', 'Pending Hotel Booking', 'Pending Concierge Intake'])) {
            return 'label-warning';
        }

        if (in_array($status, ['In Transit', 'Ready for Protocol Assignment', 'Protocol Assigned'])) {
            return 'label-info';
        }

        return 'label-primary';
    };

    $priorityClass = function ($priority) {
        if ($priority === 'VVIP') {
            return 'label-danger';
        }

        if ($priority === 'VIP') {
            return 'label-primary';
        }

        return 'label-default';
    };
@endphp

<style>
    .vip-workflow-page {
        padding: 74px 24px 36px;
    }

    .vip-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .vip-toolbar h2 {
        margin-bottom: 4px;
    }

    .vip-toolbar-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .vip-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(160px, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .vip-summary-card {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-left: 4px solid #319db5;
        border-radius: 4px;
        padding: 14px 16px;
        min-height: 86px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .03);
    }

    .vip-summary-card strong {
        display: block;
        color: #2b2f33;
        font-size: 26px;
        line-height: 1;
    }

    .vip-summary-card span {
        color: #6b737b;
        display: block;
        margin-top: 8px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .vip-filter-panel {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 4px;
        padding: 16px;
        margin-bottom: 18px;
    }

    .vip-filter-panel .form-group {
        margin-bottom: 0;
    }

    .vip-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .vip-table {
        min-width: 900px;
        margin-bottom: 0;
    }

    .vip-table > tbody > tr > td {
        vertical-align: middle;
    }

    .vip-guest-name {
        font-weight: 700;
        color: #2b2f33;
    }

    .vip-muted {
        display: block;
        color: #7f8a93;
        font-size: 12px;
        margin-top: 3px;
    }

    .vip-empty-state {
        text-align: center;
        padding: 42px 20px;
        color: #69737c;
    }

    .vip-empty-state i {
        display: block;
        font-size: 32px;
        margin-bottom: 12px;
        color: #a7b1ba;
    }

    .vip-header-icon { height: 20px; width: 20px; margin-right: 8px; vertical-align: text-bottom; object-fit: contain; }
    .vip-btn-icon { height: 14px; width: 14px; margin-right: 4px; vertical-align: middle; object-fit: contain; }

    @media (max-width: 991px) {
        .vip-workflow-page {
            padding: 68px 18px 30px;
        }

        .vip-summary-grid {
            grid-template-columns: repeat(2, minmax(150px, 1fr));
        }
    }

    @media (max-width: 640px) {
        .vip-workflow-page {
            padding: 64px 12px 24px;
        }

        .vip-summary-grid {
            grid-template-columns: 1fr;
        }

        .vip-toolbar {
            align-items: flex-start;
        }

        .vip-filter-panel .form-group {
            margin-bottom: 12px;
        }
    }
</style>

<div class="vip-workflow-page">
    <div class="header">
        <div class="vip-toolbar">
            <div>
                <h2>VIP Protocol <strong>Workflow</strong></h2>
                <p class="text-muted">Track guest approvals, accommodation, flight intake, protocol assignment, and movement status.</p>
            </div>
            <div class="vip-toolbar-actions">
                <a href="{{ route('vip.dashboard') }}" class="btn btn-default">
                    <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/arrow.png') }}" class="vip-btn-icon" style="transform: rotate(180deg)"> Back to VIP Dashboard
                </a>
                <div class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li><a href="{{ url('dashboard') }}">Dashboard</a></li>
                        <li class="active">VIP Workflow</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="vip-summary-grid">
        <div class="vip-summary-card">
            <strong>{{ $workflows->total() }}</strong>
            <span>Visible guests</span>
        </div>
        <div class="vip-summary-card">
            <strong>{{ $statusCounts->get('Registered', 0) }}</strong>
            <span>Awaiting approval</span>
        </div>
        <div class="vip-summary-card">
            <strong>{{ $statusCounts->get('Ready for Protocol Assignment', 0) }}</strong>
            <span>Ready for protocol</span>
        </div>
        <div class="vip-summary-card">
            <strong>{{ $statusCounts->get('In Transit', 0) }}</strong>
            <span>Currently in transit</span>
        </div>
    </div>

    <form class="vip-filter-panel" method="GET" action="{{ route('vip.index') }}">
        <div class="row">
            <div class="col-md-4 col-sm-12">
                <div class="form-group">
                    <label for="vip-q">Search guest</label>
                    <input id="vip-q" type="search" name="q" class="form-control" value="{{ request('q') }}" placeholder="Name, organisation, email, phone">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="form-group">
                    <label for="vip-status">Status</label>
                    <select id="vip-status" name="status" class="form-control">
                        <option value="">All statuses</option>
                        @foreach($statusOptions as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-6">
                <div class="form-group">
                    <label for="vip-priority">Priority</label>
                    <select id="vip-priority" name="priority" class="form-control">
                        <option value="">All priorities</option>
                        @foreach($priorityOptions as $priority)
                            <option value="{{ $priority }}" {{ request('priority') === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-12">
                <label class="hidden-xs">&nbsp;</label>
                <div class="btn-group btn-block">
                    <button type="submit" class="btn btn-primary" style="width: 65%"><img src="{{ asset('assets/images/various/icon-search-gray.png') }}" class="vip-btn-icon" style="filter: brightness(0) invert(1)"> Apply</button>
                    <a href="{{ route('vip.index') }}" class="btn btn-default" style="width: 35%">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="panel">
        <div class="panel-header">
            <h3><img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/address-book.png') }}" class="vip-header-icon"> <span>Guest List & Status</span></h3>
        </div>
        <div class="panel-content">
            <div class="vip-table-wrap">
                <table class="table table-hover vip-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Organisation</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Travel</th>
                            <th>Accommodation</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workflows as $workflow)
                            @php
                                $profile = $workflow->profile;
                            @endphp
                            <tr>
                                <td>
                                    <span class="vip-guest-name">{{ trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'Unassigned profile' }}</span>
                                    <span class="vip-muted">{{ $profile->email ?? 'No email captured' }}</span>
                                </td>
                                <td>{{ $profile->organisation ?? 'Not provided' }}</td>
                                <td><span class="label {{ $statusClass($workflow->status) }}">{{ $workflow->status }}</span></td>
                                <td>
                                    @if($workflow->priority_level)
                                        <span class="label {{ $priorityClass($workflow->priority_level) }}">{{ $workflow->priority_level }}</span>
                                    @else
                                        <span class="label label-default">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($workflow->flightDetails)
                                        {{ $workflow->flightDetails->airline }} {{ $workflow->flightDetails->flight_number }}
                                        <span class="vip-muted">{{ optional($workflow->flightDetails->arrival_time)->format('M d, H:i') }}</span>
                                    @else
                                        <span class="text-muted">Not captured</span>
                                    @endif
                                </td>
                                <td>
                                    @if($workflow->hotelBooking)
                                        {{ $workflow->hotelBooking->hotel_name }}
                                        <span class="vip-muted">{{ $workflow->hotelBooking->room_details ?: 'Room pending' }}</span>
                                    @else
                                        <span class="text-muted">Not reserved</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('vip.show', $workflow->id) }}" class="btn btn-sm btn-info">
                                        <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/application-image.png') }}" class="vip-btn-icon" style="filter: brightness(0) invert(1)"> Manage
                                    </a>
                                </td>
                            </tr>
@empty
                            <tr>
                                <td colspan="7">
                                    <div class="vip-empty-state">
                                        <img src="{{ asset('assets/images/various/icon-search-gray.png') }}" style="height: 48px; opacity: 0.3; margin-bottom: 12px;">
                                        <br>
                                        No VIP workflow records match the current filters.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-right">
                {{ $workflows->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
