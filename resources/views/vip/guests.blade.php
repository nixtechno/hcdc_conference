@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }
    $priorities = ['VVIP', 'VIP', 'Delegate'];
@endphp

<style>
    .vip-page-shell { padding: 74px 24px 36px; }
    .vip-page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
    .vip-table-wrap { width: 100%; overflow-x: auto; }
    .vip-table { min-width: 920px; margin-bottom: 0; }
    .vip-muted { display: block; color: #7f8a93; font-size: 12px; margin-top: 3px; }
    .vip-modal-grid { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 12px; }
    .vip-modal-grid .form-group { margin-bottom: 0; }
    .modal { z-index: 1060; }
    .modal-backdrop { z-index: 1050; }
    .vip-header-icon { height: 20px; width: 20px; margin-right: 8px; vertical-align: text-bottom; object-fit: contain; }
    .vip-btn-icon { height: 14px; width: 14px; margin-right: 4px; vertical-align: middle; object-fit: contain; }
    .vip-page-shell .select2-container,
    #modal-add-guest .select2-container { width: 100% !important; }
    .select2-drop,
    .select2-drop-mask { z-index: 20000 !important; }
    .select2-search input { width: 100% !important; }
    @media (max-width: 991px) { .vip-page-shell { padding: 68px 18px 30px; } }
    @media (max-width: 640px) { .vip-page-shell { padding: 64px 12px 24px; } .vip-modal-grid { grid-template-columns: 1fr; } }
</style>

<div class="vip-page-shell">
    <div class="header">
        <div class="vip-page-head">
            <div>
                <h2>Guest <strong>Management</strong></h2>
                <p class="text-muted">Select from created profiles and maintain VIP workflow priority.</p>
            </div>
            <div>
                <a href="{{ route('vip.dashboard') }}" class="btn btn-default">
                    <img src="{{ asset('assets2/wp-content/plugins/js_composer/assets/images/icons/arrow.png') }}" class="vip-btn-icon" style="transform: rotate(180deg)"> Back to VIP Dashboard
                </a>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-add-guest">
                    <img src="{{ asset('public/addnewitem.svg') }}" class="vip-btn-icon" style="filter: brightness(0) invert(1)"> Add Guest
                </button>
            </div>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="panel">
        <div class="panel-header"><h3><i class="fa fa-users"></i> VIP Guests</h3></div>
        <div class="panel-content">
            <div class="vip-table-wrap">
                <table class="table table-hover vip-table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Organisation</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workflows as $workflow)
                            @php($profile = $workflow->profile)
                            <tr>
                                <td>
                                    <strong>{{ trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'No profile' }}</strong>
                                    <span class="vip-muted">{{ $profile->position ?? 'No position' }}</span>
                                </td>
                                <td>{{ $profile->organisation ?? 'Not provided' }}</td>
                                <td>
                                    {{ $profile->contactnumber ?? 'No phone' }}
                                    <span class="vip-muted">{{ $profile->email ?? 'No email' }}</span>
                                </td>
                                <td><span class="label label-primary">{{ $workflow->status }}</span></td>
                                <td>{{ $workflow->priority_level ?: 'Pending' }}</td>
                                <td class="text-right">
                                    <a href="{{ route('vip.show', $workflow->id) }}" class="btn btn-sm btn-info">Open</a>
                                    <button type="button" class="btn btn-sm btn-default" data-toggle="modal" data-target="#modal-edit-guest-{{ $workflow->id }}">Edit</button>
                                </td>
                            </tr>

                        @empty
                            <tr><td colspan="6" class="text-center text-muted">No VIP guests have been created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="text-right">{{ $workflows->links() }}</div>
        </div>
    </div>
</div>

@foreach($workflows as $workflow)
    @php($profile = $workflow->profile)
    <div class="modal fade" id="modal-edit-guest-{{ $workflow->id }}" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('vip.guest.update', $workflow->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Edit VIP Guest</h4>
                    </div>
                    <div class="modal-body">
                        @include('vip.partials.guest-form', ['profile' => $profile, 'workflow' => $workflow, 'statusOptions' => $statusOptions, 'priorities' => $priorities])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="modal-add-guest" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('vip.guests.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Add Existing Profile to VIP Workflow</h4>
                </div>
                <div class="modal-body">
                    @include('vip.partials.guest-picker-form', ['availableProfiles' => $availableProfiles, 'statusOptions' => $statusOptions, 'priorities' => $priorities])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" {{ $availableProfiles->isEmpty() ? 'disabled' : '' }}>Add to VIP Workflow</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function ($) {
        function initVipProfileSelect() {
            if (!$.fn.select2) {
                return;
            }

            if ($.fn.modal && $.fn.modal.Constructor) {
                $.fn.modal.Constructor.prototype.enforceFocus = function () {};
            }

            $('.js-vip-profile-select').each(function () {
                var $select = $(this);
                var profileOptions = $select.data('options') || [];
                var selectedText = $select.data('selected-text');

                if ($select.data('select2')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    width: '100%',
                    placeholder: $select.data('placeholder') || 'Search and select a created profile',
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    minimumInputLength: 0,
                    data: profileOptions,
                    initSelection: function (element, callback) {
                        var selectedId = element.val();

                        if (!selectedId) {
                            return;
                        }

                        var selected = profileOptions.filter(function (option) {
                            return option.id == selectedId;
                        })[0];

                        if (selected) {
                            callback(selected);
                            return;
                        }

                        if (selectedText) {
                            callback({ id: selectedId, text: selectedText });
                        }
                    },
                    dropdownCssClass: 'vip-select2-dropdown'
                });
            });
        }

        $(function () {
            window.setTimeout(initVipProfileSelect, 350);
        });

        $(document).on('shown.bs.modal shown', '#modal-add-guest', function () {
            window.setTimeout(initVipProfileSelect, 75);
        });

        $(document).on('select2-open', '.js-vip-profile-select', function () {
            window.setTimeout(function () {
                $('.select2-drop-active').css('z-index', 20000);
                $('.select2-drop-active .select2-input').trigger('focus');
            }, 0);
        });
    })(jQuery);
</script>
@endpush
