@extends('layouts.master')

@section('content')
<style>
    .vip-page-shell { padding: 74px 24px 36px; }
    .vip-page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .vip-page-head h2 { margin-bottom: 4px; }
    .vip-stat-grid { display: grid; grid-template-columns: repeat(3, minmax(170px, 1fr)); gap: 12px; margin-bottom: 18px; }
    .vip-stat-card { background: #fff; border: 1px solid #e6e9ed; border-left: 4px solid #319db5; border-radius: 4px; padding: 16px; min-height: 92px; }
    .vip-stat-card strong { display: block; color: #2b2f33; font-size: 28px; line-height: 1; }
    .vip-stat-card span { display: block; color: #6f7a83; margin-top: 9px; text-transform: uppercase; font-size: 12px; letter-spacing: .04em; }
    .vip-action-grid { display: grid; grid-template-columns: repeat(5, minmax(130px, 1fr)); gap: 10px; margin-bottom: 18px; }
    .vip-action-tile { background: #fff; border: 1px solid #e6e9ed; border-radius: 4px; color: #2b2f33; display: block; padding: 14px; text-align: center; }
    .vip-action-tile:hover { text-decoration: none; border-color: #319db5; color: #226f82; }
    .vip-action-tile img { display: block; height: 38px; margin: 0 auto 12px; object-fit: contain; }
    .vip-action-tile i { display: block; font-size: 22px; margin-bottom: 8px; }
    .vip-table-wrap { width: 100%; overflow-x: auto; }
    .vip-table { min-width: 860px; margin-bottom: 0; }
    .vip-muted { display: block; color: #7f8a93; font-size: 12px; margin-top: 3px; }
    @media (max-width: 991px) { .vip-page-shell { padding: 68px 18px 30px; } .vip-stat-grid { grid-template-columns: repeat(2, minmax(150px, 1fr)); } .vip-action-grid { grid-template-columns: repeat(2, minmax(140px, 1fr)); } }
    @media (max-width: 560px) { .vip-page-shell { padding: 64px 12px 24px; } .vip-stat-grid, .vip-action-grid { grid-template-columns: 1fr; } }
</style>

<div class="vip-page-shell">
    <div class="header">
        <div class="vip-page-head">
            <div>
                <h2>VIP <strong>Dashboard</strong></h2>
                <p class="text-muted">Overview of VIP handling across guest, hotel, flight, concierge, and protocol teams.</p>
            </div>
            <a href="{{ route('vip.dashboard') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to VIP Dashboard</a>
        </div>
    </div>

    <div class="vip-stat-grid">
        <div class="vip-stat-card"><strong>{{ $stats['total'] }}</strong><span>Total VIP Guests</span></div>
        <div class="vip-stat-card"><strong>{{ $stats['registered'] }}</strong><span>Awaiting Approval</span></div>
        <div class="vip-stat-card"><strong>{{ $stats['hotel_reserved'] }}</strong><span>Hotel Reserved</span></div>
        <div class="vip-stat-card"><strong>{{ $stats['ready_protocol'] }}</strong><span>Ready for Protocol</span></div>
        <div class="vip-stat-card"><strong>{{ $stats['in_transit'] }}</strong><span>In Transit</span></div>
        <div class="vip-stat-card"><strong>{{ $stats['completed'] }}</strong><span>Completed</span></div>
    </div>

    <div class="vip-action-grid">
        <a class="vip-action-tile" href="{{ route('vip.guests') }}">
            <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/address-book.png') }}" alt="Guests">
            Guest Management
        </a>
        <a class="vip-action-tile" href="{{ route('vip.flights') }}">
            <img src="{{ asset('assets/images/shopping/suitcase.png') }}" alt="Flights">
            Flight Management
        </a>
        <a class="vip-action-tile" href="{{ route('vip.hotels') }}">
            <img src="{{ asset('assets/images/shopping/house.png') }}" alt="Hotels">
            Hotel Management
        </a>
        <a class="vip-action-tile" href="{{ route('vip.concierge') }}">
            <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/alarm-clock.png') }}" alt="Concierge">
            Concierge Management
        </a>
        <a class="vip-action-tile" href="{{ route('vip.protocol') }}">
            <img src="{{ asset('assets/images/shopping/location-pin.png') }}" alt="Protocol">
            Protocol Management
        </a>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h3><i class="fa fa-clock-o"></i> Recent VIP Activity</h3>
        </div>
        <div class="panel-content">
            <div class="vip-table-wrap">
                <table class="table table-hover vip-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Hotel</th>
                            <th>Flight</th>
                            <th>Concierge</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentWorkflows as $workflow)
                            <tr>
                                <td>
                                    <strong>{{ trim((optional($workflow->profile)->firstname ?? '') . ' ' . (optional($workflow->profile)->lastname ?? '')) ?: 'No profile' }}</strong>
                                    <span class="vip-muted">{{ optional($workflow->profile)->organisation ?: 'No organisation' }}</span>
                                </td>
                                <td><span class="label label-primary">{{ $workflow->status }}</span></td>
                                <td>{{ $workflow->priority_level ?: 'Pending' }}</td>
                                <td>{{ optional($workflow->hotelBooking)->hotel_name ?: 'Pending' }}</td>
                                <td>{{ optional($workflow->flightDetails)->flight_number ?: 'Pending' }}</td>
                                <td>{{ optional($workflow->concierge)->name ?: 'Unassigned' }}</td>
                                <td class="text-right"><a href="{{ route('vip.show', $workflow->id) }}" class="btn btn-sm btn-info">Manage</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No VIP workflow records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
