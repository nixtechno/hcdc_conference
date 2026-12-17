@extends('layouts.master')

@section('content')
<style>
    .vip-page-shell { padding: 74px 24px 36px; }
    .vip-page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .vip-filter-panel { background: #fff; border: 1px solid #e6e9ed; border-radius: 6px; padding: 16px; margin-bottom: 18px; }
    .vip-filter-grid { display: grid; grid-template-columns: repeat(2, minmax(220px, 1fr)) auto; gap: 12px; align-items: end; }
    .vip-notification-list { background: #fff; border: 1px solid #e6e9ed; border-radius: 4px; }
    .vip-notification-item { display: flex; gap: 14px; padding: 16px 18px; border-bottom: 1px solid #eef1f4; }
    .vip-notification-item:last-child { border-bottom: 0; }
    .vip-notification-icon { width: 36px; height: 36px; border-radius: 50%; background: #eef9fc; color: #226f82; display: flex; align-items: center; justify-content: center; flex: 0 0 36px; }
    .vip-notification-body strong { display: block; color: #2b2f33; }
    .vip-notification-body span { color: #7f8a93; display: block; margin-top: 4px; }
    .vip-notification-body small { color: #9aa3ab; display: block; margin-top: 6px; }
    .vip-notification-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
    .vip-filter-panel .select2-container { width: 100% !important; }
    .select2-drop, .select2-drop-mask { z-index: 20000 !important; }
    @media (max-width: 991px) { .vip-page-shell { padding: 68px 18px 30px; } }
    @media (max-width: 760px) { .vip-page-shell { padding: 64px 12px 24px; } .vip-filter-grid { grid-template-columns: 1fr; } }
</style>

<div class="vip-page-shell">
    <div class="header">
        <div class="vip-page-head">
            <div>
                <h2>VIP <strong>Notification</strong></h2>
                <p class="text-muted">Recent workflow updates that can be shared with VIP operations teams.</p>
            </div>
            <a href="{{ route('vip.dashboard') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to VIP Dashboard</a>
        </div>
    </div>

    <div class="vip-filter-panel">
        <form method="GET" action="{{ route('vip.notifications') }}">
            <div class="vip-filter-grid">
                <div class="form-group">
                    <label>Filter by Guest</label>
                    <input type="hidden" name="guest_profile_id" class="form-control js-vip-filter-select" value="{{ request('guest_profile_id') }}" data-placeholder="Search guest by name, organisation, email, or phone" data-options='@json($guestFilterOptions)'>
                </div>
                <div class="form-group">
                    <label>Filter by Assigned Staff</label>
                    <input type="hidden" name="staff_user_id" class="form-control js-vip-filter-select" value="{{ request('staff_user_id') }}" data-placeholder="Search staff by name or email" data-options='@json($staffFilterOptions)'>
                </div>
                <div class="vip-header-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Apply</button>
                    <a href="{{ route('vip.notifications') }}" class="btn btn-default"><i class="fa fa-times"></i> Clear</a>
                </div>
            </div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h3><i class="fa fa-bell-o"></i> Notification Feed</h3>
        </div>
        <div class="panel-content">
            <div class="vip-notification-list">
                @forelse($logs as $log)
                    @php
                        $profile = optional(optional($log->workflow)->profile);
                        $guestName = trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'VIP Guest';
                    @endphp
                    <div class="vip-notification-item">
                        <div class="vip-notification-icon"><i class="fa fa-bell-o"></i></div>
                        <div class="vip-notification-body">
                            <strong>{{ $log->action }}</strong>
                            <span>{{ $guestName }}{{ $profile->organisation ? ' - ' . $profile->organisation : '' }}</span>
                            <small>{{ optional($log->created_at)->format('M d, Y H:i') }} by {{ optional($log->user)->name ?: 'System' }}</small>
                            <div class="vip-notification-meta">
                                @if(optional(optional($log->workflow)->concierge)->name)
                                    <span class="label label-info"><i class="fa fa-bell"></i> {{ optional(optional($log->workflow)->concierge)->name }}</span>
                                @endif
                                @foreach(optional($log->workflow)->protocolAssignments ?: [] as $assignment)
                                    @if(optional($assignment->officer)->name)
                                        <span class="label label-default"><i class="fa fa-car"></i> {{ optional($assignment->officer)->name }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="vip-notification-item">
                        <div class="vip-notification-icon"><i class="fa fa-info"></i></div>
                        <div class="vip-notification-body">
                            <strong>No notifications yet</strong>
                            <span>Workflow updates will appear here once activity is logged.</span>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-right">{{ $logs->links() }}</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function ($) {
        function initVipNotificationFilters() {
            if (!$.fn.select2) return;

            $('.js-vip-filter-select').each(function () {
                var $input = $(this);
                var options = $input.data('options') || [];

                if ($input.data('select2')) {
                    $input.select2('destroy');
                }

                $input.select2({
                    width: '100%',
                    data: options,
                    placeholder: $input.data('placeholder') || 'Search',
                    allowClear: true,
                    minimumInputLength: 0,
                    initSelection: function (element, callback) {
                        var selectedId = element.val();
                        if (!selectedId) return;

                        var selected = options.filter(function (option) {
                            return option.id == selectedId;
                        })[0];

                        if (selected) callback(selected);
                    }
                });
            });
        }

        $(function () {
            window.setTimeout(initVipNotificationFilters, 250);
        });
    })(jQuery);
</script>
@endpush
