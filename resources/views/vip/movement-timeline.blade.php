@extends('layouts.master')

@section('content')
@php
    $selectedOption = $selectedWorkflow
        ? $workflowOptions->firstWhere('id', (string) $selectedWorkflow->id)
        : null;
    $selectedStatusIndex = $selectedWorkflow ? array_search($selectedWorkflow->status, $statusOptions) : false;
    $selectedStatusIndex = $selectedStatusIndex === false ? null : $selectedStatusIndex;
    $nextStatus = $selectedStatusIndex !== null && isset($statusOptions[$selectedStatusIndex + 1])
        ? $statusOptions[$selectedStatusIndex + 1]
        : null;
@endphp

<style>
    .vip-timeline-page { padding: 74px 24px 36px; }
    .vip-hero {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(0,0,0,.035);
    }
    .vip-hero-head,
    .vip-filter-actions,
    .vip-log-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .vip-hero h2 { margin: 0 0 6px; font-size: 26px; line-height: 1.2; }
    .vip-hero p { margin: 0; color: #687782; }
    .vip-top-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
    .vip-filter-card {
        background: #fbfcfd;
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 16px;
        margin-top: 18px;
    }
    .vip-filter-grid {
        display: grid;
        grid-template-columns: minmax(260px, 1.25fr) minmax(180px, .7fr) minmax(220px, .9fr) auto;
        gap: 12px;
        align-items: end;
    }
    .vip-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(160px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }
    .vip-summary {
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 14px;
        background: #fff;
        min-height: 82px;
    }
    .vip-summary span { display: block; color: #7d8790; font-size: 12px; margin-bottom: 6px; }
    .vip-summary strong { display: block; color: #2b2f33; font-size: 18px; line-height: 1.25; }
    .vip-summary i { color: #319db5; margin-right: 5px; }
    .vip-layout { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(320px, .85fr); gap: 18px; align-items: start; }
    .vip-card {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(0,0,0,.03);
    }
    .vip-card-head { padding: 16px 18px; border-bottom: 1px solid #edf0f2; }
    .vip-card-head h3 { margin: 0; font-size: 16px; line-height: 1.3; }
    .vip-card-head p { margin: 5px 0 0; color: #7d8790; }
    .vip-card-body { padding: 18px; }
    .vip-flow-list { display: grid; gap: 9px; }
    .vip-flow-step {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr) 34px;
        gap: 10px;
        align-items: center;
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 10px;
        background: #fbfcfd;
    }
    .vip-flow-number,
    .vip-flow-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 34px;
    }
    .vip-flow-number { background: #eef9fc; color: #226f82; font-weight: 700; }
    .vip-flow-arrow { background: #f2f5f7; color: #687782; }
    .vip-flow-step.is-active { border-color: #319db5; background: #eef9fc; }
    .vip-flow-step.is-active .vip-flow-arrow { background: #319db5; color: #fff; }
    .vip-flow-step.is-complete { border-color: #c8e7d4; background: #f7fcf9; }
    .vip-flow-step.is-complete .vip-flow-number { background: #dff3e7; color: #2f7f4c; }
    .vip-log-list { display: grid; gap: 12px; }
    .vip-log-item {
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        padding: 15px;
        background: #fff;
    }
    .vip-log-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #eef9fc;
        color: #226f82;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
    }
    .vip-log-head { align-items: center; margin-bottom: 12px; }
    .vip-log-title { display: flex; gap: 12px; align-items: center; min-width: 260px; }
    .vip-log-title strong { display: block; color: #2b2f33; }
    .vip-log-title span { display: block; color: #7d8790; font-size: 12px; margin-top: 2px; }
    .vip-movement-line {
        display: grid;
        grid-template-columns: minmax(120px, 1fr) 42px minmax(120px, 1fr);
        gap: 10px;
        align-items: center;
        margin: 12px 0;
    }
    .vip-movement-pill {
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 10px;
        background: #fbfcfd;
        color: #2b2f33;
        min-height: 42px;
        overflow-wrap: anywhere;
    }
    .vip-movement-arrow {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #319db5;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .vip-meta-row { display: flex; gap: 8px; flex-wrap: wrap; color: #7d8790; font-size: 12px; }
    .vip-detail-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(140px, 1fr));
        gap: 8px;
        margin-top: 12px;
    }
    .vip-detail-chip {
        border: 1px solid #edf0f2;
        border-radius: 5px;
        background: #fbfcfd;
        padding: 8px 9px;
        color: #687782;
        font-size: 12px;
        overflow-wrap: anywhere;
    }
    .vip-detail-chip strong { color: #2b2f33; }
    .vip-selected-guest { display: grid; gap: 10px; }
    .vip-info { border-bottom: 1px solid #edf0f2; padding-bottom: 9px; }
    .vip-info span { display: block; color: #7d8790; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
    .vip-info strong { display: block; color: #2b2f33; overflow-wrap: anywhere; }
    .vip-empty { padding: 28px; text-align: center; color: #7d8790; }
    .vip-filter-card .select2-container { width: 100% !important; }
    .select2-drop, .select2-drop-mask { z-index: 20000 !important; }
    .vip-progress { height: 8px; background: #edf1f4; border-radius: 20px; overflow: hidden; }
    .vip-progress-bar { height: 100%; background: #319db5; border-radius: 20px; }
    @media (max-width: 1100px) {
        .vip-layout { grid-template-columns: 1fr; }
        .vip-summary-grid { grid-template-columns: repeat(2, minmax(160px, 1fr)); }
    }
    @media (max-width: 720px) {
        .vip-timeline-page { padding: 64px 12px 24px; }
        .vip-filter-grid, .vip-summary-grid, .vip-movement-line, .vip-detail-list { grid-template-columns: 1fr; }
        .vip-filter-actions, .vip-filter-actions .btn, .vip-top-actions .btn { width: 100%; }
        .vip-movement-arrow { margin: 0 auto; transform: rotate(90deg); }
    }
</style>

<div class="vip-timeline-page">
    <div class="vip-hero">
        <div class="vip-hero-head">
            <div>
                <h2>Movement <strong>Timeline</strong></h2>
                <p>Track VIP guest movement across registration, hotel, concierge, protocol, transit, and departure milestones.</p>
            </div>
            <div class="vip-top-actions">
                <a href="{{ route('vip.guests') }}" class="btn btn-default"><i class="fa fa-users"></i> Guest Management</a>
                <a href="{{ route('vip.dashboard') }}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back to VIP Dashboard</a>
            </div>
        </div>

        <div class="vip-filter-card">
            <form action="{{ route('vip.movement-timeline') }}" method="GET">
                <div class="vip-filter-grid">
                    <div class="form-group">
                        <label>Search Added Guest</label>
                        <input type="hidden" name="workflow_id" class="form-control js-movement-guest-select" value="{{ request('workflow_id') }}" data-placeholder="Search by guest name, organisation, email, or phone" data-options='@json($workflowOptions)' data-selected-text="{{ $selectedOption['text'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Movement Status</label>
                        <select name="status" class="form-control">
                            <option value="">All statuses</option>
                            @foreach($statusOptions as $status)
                                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Assigned Staff</label>
                        <input type="hidden" name="staff_user_id" class="form-control js-movement-staff-select" value="{{ request('staff_user_id') }}" data-placeholder="Search concierge, protocol, or staff" data-options='@json($staffFilterOptions)'>
                    </div>
                    <div class="vip-filter-actions">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> View Timeline</button>
                        <a href="{{ route('vip.movement-timeline') }}" class="btn btn-default"><i class="fa fa-times"></i> Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="vip-summary-grid">
            <div class="vip-summary"><span><i class="fa fa-users"></i> Added Guests</span><strong>{{ $movementStats['guests'] }}</strong></div>
            <div class="vip-summary"><span><i class="fa fa-history"></i> Timeline Records</span><strong>{{ $movementStats['total'] }}</strong></div>
            <div class="vip-summary"><span><i class="fa fa-filter"></i> View Mode</span><strong>{{ $movementStats['filtered'] ? 'Filtered' : 'All activity' }}</strong></div>
        </div>
    </div>

    <div class="vip-layout">
        <div class="vip-card">
            <div class="vip-card-head">
                <h3><i class="fa fa-long-arrow-right"></i> Movement Feed</h3>
                <p>Arrow indicators show how the guest moves from one workflow state to the next.</p>
            </div>
            <div class="vip-card-body">
                <div class="vip-log-list">
                    @forelse($timelineLogs as $log)
                        @php
                            $profile = optional(optional($log->workflow)->profile);
                            $guestName = trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'VIP Guest';
                            $fromStatus = null;
                            $toStatus = null;
                            if (preg_match('/^Status changed from (.*?) to (.*?)$/', $log->action, $matches)) {
                                $fromStatus = $matches[1];
                                $toStatus = $matches[2];
                            }
                            $details = is_array($log->details) ? array_filter($log->details) : [];
                        @endphp
                        <div class="vip-log-item">
                            <div class="vip-log-head">
                                <div class="vip-log-title">
                                    <div class="vip-log-icon"><i class="fa fa-exchange"></i></div>
                                    <div>
                                        <strong>{{ $guestName }}</strong>
                                        <span>{{ $profile->organisation ?: 'No organisation' }}</span>
                                    </div>
                                </div>
                                <span class="label label-primary">{{ optional($log->created_at)->format('M d, Y H:i') }}</span>
                            </div>

                            <div class="vip-movement-line">
                                <div class="vip-movement-pill">{{ $fromStatus ?: 'Timeline event' }}</div>
                                <div class="vip-movement-arrow"><i class="fa fa-arrow-right"></i></div>
                                <div class="vip-movement-pill"><strong>{{ $toStatus ?: $log->action }}</strong></div>
                            </div>

                            <div class="vip-meta-row">
                                <span><i class="fa fa-user"></i> {{ optional($log->user)->name ?: 'System' }}</span>
                                @if(optional(optional($log->workflow)->concierge)->name)
                                    <span><i class="fa fa-bell"></i> Concierge: {{ optional(optional($log->workflow)->concierge)->name }}</span>
                                @endif
                                @if(optional(optional($log->workflow)->protocolAssignments->last())->officer)
                                    <span><i class="fa fa-car"></i> Protocol: {{ optional(optional($log->workflow)->protocolAssignments->last()->officer)->name }}</span>
                                @endif
                            </div>

                            @if(count($details))
                                <div class="vip-detail-list">
                                    @foreach($details as $key => $value)
                                        <div class="vip-detail-chip">
                                            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                                            {{ is_array($value) ? json_encode($value) : $value }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="vip-empty">
                            <i class="fa fa-info-circle"></i>
                            No movement timeline records found.
                        </div>
                    @endforelse
                </div>
                <div class="text-right">{{ $timelineLogs->links() }}</div>
            </div>
        </div>

        <div>
            @if($selectedWorkflow)
                @php($profile = $selectedWorkflow->profile)
                <div class="vip-card">
                    <div class="vip-card-head">
                        <h3><i class="fa fa-id-card-o"></i> Selected Guest</h3>
                        <p>{{ trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'VIP Guest' }}</p>
                    </div>
                    <div class="vip-card-body">
                        <div class="vip-selected-guest">
                            <div class="vip-info"><span>Organisation</span><strong>{{ $profile->organisation ?: 'Not provided' }}</strong></div>
                            <div class="vip-info"><span>Current Status</span><strong>{{ $selectedWorkflow->status }}</strong></div>
                            <div class="vip-info">
                                <span>Progress</span>
                                <strong>{{ $selectedStatusIndex !== null && count($statusOptions) > 1 ? round(($selectedStatusIndex / (count($statusOptions) - 1)) * 100) : 0 }}%</strong>
                                <div class="vip-progress"><div class="vip-progress-bar" style="width: {{ $selectedStatusIndex !== null && count($statusOptions) > 1 ? round(($selectedStatusIndex / (count($statusOptions) - 1)) * 100) : 0 }}%"></div></div>
                            </div>
                            <div class="vip-info"><span>Next Movement</span><strong>{{ $nextStatus ?: 'No next step' }}</strong></div>
                            <div class="vip-info"><span>Priority</span><strong>{{ $selectedWorkflow->priority_level ?: 'Not set' }}</strong></div>
                            <div class="vip-info"><span>Concierge</span><strong>{{ optional($selectedWorkflow->concierge)->name ?: 'Unassigned' }}</strong></div>
                            <div class="vip-info"><span>Flight</span><strong>{{ $selectedWorkflow->flightDetails ? trim($selectedWorkflow->flightDetails->airline . ' ' . $selectedWorkflow->flightDetails->flight_number) : 'Not captured' }}</strong></div>
                            <div class="vip-info"><span>Hotel</span><strong>{{ optional($selectedWorkflow->hotelBooking)->hotel_name ?: 'Not reserved' }}</strong></div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="vip-card">
                <div class="vip-card-head">
                    <h3><i class="fa fa-map-signs"></i> Movement Order</h3>
                    <p>The arrow key column shows the expected direction of movement.</p>
                </div>
                <div class="vip-card-body">
                    <div class="vip-flow-list">
                        @foreach($statusOptions as $index => $status)
                            <div class="vip-flow-step {{ $selectedWorkflow && $selectedWorkflow->status === $status ? 'is-active' : '' }} {{ $selectedStatusIndex !== null && $index < $selectedStatusIndex ? 'is-complete' : '' }}">
                                <div class="vip-flow-number">{{ $index + 1 }}</div>
                                <strong>{{ $status }}</strong>
                                <div class="vip-flow-arrow"><i class="fa {{ $selectedStatusIndex !== null && $index < $selectedStatusIndex ? 'fa-check' : 'fa-arrow-right' }}"></i></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function ($) {
        function initMovementGuestSelect() {
            if (!$.fn.select2) return;

            $('.js-movement-guest-select, .js-movement-staff-select').each(function () {
                var $input = $(this);
                var options = $input.data('options') || [];
                var selectedText = $input.data('selected-text');

                if ($input.data('select2')) {
                    $input.select2('destroy');
                }

                $input.select2({
                    width: '100%',
                    data: options,
                    placeholder: $input.data('placeholder') || 'Search guest',
                    allowClear: true,
                    minimumInputLength: 0,
                    initSelection: function (element, callback) {
                        var selectedId = element.val();
                        if (!selectedId) return;

                        var selected = options.filter(function (option) {
                            return option.id == selectedId;
                        })[0];

                        if (selected) {
                            callback(selected);
                            return;
                        }

                        if (selectedText) {
                            callback({ id: selectedId, text: selectedText });
                        }
                    }
                });
            });
        }

        $(function () {
            window.setTimeout(initMovementGuestSelect, 250);
        });
    })(jQuery);
</script>
@endpush
