@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }

    $profile = $workflow->profile;
    $hotel = $workflow->hotelBooking;
    $flight = $workflow->flightDetails;
    $latestProtocol = $workflow->protocolAssignments->last();
    $guestName = trim(($profile->title ? $profile->title . ' ' : '') . ($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'VIP Guest';
    $currentStatusIndex = array_search($workflow->status, $statusOptions);
    $currentStatusIndex = $currentStatusIndex === false ? 0 : $currentStatusIndex;
    $progressPercent = count($statusOptions) > 1 ? round(($currentStatusIndex / (count($statusOptions) - 1)) * 100) : 0;
    $readiness = [
        ['label' => 'Guest profile', 'ready' => (bool) $profile, 'icon' => 'fa-user'],
        ['label' => 'Priority set', 'ready' => (bool) $workflow->priority_level, 'icon' => 'fa-star'],
        ['label' => 'Hotel reserved', 'ready' => (bool) $hotel, 'icon' => 'fa-hotel'],
        ['label' => 'Flight captured', 'ready' => (bool) $flight, 'icon' => 'fa-plane'],
        ['label' => 'Concierge assigned', 'ready' => (bool) $workflow->concierge, 'icon' => 'fa-bell'],
        ['label' => 'Protocol assigned', 'ready' => (bool) $latestProtocol, 'icon' => 'fa-car'],
    ];
    $readyCount = collect($readiness)->where('ready', true)->count();

    $statusClass = function ($status) {
        if (in_array($status, ['Completed', 'Guest Departed'])) return 'label-success';
        if (in_array($status, ['Registered', 'Pending Hotel Booking', 'Pending Concierge Intake'])) return 'label-warning';
        if (in_array($status, ['In Transit', 'Ready for Protocol Assignment', 'Protocol Assigned'])) return 'label-info';
        return 'label-primary';
    };

    $detail = function ($value, $fallback = 'Not provided') {
        return filled($value) ? $value : $fallback;
    };
@endphp

<style>
    .vip-detail-page { padding: 74px 24px 36px; }
    .vip-hero {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .035);
    }
    .vip-hero-top,
    .vip-section-head,
    .vip-action-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .vip-identity { display: flex; gap: 14px; align-items: flex-start; min-width: 260px; }
    .vip-avatar {
        width: 58px;
        height: 58px;
        border-radius: 6px;
        background: #27313b;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        flex: 0 0 auto;
    }
    .vip-title { margin: 0 0 5px; font-size: 26px; line-height: 1.2; }
    .vip-subtitle { margin: 0; color: #687782; }
    .vip-hero-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
    .vip-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
    .vip-hero-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(140px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }
    .vip-metric {
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 13px 14px;
        background: #fbfcfd;
        min-height: 84px;
    }
    .vip-metric i { color: #319db5; margin-right: 5px; }
    .vip-metric span { display: block; color: #7d8790; font-size: 12px; margin-bottom: 5px; }
    .vip-metric strong { display: block; color: #2b2f33; font-size: 14px; line-height: 1.35; overflow-wrap: anywhere; }
    .vip-progress-wrap { margin-top: 18px; }
    .vip-progress-meta { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 8px; color: #687782; }
    .vip-progress { height: 9px; background: #edf1f4; border-radius: 20px; overflow: hidden; margin-bottom: 14px; }
    .vip-progress-bar { height: 100%; background: #319db5; border-radius: 20px; }
    .vip-stage-list { display: grid; grid-template-columns: repeat(4, minmax(130px, 1fr)); gap: 8px; }
    .vip-stage {
        border: 1px solid #e6e9ed;
        border-radius: 5px;
        padding: 10px;
        color: #687782;
        background: #fafbfc;
        font-size: 12px;
        min-height: 50px;
    }
    .vip-stage i { margin-right: 5px; }
    .vip-stage.is-complete { border-color: #a7d8bc; background: #f3fbf6; color: #2f7f4c; }
    .vip-stage.is-current { border-color: #319db5; background: #eef9fc; color: #226f82; font-weight: 700; }
    .vip-layout { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(320px, .95fr); gap: 18px; align-items: start; }
    .vip-panel { background: #fff; border: 1px solid #e6e9ed; border-radius: 6px; margin-bottom: 18px; box-shadow: 0 1px 2px rgba(0,0,0,.03); }
    .vip-panel-header { padding: 15px 18px; border-bottom: 1px solid #edf0f2; }
    .vip-panel-header h3 { margin: 0; font-size: 16px; line-height: 1.3; }
    .vip-panel-header p { margin: 5px 0 0; color: #7d8790; }
    .vip-panel-body { padding: 18px; }
    .vip-form-grid { display: grid; grid-template-columns: repeat(2, minmax(190px, 1fr)); gap: 12px; }
    .vip-form-grid .form-group { margin-bottom: 0; }
    .vip-form-span { grid-column: 1 / -1; }
    .vip-form-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
    .vip-info-grid { display: grid; grid-template-columns: repeat(2, minmax(150px, 1fr)); gap: 14px; }
    .vip-info { border-bottom: 1px solid #edf0f2; padding-bottom: 10px; }
    .vip-info span { display: block; color: #7d8790; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
    .vip-info strong { display: block; color: #2b2f33; font-size: 14px; line-height: 1.35; overflow-wrap: anywhere; }
    .vip-readiness { display: grid; grid-template-columns: repeat(2, minmax(150px, 1fr)); gap: 10px; }
    .vip-ready-item { display: flex; align-items: center; gap: 10px; border: 1px solid #edf0f2; border-radius: 5px; padding: 10px; color: #687782; }
    .vip-ready-item.is-ready { border-color: #c8e7d4; color: #2f7f4c; background: #f7fcf9; }
    .vip-ready-icon { width: 28px; height: 28px; border-radius: 50%; background: #edf1f4; display: flex; align-items: center; justify-content: center; flex: 0 0 auto; }
    .vip-ready-item.is-ready .vip-ready-icon { background: #dff3e7; }
    .vip-timeline { position: relative; padding-left: 18px; }
    .vip-timeline:before { content: ""; position: absolute; left: 5px; top: 4px; bottom: 4px; width: 2px; background: #e5edf1; }
    .vip-timeline-item { position: relative; padding: 0 0 18px 18px; }
    .vip-timeline-item:before { content: ""; position: absolute; left: -18px; top: 4px; width: 12px; height: 12px; border-radius: 50%; background: #319db5; border: 2px solid #fff; box-shadow: 0 0 0 2px #cbe7ee; }
    .vip-timeline-item:last-child { padding-bottom: 0; }
    .vip-timeline-time { color: #7d8790; font-size: 12px; margin-bottom: 3px; }
    .vip-timeline-title { display: block; color: #2b2f33; margin-bottom: 2px; }
    .vip-timeline-meta { color: #7d8790; font-size: 12px; }
    .vip-empty-note { color: #7d8790; padding: 18px 0; text-align: center; }
    @media (max-width: 1180px) {
        .vip-layout { grid-template-columns: 1fr; }
        .vip-hero-metrics { grid-template-columns: repeat(2, minmax(140px, 1fr)); }
    }
    @media (max-width: 760px) {
        .vip-detail-page { padding: 64px 12px 24px; }
        .vip-stage-list, .vip-form-grid, .vip-info-grid, .vip-readiness, .vip-hero-metrics { grid-template-columns: 1fr; }
        .vip-hero { padding: 16px; }
        .vip-hero-actions, .vip-form-actions .btn { width: 100%; }
        .vip-hero-actions .btn { width: 100%; }
    }
</style>

<div class="vip-detail-page">
    <div class="header">
        <div class="vip-hero">
            <div class="vip-hero-top">
                <div class="vip-identity">
                    <div class="vip-avatar">{{ strtoupper(substr($profile->firstname ?? 'V', 0, 1) . substr($profile->lastname ?? 'G', 0, 1)) }}</div>
                    <div>
                        <h2 class="vip-title">{{ $guestName }}</h2>
                        <p class="vip-subtitle">
                            {{ $detail($profile->organisation, 'No organisation captured') }}
                            @if($profile->position)
                                · {{ $profile->position }}
                            @endif
                        </p>
                        <div class="vip-badges">
                            <span class="label {{ $statusClass($workflow->status) }}">{{ $workflow->status }}</span>
                            <span class="label {{ $workflow->priority_level === 'VVIP' ? 'label-danger' : 'label-default' }}">{{ $workflow->priority_level ?: 'Priority not set' }}</span>
                            <span class="label label-info">{{ $readyCount }} / {{ count($readiness) }} ready</span>
                        </div>
                    </div>
                </div>
                <div class="vip-hero-actions">
                    <a href="{{ route('vip.guests') }}" class="btn btn-default"><i class="fa fa-users"></i> Guest Management</a>
                    <a href="{{ route('vip.dashboard') }}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back to VIP Dashboard</a>
                </div>
            </div>

            <div class="vip-hero-metrics">
                <div class="vip-metric"><span><i class="fa fa-phone"></i> Contact</span><strong>{{ $detail($profile->contactnumber) }}</strong></div>
                <div class="vip-metric"><span><i class="fa fa-envelope"></i> Email</span><strong>{{ $detail($profile->email) }}</strong></div>
                <div class="vip-metric"><span><i class="fa fa-plane"></i> Arrival</span><strong>{{ optional(optional($flight)->arrival_time)->format('M d, Y H:i') ?: 'Not captured' }}</strong></div>
                <div class="vip-metric"><span><i class="fa fa-bell"></i> Concierge</span><strong>{{ optional($workflow->concierge)->name ?: 'Unassigned' }}</strong></div>
            </div>

            <div class="vip-progress-wrap">
                <div class="vip-progress-meta">
                    <span>Workflow progress</span>
                    <strong>{{ $progressPercent }}%</strong>
                </div>
                <div class="vip-progress"><div class="vip-progress-bar" style="width: {{ $progressPercent }}%"></div></div>
                <div class="vip-stage-list">
                    @foreach($statusOptions as $index => $status)
                        <div class="vip-stage {{ $index < $currentStatusIndex ? 'is-complete' : '' }} {{ $index === $currentStatusIndex ? 'is-current' : '' }}">
                            <i class="fa {{ $index < $currentStatusIndex ? 'fa-check-circle' : ($index === $currentStatusIndex ? 'fa-dot-circle-o' : 'fa-circle-o') }}"></i>
                            {{ $status }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the highlighted fields.</strong>
            <ul class="m-t-10">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="vip-layout">
        <div>
            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-refresh"></i> Movement Tracking</h3>
                    <p>Update the guest movement status and add a note for the operational timeline.</p>
                </div>
                <div class="vip-panel-body">
                    <form action="{{ route('vip.status.update', $workflow->id) }}" method="POST">
                        @csrf
                        <div class="vip-form-grid">
                            <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }}">
                                <label for="status">Transition to Status</label>
                                <select id="status" name="status" class="form-control" required>
                                    @foreach($statusOptions as $status)
                                        <option value="{{ $status }}" {{ old('status', $workflow->status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Current Handler</label>
                                <input class="form-control" value="{{ optional($workflow->concierge)->name ?: optional(optional($latestProtocol)->officer)->name ?: 'No handler assigned' }}" disabled>
                            </div>
                            <div class="form-group vip-form-span {{ $errors->has('notes') ? 'has-error' : '' }}">
                                <label for="notes">Movement Notes</label>
                                <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Add a concise operations note for this movement update">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                        <div class="vip-form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-arrow-right"></i> Update Progress</button>
                        </div>
                    </form>
                </div>
            </div>

            @if(Auth::user()->hasRole('Director') || Auth::user()->hasRole('Admin'))
                <div class="vip-panel">
                    <div class="vip-panel-header">
                        <h3><i class="fa fa-check-circle"></i> Priority & Team Assignment</h3>
                        <p>Confirm guest priority, assign concierge ownership, and hand protocol to the right officer.</p>
                    </div>
                    <div class="vip-panel-body">
                        <form action="{{ route('vip.approve', $workflow->id) }}" method="POST">
                            @csrf
                            <div class="vip-form-grid">
                                <div class="form-group {{ $errors->has('priority_level') ? 'has-error' : '' }}">
                                    <label for="priority_level">Priority Level</label>
                                    <select id="priority_level" name="priority_level" class="form-control" required>
                                        @foreach(['VVIP', 'VIP', 'Delegate'] as $priority)
                                            <option value="{{ $priority }}" {{ old('priority_level', $workflow->priority_level) === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-check"></i> Approve / Save Priority</button>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <form action="{{ route('vip.concierge.assign', $workflow->id) }}" method="POST">
                            @csrf
                            <div class="vip-form-grid">
                                <div class="form-group {{ $errors->has('assigned_concierge_id') ? 'has-error' : '' }}">
                                    <label for="assigned_concierge_id">Concierge</label>
                                    <select id="assigned_concierge_id" name="assigned_concierge_id" class="form-control" required>
                                        <option value="">Select concierge</option>
                                        @foreach($concierges as $concierge)
                                            <option value="{{ $concierge->id }}" {{ old('assigned_concierge_id', $workflow->assigned_concierge_id) == $concierge->id ? 'selected' : '' }}>{{ $concierge->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="concierge_status">Concierge Status</label>
                                    <select id="concierge_status" name="status" class="form-control">
                                        @foreach($statusOptions as $status)
                                            <option value="{{ $status }}" {{ old('status', $workflow->status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group vip-form-span">
                                    <label for="concierge_notes">Concierge Notes</label>
                                    <textarea id="concierge_notes" name="notes" rows="2" class="form-control" placeholder="Special handling, pickup expectations, or briefing note">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                            <div class="vip-form-actions">
                                <button type="submit" class="btn btn-success"><i class="fa fa-bell"></i> Assign Concierge</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if(Auth::user()->hasRole('Hotel Officer') || Auth::user()->hasRole('Admin'))
                <div class="vip-panel">
                    <div class="vip-panel-header">
                        <h3><i class="fa fa-hotel"></i> Hotel Booking</h3>
                        <p>Accommodation details used by concierge and protocol teams.</p>
                    </div>
                    <div class="vip-panel-body">
                        <form action="{{ route('vip.hotel.store', $workflow->id) }}" method="POST">
                            @csrf
                            <div class="vip-form-grid">
                                <div class="form-group {{ $errors->has('hotel_name') ? 'has-error' : '' }}">
                                    <label for="hotel_name">Hotel Name</label>
                                    <input id="hotel_name" type="text" name="hotel_name" class="form-control" required value="{{ old('hotel_name', optional($hotel)->hotel_name) }}">
                                </div>
                                <div class="form-group {{ $errors->has('room_details') ? 'has-error' : '' }}">
                                    <label for="room_details">Room Details</label>
                                    <input id="room_details" type="text" name="room_details" class="form-control" value="{{ old('room_details', optional($hotel)->room_details) }}" placeholder="Suite, room number, floor">
                                </div>
                                <div class="form-group vip-form-span {{ $errors->has('address') ? 'has-error' : '' }}">
                                    <label for="hotel_address">Address</label>
                                    <textarea id="hotel_address" name="address" rows="3" class="form-control" required>{{ old('address', optional($hotel)->address) }}</textarea>
                                </div>
                            </div>
                            <div class="vip-form-actions">
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Hotel Info</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if(Auth::user()->hasRole('Concierge') || Auth::user()->hasRole('Admin'))
                <div class="vip-panel">
                    <div class="vip-panel-header">
                        <h3><i class="fa fa-plane"></i> Flight & Immigration Intake</h3>
                        <p>Arrival, departure, and immigration status for movement planning.</p>
                    </div>
                    <div class="vip-panel-body">
                        <form action="{{ route('vip.flight.store', $workflow->id) }}" method="POST">
                            @csrf
                            <div class="vip-form-grid">
                                <div class="form-group {{ $errors->has('airline') ? 'has-error' : '' }}">
                                    <label for="airline">Airline</label>
                                    <input id="airline" type="text" name="airline" class="form-control" required value="{{ old('airline', optional($flight)->airline) }}">
                                </div>
                                <div class="form-group {{ $errors->has('flight_number') ? 'has-error' : '' }}">
                                    <label for="flight_number">Flight Number</label>
                                    <input id="flight_number" type="text" name="flight_number" class="form-control" required value="{{ old('flight_number', optional($flight)->flight_number) }}">
                                </div>
                                <div class="form-group {{ $errors->has('arrival_time') ? 'has-error' : '' }}">
                                    <label for="arrival_time">Arrival Time</label>
                                    <input id="arrival_time" type="datetime-local" name="arrival_time" class="form-control" required value="{{ old('arrival_time', optional(optional($flight)->arrival_time)->format('Y-m-d\TH:i')) }}">
                                </div>
                                <div class="form-group {{ $errors->has('departure_time') ? 'has-error' : '' }}">
                                    <label for="departure_time">Departure Time</label>
                                    <input id="departure_time" type="datetime-local" name="departure_time" class="form-control" required value="{{ old('departure_time', optional(optional($flight)->departure_time)->format('Y-m-d\TH:i')) }}">
                                </div>
                                <div class="form-group vip-form-span {{ $errors->has('visa_status') ? 'has-error' : '' }}">
                                    <label for="visa_status">Visa / Immigration Status</label>
                                    <input id="visa_status" type="text" name="visa_status" class="form-control" value="{{ old('visa_status', optional($flight)->visa_status) }}" placeholder="Cleared, pending, diplomatic channel">
                                </div>
                            </div>
                            <div class="vip-form-actions">
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Flight Itinerary</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if(Auth::user()->hasRole('Director') || Auth::user()->hasRole('Admin'))
                <div class="vip-panel">
                    <div class="vip-panel-header">
                        <h3><i class="fa fa-car"></i> Protocol Assignment</h3>
                        <p>Officer, vehicle, driver, and transport readiness details.</p>
                    </div>
                    <div class="vip-panel-body">
                        <form action="{{ route('vip.protocol.assign', $workflow->id) }}" method="POST">
                            @csrf
                            <div class="vip-form-grid">
                                <div class="form-group {{ $errors->has('user_id') ? 'has-error' : '' }}">
                                    <label for="user_id">Protocol Officer</label>
                                    <select id="user_id" name="user_id" class="form-control" required>
                                        <option value="">Select officer</option>
                                        @foreach($protocolOfficers as $officer)
                                            <option value="{{ $officer->id }}" {{ old('user_id', optional($latestProtocol)->user_id) == $officer->id ? 'selected' : '' }}>{{ $officer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group {{ $errors->has('vehicle_type') ? 'has-error' : '' }}">
                                    <label for="vehicle_type">Vehicle Type</label>
                                    <input id="vehicle_type" type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type', optional($latestProtocol)->vehicle_type) }}" placeholder="SUV, sedan, convoy">
                                </div>
                                <div class="form-group {{ $errors->has('plate_number') ? 'has-error' : '' }}">
                                    <label for="plate_number">Plate Number</label>
                                    <input id="plate_number" type="text" name="plate_number" class="form-control" value="{{ old('plate_number', optional($latestProtocol)->plate_number) }}">
                                </div>
                                <div class="form-group {{ $errors->has('driver_name') ? 'has-error' : '' }}">
                                    <label for="driver_name">Driver Name</label>
                                    <input id="driver_name" type="text" name="driver_name" class="form-control" value="{{ old('driver_name', optional($latestProtocol)->driver_name) }}">
                                </div>
                            </div>
                            <div class="vip-form-actions">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-user-plus"></i> Assign Protocol</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div>
            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-clipboard"></i> Operations Readiness</h3>
                    <p>{{ $readyCount }} of {{ count($readiness) }} checkpoints completed.</p>
                </div>
                <div class="vip-panel-body">
                    <div class="vip-readiness">
                        @foreach($readiness as $item)
                            <div class="vip-ready-item {{ $item['ready'] ? 'is-ready' : '' }}">
                                <span class="vip-ready-icon"><i class="fa {{ $item['ready'] ? 'fa-check' : $item['icon'] }}"></i></span>
                                <span>{{ $item['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-user"></i> Guest Dossier</h3>
                </div>
                <div class="vip-panel-body">
                    <div class="vip-info-grid">
                        <div class="vip-info"><span>Name</span><strong>{{ $guestName }}</strong></div>
                        <div class="vip-info"><span>Profile Type</span><strong>{{ $detail($profile->type) }}</strong></div>
                        <div class="vip-info"><span>Organisation</span><strong>{{ $detail($profile->organisation) }}</strong></div>
                        <div class="vip-info"><span>Position</span><strong>{{ $detail($profile->position) }}</strong></div>
                        <div class="vip-info"><span>Phone</span><strong>{{ $detail($profile->contactnumber) }}</strong></div>
                        <div class="vip-info"><span>Email</span><strong>{{ $detail($profile->email) }}</strong></div>
                        <div class="vip-info"><span>Location</span><strong>{{ $detail($profile->location) }}</strong></div>
                        <div class="vip-info"><span>Tracking Code</span><strong>{{ $detail($profile->tracking_code) }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-map-marker"></i> Logistics Snapshot</h3>
                </div>
                <div class="vip-panel-body">
                    <div class="vip-info-grid">
                        <div class="vip-info"><span>Hotel</span><strong>{{ optional($hotel)->hotel_name ?: 'Not reserved' }}</strong></div>
                        <div class="vip-info"><span>Room</span><strong>{{ optional($hotel)->room_details ?: 'Not provided' }}</strong></div>
                        <div class="vip-info vip-form-span"><span>Hotel Address</span><strong>{{ optional($hotel)->address ?: 'Not provided' }}</strong></div>
                        <div class="vip-info"><span>Flight</span><strong>{{ $flight ? trim($flight->airline . ' ' . $flight->flight_number) : 'Not captured' }}</strong></div>
                        <div class="vip-info"><span>Departure</span><strong>{{ optional(optional($flight)->departure_time)->format('M d, Y H:i') ?: 'Not captured' }}</strong></div>
                        <div class="vip-info"><span>Visa / Immigration</span><strong>{{ optional($flight)->visa_status ?: 'Not provided' }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-shield"></i> Protocol & Movement Team</h3>
                </div>
                <div class="vip-panel-body">
                    <div class="vip-info-grid">
                        <div class="vip-info"><span>Concierge</span><strong>{{ optional($workflow->concierge)->name ?: 'Unassigned' }}</strong></div>
                        <div class="vip-info"><span>Protocol Officer</span><strong>{{ optional(optional($latestProtocol)->officer)->name ?: 'Unassigned' }}</strong></div>
                        <div class="vip-info"><span>Vehicle</span><strong>{{ optional($latestProtocol)->vehicle_type ?: 'Not provided' }}</strong></div>
                        <div class="vip-info"><span>Plate Number</span><strong>{{ optional($latestProtocol)->plate_number ?: 'Not provided' }}</strong></div>
                        <div class="vip-info"><span>Driver</span><strong>{{ optional($latestProtocol)->driver_name ?: 'Not provided' }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="vip-panel">
                <div class="vip-panel-header">
                    <h3><i class="fa fa-history"></i> Movement Timeline</h3>
                </div>
                <div class="vip-panel-body">
                    <div class="vip-timeline">
                        @forelse($timeline as $log)
                            <div class="vip-timeline-item">
                                <div class="vip-timeline-time">{{ optional($log->created_at)->format('M d, Y H:i') }}</div>
                                <strong class="vip-timeline-title">{{ $log->action }}</strong>
                                <div class="vip-timeline-meta">By {{ optional($log->user)->name ?: 'System' }}</div>
                                @if(is_array($log->details) && count($log->details))
                                    <div class="vip-timeline-meta">
                                        {{ collect($log->details)->map(function ($value, $key) {
                                            return ucfirst(str_replace('_', ' ', $key)) . ': ' . (is_array($value) ? json_encode($value) : $value);
                                        })->implode(' | ') }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="vip-empty-note">No movement history has been captured.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
