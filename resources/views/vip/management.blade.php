@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }

    $config = [
        'flights' => [
            'title' => 'Flight Management',
            'icon' => 'fa-plane',
            'img' => asset('assets/images/shopping/suitcase.png'),
            'route' => 'vip.flight.store',
            'button' => 'Add Flight',
            'empty' => 'No flight itinerary has been captured.',
        ],
        'hotels' => [
            'title' => 'Hotel Management',
            'icon' => 'fa-hotel',
            'img' => asset('assets/images/shopping/house.png'),
            'route' => 'vip.hotel.store',
            'button' => 'Add Hotel Booking',
            'empty' => 'No hotel booking has been captured.',
        ],
        'concierge' => [
            'title' => 'Concierge Management',
            'icon' => 'fa-bell',
            'img' => asset('assets2/wp-content/plugins/js_composer/assets/images/icons/alarm-clock.png'),
            'route' => 'vip.concierge.assign',
            'button' => 'Assign Concierge',
            'empty' => 'No concierge has been assigned.',
        ],
        'protocol' => [
            'title' => 'Protocol Management',
            'icon' => 'fa-car',
            'img' => asset('assets/images/shopping/location-pin.png'),
            'route' => 'vip.protocol.assign',
            'button' => 'Assign Protocol',
            'empty' => 'No protocol assignment has been captured.',
        ],
    ][$module];

    $modalId = 'modal-add-' . $module;
@endphp

