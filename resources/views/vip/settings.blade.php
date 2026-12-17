@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }

    $selectedTypes = $settings->guest_profile_types ?: [];
    // $roles is passed from the controller via VipRole::appRoles()
@endphp

<style>
    .vip-settings-page { padding: 74px 24px 36px; }
    .vip-settings-hero {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .035);
    }
    .vip-settings-head,
    .vip-card-head,
    .vip-user-head,
    .vip-checklist-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .vip-settings-head h2 { margin: 0 0 6px; font-size: 26px; line-height: 1.2; }
    .vip-settings-head p { margin: 0; color: #687782; }
    .vip-settings-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end; }
    .vip-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(150px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }
    .vip-summary {
        border: 1px solid #edf0f2;
        border-radius: 6px;
        padding: 14px;
        background: #fbfcfd;
        min-height: 86px;
    }
    .vip-summary span { display: block; color: #7d8790; font-size: 12px; margin-bottom: 6px; }
    .vip-summary strong { display: block; color: #2b2f33; font-size: 18px; line-height: 1.25; }
    .vip-summary i { color: #319db5; margin-right: 5px; }
    .vip-settings-grid {
        display: grid;
        grid-template-columns: minmax(320px, .95fr) minmax(420px, 1.25fr);
        gap: 18px;
        align-items: start;
    }
    .vip-card {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, .03);
    }
    .vip-card-head { padding: 16px 18px; border-bottom: 1px solid #edf0f2; }
    .vip-card-head h3 { margin: 0; font-size: 16px; line-height: 1.3; }
    .vip-card-head p { margin: 5px 0 0; color: #7d8790; }
    .vip-card-body { padding: 18px; }
    .vip-form-grid { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 12px; }
    .vip-form-grid .form-group { margin-bottom: 0; }
    .vip-span { grid-column: 1 / -1; }
    .vip-pill-grid { display: grid; grid-template-columns: repeat(2, minmax(150px, 1fr)); gap: 8px; }
    .vip-pill {
        border: 1px solid #edf0f2;
        border-radius: 5px;
        padding: 9px 10px;
        background: #fbfcfd;
        color: #2b2f33;
        min-height: 38px;
    }
    .vip-pill input { margin-right: 6px; }
    .vip-checklist { display: grid; gap: 10px; }
    .vip-checklist-row {
        align-items: center;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        background: #fbfcfd;
        padding: 10px;
    }
    .vip-checklist-handle {
        width: 34px;
        height: 34px;
        border-radius: 5px;
        background: #eef3f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #687782;
        flex: 0 0 34px;
    }
    .vip-checklist-input { flex: 1 1 260px; min-width: 220px; }
    .vip-checklist-actions { display: flex; gap: 6px; flex-wrap: wrap; }
    .vip-access-grid { display: grid; grid-template-columns: repeat(3, minmax(150px, 1fr)); gap: 8px; }
    .vip-access-grid label { margin-bottom: 0; }
    .vip-user-row { border-top: 1px solid #edf0f2; padding: 16px 0; }
    .vip-user-row:first-child { border-top: 0; padding-top: 0; }
    .vip-user-head { align-items: center; margin-bottom: 12px; }
    .vip-user-meta strong { display: block; color: #2b2f33; }
    .vip-muted { color: #7f8a93; font-size: 12px; }
    .vip-card .select2-container { width: 100% !important; }
    @media (max-width: 1180px) {
        .vip-settings-grid { grid-template-columns: 1fr; }
        .vip-summary-grid { grid-template-columns: repeat(2, minmax(150px, 1fr)); }
    }
    @media (max-width: 720px) {
        .vip-settings-page { padding: 64px 12px 24px; }
        .vip-summary-grid, .vip-form-grid, .vip-pill-grid, .vip-access-grid { grid-template-columns: 1fr; }
        .vip-settings-actions, .vip-settings-actions .btn, .vip-checklist-actions, .vip-checklist-actions .btn { width: 100%; }
    }
</style>

<div class="vip-settings-page">
    <div class="vip-settings-hero">
        <div class="vip-settings-head">
            <div>
                <h2>VIP <strong>Settings</strong></h2>
                <p>Configure the operating model for VIP guest intake, timeline movement, teams, and concierge app access.</p>
            </div>
            <div class="vip-settings-actions">
                <a href="{{ route('vip.dashboard') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to VIP Dashboard</a>
                <button type="submit" form="vip-settings-form" class="btn btn-primary"><i class="fa fa-save"></i> Save Core Settings</button>
            </div>
        </div>
        <div class="vip-summary-grid">
            <div class="vip-summary"><span><i class="fa fa-ioxhost"></i> Active Project</span><strong>{{ optional($projects->firstWhere('id', $selectedProjectId))->name ?: 'Not selected' }}</strong></div>
            <div class="vip-summary"><span><i class="fa fa-users"></i> Profile Types</span><strong>{{ count($selectedTypes) ?: 'All' }}</strong></div>
            <div class="vip-summary"><span><i class="fa fa-list-ol"></i> Checklist Steps</span><strong>{{ count($timelineChecklist) }}</strong></div>
            <div class="vip-summary"><span><i class="fa fa-mobile"></i> App Functions</span><strong>{{ count($appCapabilities) }}</strong></div>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="vip-settings-grid">
        <div>
            <form id="vip-settings-form" action="{{ route('vip.settings.update') }}" method="POST">
                @csrf
                <div class="vip-card">
                    <div class="vip-card-head">
                        <div>
                            <h3><i class="fa fa-sliders"></i> Workflow Scope</h3>
                            <p>Control which project and profile categories feed Guest Management.</p>
                        </div>
                    </div>
                    <div class="vip-card-body">
                        <div class="form-group">
                            <label>Project</label>
                            <select name="selected_project_id" class="form-control" required>
                                <option value="">Select project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ (string) $selectedProjectId === (string) $project->id ? 'selected' : '' }}>
                                        {{ $project->name ?: $project->short_name ?: 'Project #' . $project->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Guest Management Profile Types</label>
                            <div class="vip-pill-grid">
                                @forelse($profileTypes as $type)
                                    <label class="vip-pill">
                                        <input type="checkbox" name="guest_profile_types[]" value="{{ $type }}" {{ in_array($type, $selectedTypes) ? 'checked' : '' }}>
                                        {{ $type }}
                                    </label>
                                @empty
                                    <span class="vip-muted">No profile types found for this project yet.</span>
                                @endforelse
                            </div>
                            <small class="text-muted">Leave all unchecked to allow every profile type.</small>
                        </div>
                    </div>
                </div>

                <div class="vip-card">
                    <div class="vip-card-head">
                        <div>
                            <h3><i class="fa fa-list-ol"></i> Timeline Movement Checklist</h3>
                            <p>Add, edit, delete, and order the statuses used across VIP movement tracking.</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary js-add-checklist"><i class="fa fa-plus"></i> Add Step</button>
                    </div>
                    <div class="vip-card-body">
                        <div class="vip-checklist js-checklist">
                            @foreach($timelineChecklist as $status)
                                <div class="vip-checklist-row">
                                    <span class="vip-checklist-handle"><i class="fa fa-bars"></i></span>
                                    <input type="text" name="timeline_checklist[]" class="form-control vip-checklist-input" value="{{ $status }}" required list="vip-status-suggestions">
                                    <div class="vip-checklist-actions">
                                        <button type="button" class="btn btn-xs btn-default js-move-up" title="Move up"><i class="fa fa-arrow-up"></i></button>
                                        <button type="button" class="btn btn-xs btn-default js-move-down" title="Move down"><i class="fa fa-arrow-down"></i></button>
                                        <button type="button" class="btn btn-xs btn-danger js-delete-step" title="Delete"><i class="fa fa-trash"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <datalist id="vip-status-suggestions">
                            @foreach($statusOptions as $status)
                                <option value="{{ $status }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
            </form>

            <div class="vip-card">
                <div class="vip-card-head">
                    <div>
                        <h3><i class="fa fa-user-plus"></i> Create Team Member</h3>
                        <p>Create a staff account. Role determines what the member can access.</p>
                    </div>
                </div>
                <div class="vip-card-body">
                    {{-- Role legend --}}
                    <div style="background:#f8f9fa;border:1px solid #e6e9ed;border-radius:5px;padding:12px 14px;margin-bottom:16px;font-size:12px;line-height:1.7;">
                        <strong style="display:block;margin-bottom:6px;font-size:13px;"><i class="fa fa-info-circle text-info"></i> Role Permissions</strong>
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:4px 20px;">
                            <span><strong>Concierge</strong> — hotel management, status updates</span>
                            <span><strong>Concierge Lead</strong> — Concierge + assign concierge to guests</span>
                            <span><strong>Protocol Officer</strong> — flight &amp; protocol management, status updates</span>
                            <span><strong>Protocol Lead</strong> — Protocol Officer + assign protocol officers</span>
                            <span><strong>Hotel Officer</strong> — hotel management only</span>
                            <span><strong>Director</strong> — full access including approvals &amp; settings</span>
                        </div>
                    </div>
                    <form action="{{ route('vip.settings.concierge-users.store') }}" method="POST">
                        @csrf
                        <div class="vip-form-grid">
                            <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
                            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="">Select role…</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top:12px;">
                            <label>Allowed Concierge App Functions</label>
                            <div class="vip-access-grid">
                                @foreach($appCapabilities as $key => $label)
                                    <label class="vip-pill"><input type="checkbox" name="app_capabilities[]" value="{{ $key }}" {{ in_array($key, old('app_capabilities', [])) ? 'checked' : '' }}> {{ $label }}</label>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Create Member</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="vip-card">
            <div class="vip-card-head">
                <div>
                    <h3><i class="fa fa-users"></i> Team Members &amp; App Access</h3>
                    <p>Update role and permitted app functions for each VIP operations team member.</p>
                </div>
            </div>
            <div class="vip-card-body">
                @forelse($teamMembers as $member)
                    @php
                        $memberSetting      = $member->vipTeamMemberSetting;
                        $memberCapabilities = $memberSetting ? ($memberSetting->app_capabilities ?: []) : [];
                        $memberRole         = optional($member->roles->first())->name ?: '';
                    @endphp
                    <div class="vip-user-row">
                        <form action="{{ route('vip.settings.team-members.update', $member->id) }}" method="POST">
                            @csrf
                            <div class="vip-user-head">
                                <div class="vip-user-meta">
                                    <strong>{{ $member->name }}</strong>
                                    <span class="vip-muted">{{ $member->email }}</span>
                                    @if($memberRole)
                                        <span class="label label-default" style="margin-top:3px;display:inline-block;">{{ $memberRole }}</span>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-save"></i> Save</button>
                            </div>
                            <div class="vip-form-grid">
                                <div class="form-group">
                                    <label>Role</label>
                                    <select name="role" class="form-control" required>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ $memberRole === $role ? 'selected' : '' }}>{{ $role }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top:10px;">
                                <label>Allowed App Functions</label>
                                <div class="vip-access-grid">
                                    @foreach($appCapabilities as $key => $label)
                                        <label class="vip-pill">
                                            <input type="checkbox" name="app_capabilities[]" value="{{ $key }}" {{ in_array($key, $memberCapabilities) ? 'checked' : '' }}>
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">No VIP team members have been created yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var checklist = document.querySelector('.js-checklist');
        var addButton = document.querySelector('.js-add-checklist');

        function createRow(value) {
            var row = document.createElement('div');
            row.className = 'vip-checklist-row';
            row.innerHTML = [
                '<span class="vip-checklist-handle"><i class="fa fa-bars"></i></span>',
                '<input type="text" name="timeline_checklist[]" class="form-control vip-checklist-input" value="' + (value || '') + '" required list="vip-status-suggestions">',
                '<div class="vip-checklist-actions">',
                '<button type="button" class="btn btn-xs btn-default js-move-up" title="Move up"><i class="fa fa-arrow-up"></i></button>',
                '<button type="button" class="btn btn-xs btn-default js-move-down" title="Move down"><i class="fa fa-arrow-down"></i></button>',
                '<button type="button" class="btn btn-xs btn-danger js-delete-step" title="Delete"><i class="fa fa-trash"></i></button>',
                '</div>'
            ].join('');
            return row;
        }

        if (addButton && checklist) {
            addButton.addEventListener('click', function () {
                var row = createRow('');
                checklist.appendChild(row);
                row.querySelector('input').focus();
            });
        }

        document.addEventListener('click', function (event) {
            var row = event.target.closest('.vip-checklist-row');
            if (!row || !checklist) return;

            if (event.target.closest('.js-delete-step')) {
                if (checklist.querySelectorAll('.vip-checklist-row').length > 1) {
                    row.parentNode.removeChild(row);
                } else {
                    row.querySelector('input').value = '';
                    row.querySelector('input').focus();
                }
            }

            if (event.target.closest('.js-move-up') && row.previousElementSibling) {
                checklist.insertBefore(row, row.previousElementSibling);
            }

            if (event.target.closest('.js-move-down') && row.nextElementSibling) {
                checklist.insertBefore(row.nextElementSibling, row);
            }
        });
    })();
</script>
@endpush