<style>
    .vip-page-shell { padding: 74px 24px 36px; }
    .vip-page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .vip-table-wrap { width: 100%; overflow-x: auto; }
    .vip-table { min-width: 960px; margin-bottom: 0; }
    .vip-muted { display: block; color: #7f8a93; font-size: 12px; margin-top: 3px; }
    .vip-modal-grid { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 12px; }
    .vip-modal-grid .form-group { margin-bottom: 0; }
    .modal { z-index: 1060; }
    .modal-backdrop { z-index: 1050; }
    .vip-header-icon { height: 20px; width: 20px; margin-right: 8px; vertical-align: text-bottom; object-fit: contain; }
    .vip-btn-icon { height: 14px; width: 14px; margin-right: 4px; vertical-align: middle; object-fit: contain; }
    @media (max-width: 991px) { .vip-page-shell { padding: 68px 18px 30px; } }
    @media (max-width: 640px) { .vip-page-shell { padding: 64px 12px 24px; } .vip-modal-grid { grid-template-columns: 1fr; } }
</style>

<div class="vip-page-shell">
    <div class="header">
        <div class="vip-page-head">
            <div>
                <h2>{{ explode(' ', $config['title'])[0] }} <strong>{{ trim(str_replace(explode(' ', $config['title'])[0], '', $config['title'])) }}</strong></h2>
                <p class="text-muted">Add, edit, and review {{ strtolower($config['title']) }} records for VIP workflows.</p>
            </div>
            <div>
                <a href="{{ route('vip.dashboard') }}" class="btn btn-default">
                    <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/arrow.png') }}" class="vip-btn-icon" style="transform: rotate(180deg)"> Back to VIP Dashboard
                </a>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#{{ $modalId }}"><i class="fa fa-plus"></i> {{ $config['button'] }}</button>
            </div>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="panel">
        <div class="panel-header"><h3><img src="{{ $config['img'] }}" class="vip-header-icon"> {{ $config['title'] }}</h3></div>
        <div class="panel-content">
            <div class="vip-table-wrap">
                <table class="table table-hover vip-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Status</th>
                            @if($module === 'flights')
                                <th>Airline</th>
                                <th>Flight</th>
                                <th>Arrival</th>
                                <th>Departure</th>
                            @elseif($module === 'hotels')
                                <th>Hotel</th>
                                <th>Room</th>
                                <th>Address</th>
                            @elseif($module === 'concierge')
                                <th>Concierge</th>
                                <th>Priority</th>
                                <th>Hotel</th>
                            @else
                                <th>Officer</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                            @endif
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workflows as $workflow)
                            @php
                                $profile = $workflow->profile;
                                $assignment = $workflow->protocolAssignments->last();
                                $hasRecord = $module === 'flights'
                                    ? (bool) $workflow->flightDetails
                                    : ($module === 'hotels'
                                        ? (bool) $workflow->hotelBooking
                                        : ($module === 'concierge'
                                            ? (bool) $workflow->concierge
                                            : (bool) $assignment));
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'No profile' }}</strong>
                                    <span class="vip-muted">{{ $profile->organisation ?? 'No organisation' }}</span>
                                </td>
                                <td><span class="label label-primary">{{ $workflow->status }}</span></td>

                                @if($module === 'flights')
                                    <td>{{ optional($workflow->flightDetails)->airline ?: 'Pending' }}</td>
                                    <td>{{ optional($workflow->flightDetails)->flight_number ?: 'Pending' }}</td>
                                    <td>{{ optional(optional($workflow->flightDetails)->arrival_time)->format('M d, Y H:i') ?: 'Pending' }}</td>
                                    <td>{{ optional(optional($workflow->flightDetails)->departure_time)->format('M d, Y H:i') ?: 'Pending' }}</td>
                                @elseif($module === 'hotels')
                                    <td>{{ optional($workflow->hotelBooking)->hotel_name ?: 'Pending' }}</td>
                                    <td>{{ optional($workflow->hotelBooking)->room_details ?: 'Pending' }}</td>
                                    <td>{{ optional($workflow->hotelBooking)->address ?: 'Pending' }}</td>
                                @elseif($module === 'concierge')
                                    <td>{{ optional($workflow->concierge)->name ?: 'Unassigned' }}</td>
                                    <td>{{ $workflow->priority_level ?: 'Pending' }}</td>
                                    <td>{{ optional($workflow->hotelBooking)->hotel_name ?: 'Pending' }}</td>
                                @else
                                    <td>{{ optional(optional($assignment)->officer)->name ?: 'Unassigned' }}</td>
                                    <td>{{ optional($assignment)->vehicle_type ?: 'Pending' }} {{ optional($assignment)->plate_number ? '(' . optional($assignment)->plate_number . ')' : '' }}</td>
                                    <td>{{ optional($assignment)->driver_name ?: 'Pending' }}</td>
                                @endif

                                <td class="text-right">
                                    <a href="{{ route('vip.show', $workflow->id) }}" class="btn btn-sm btn-info">Open</a>
                                    <button type="button" class="btn btn-sm {{ $hasRecord ? 'btn-default' : 'btn-primary' }}" data-toggle="modal" data-target="#modal-edit-{{ $module }}-{{ $workflow->id }}">
                                        {{ $hasRecord ? 'Edit' : 'Add' }}
                                    </button>
                                </td>
                            </tr>

                        @empty
                            <tr><td colspan="7" class="text-center text-muted">{{ $config['empty'] }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="text-right">{{ $workflows->links() }}</div>
        </div>
    </div>
</div>

@foreach($workflows as $workflow)
    @php
        $assignment = $workflow->protocolAssignments->last();
        $hasRecord = $module === 'flights'
            ? (bool) $workflow->flightDetails
            : ($module === 'hotels'
                ? (bool) $workflow->hotelBooking
                : ($module === 'concierge'
                    ? (bool) $workflow->concierge
                    : (bool) $assignment));
    @endphp
    <div class="modal fade" id="modal-edit-{{ $module }}-{{ $workflow->id }}" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route($config['route'], $workflow->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">{{ $hasRecord ? 'Edit' : 'Add' }} {{ $config['title'] }}</h4>
                    </div>
                    <div class="modal-body">
                        @include('vip.partials.management-form', compact('module', 'workflow', 'statusOptions', 'concierges', 'protocolOfficers'))
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="vip-add-management-form" action="#" method="POST" data-route-template="{{ url('vip/__WORKFLOW__/' . ($module === 'flights' ? 'flight' : ($module === 'hotels' ? 'hotel' : ($module === 'concierge' ? 'concierge' : 'protocol')))) }}">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">{{ $config['button'] }}</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>VIP Guest</label>
                        <select name="workflow_selector" class="form-control js-workflow-route" required>
                            <option value="">Select guest</option>
                            @foreach($availableWorkflows as $workflow)
                                <option value="{{ $workflow->id }}">{{ trim((optional($workflow->profile)->firstname ?? '') . ' ' . (optional($workflow->profile)->lastname ?? '')) ?: 'Workflow #' . $workflow->id }} - {{ optional($workflow->profile)->organisation ?: 'No organisation' }}</option>
                            @endforeach
                        </select>
                    </div>
                    @php($workflow = null)
                    @include('vip.partials.management-form', compact('module', 'workflow', 'statusOptions', 'concierges', 'protocolOfficers'))
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('change', function (event) {
        if (!event.target.classList.contains('js-workflow-route')) {
            return;
        }

        var form = event.target.closest('form');
        var template = form.getAttribute('data-route-template');
        form.setAttribute('action', template.replace('__WORKFLOW__', event.target.value || '__WORKFLOW__'));
    });

    document.addEventListener('submit', function (event) {
        if (event.target.id !== 'vip-add-management-form') {
            return;
        }

        var selector = event.target.querySelector('.js-workflow-route');
        if (!selector || selector.value) {
            return;
        }

        event.preventDefault();
        selector.focus();
    });
</script>
@endsection
