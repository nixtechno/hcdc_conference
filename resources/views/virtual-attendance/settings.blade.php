@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }
@endphp

<style>
    .va-settings-page { padding: 74px 24px 36px; }
    .va-settings-hero,
    .va-settings-card {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,.035);
    }
    .va-settings-hero { padding: 22px; margin-bottom: 18px; }
    .va-settings-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .va-settings-head h2 { margin: 0 0 6px; font-size: 26px; }
    .va-settings-head p { max-width: 720px; margin: 0; color: #687782; line-height: 1.55; }
    .va-settings-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .va-settings-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(160px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }
    .va-settings-stat {
        min-height: 88px;
        padding: 14px;
        border: 1px solid #edf0f2;
        border-radius: 6px;
        background: #fbfcfd;
    }
    .va-settings-stat span { display: block; margin-bottom: 7px; color: #7d8790; font-size: 12px; }
    .va-settings-stat strong { display: block; color: #2b2f33; font-size: 21px; line-height: 1.2; }
    .va-settings-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(280px, .65fr);
        gap: 18px;
        align-items: start;
    }
    .va-settings-card { margin-bottom: 18px; }
    .va-settings-card-head { padding: 17px 18px; border-bottom: 1px solid #edf0f2; }
    .va-settings-card-head h3 { margin: 0; font-size: 17px; }
    .va-settings-card-head p { margin: 6px 0 0; color: #7d8790; font-size: 13px; }
    .va-settings-card-body { padding: 18px; }
    .va-type-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .va-type-tools input { width: min(320px, 100%); }
    .va-type-actions { display: flex; gap: 6px; }
    .va-type-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(160px, 1fr));
        gap: 8px;
    }
    .va-type-option {
        position: relative;
        min-height: 46px;
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        padding: 10px 11px;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        background: #fbfcfd;
        color: #2b2f33;
        cursor: pointer;
        transition: border-color .15s ease, background .15s ease;
    }
    .va-type-option:hover { border-color: #5a67d8; }
    .va-type-option.selected { border-color: #5a67d8; background: #f3f4ff; }
    .va-type-option input { margin: 0; }
    .va-type-option span { overflow: hidden; font-size: 12px; font-weight: 600; text-overflow: ellipsis; }
    .va-policy-list { display: grid; gap: 12px; }
    .va-policy-item { display: flex; align-items: flex-start; gap: 10px; padding-bottom: 12px; border-bottom: 1px solid #edf0f2; }
    .va-policy-item:last-child { padding-bottom: 0; border-bottom: 0; }
    .va-policy-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 34px;
        border-radius: 50%;
        background: #edf2ff;
        color: #4c51bf;
    }
    .va-policy-item strong, .va-policy-item span { display: block; }
    .va-policy-item strong { color: #2b2f33; font-size: 13px; }
    .va-policy-item span { margin-top: 3px; color: #7d8790; font-size: 12px; line-height: 1.5; }
    .va-settings-note { margin-top: 12px; padding: 11px 12px; border-left: 3px solid #319db5; background: #f2fbfd; color: #52636d; font-size: 12px; line-height: 1.55; }
    @media (max-width: 1100px) {
        .va-settings-grid { grid-template-columns: 1fr; }
        .va-type-grid { grid-template-columns: repeat(2, minmax(160px, 1fr)); }
    }
    @media (max-width: 720px) {
        .va-settings-page { padding: 64px 12px 24px; }
        .va-settings-summary, .va-type-grid { grid-template-columns: 1fr; }
        .va-settings-actions, .va-settings-actions .btn { width: 100%; }
        .va-type-tools { align-items: stretch; flex-direction: column; }
        .va-type-tools input { width: 100%; }
    }
</style>

<div class="va-settings-page">
    <div class="va-settings-hero">
        <div class="va-settings-head">
            <div>
                <h2>Virtual Attendance <strong>Settings</strong></h2>
                <p>Choose which Bcommz profile categories are automatically provisioned as virtual attendees. New and updated eligible profiles are synchronized immediately.</p>
            </div>
            <div class="va-settings-actions">
                <a href="{{ route('va.dashboard') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Dashboard</a>
                <button type="submit" form="va-settings-form" class="btn btn-primary"><i class="fa fa-save"></i> Save &amp; Synchronize</button>
            </div>
        </div>

        <div class="va-settings-summary">
            <div class="va-settings-stat">
                <span><i class="fa fa-folder-open"></i> Project Scope</span>
                <strong>{{ optional($projects->firstWhere('id', $selectedProjectId))->name ?: 'All projects' }}</strong>
            </div>
            <div class="va-settings-stat">
                <span><i class="fa fa-tags"></i> Selected Profile Types</span>
                <strong>{{ count($selectedTypes) }}</strong>
            </div>
            <div class="va-settings-stat">
                <span><i class="fa fa-users"></i> Linked Virtual Attendees</span>
                <strong>{{ number_format($linkedProfiles) }}</strong>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form id="va-settings-form" action="{{ route('va.settings.update') }}" method="POST">
        @csrf
        <div class="va-settings-grid">
            <div>
                <section class="va-settings-card">
                    <div class="va-settings-card-head">
                        <h3><i class="fa fa-filter"></i> Profile Eligibility</h3>
                        <p>Every checked profile type will automatically appear in the Virtual Attendance attendees dashboard.</p>
                    </div>
                    <div class="va-settings-card-body">
                        <div class="form-group">
                            <label>Project</label>
                            <select name="selected_project_id" class="form-control">
                                <option value="">All Bcommz projects</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ (string) $selectedProjectId === (string) $project->id ? 'selected' : '' }}>
                                        {{ $project->name ?: $project->short_name ?: 'Project #' . $project->id }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Limit automatic provisioning to one project, or leave this on all projects.</small>
                        </div>

                        <div class="form-group">
                            <label>Eligible Profile Types</label>
                            <div class="va-type-tools">
                                <input type="search" class="form-control js-type-search" placeholder="Search profile types…">
                                <div class="va-type-actions">
                                    <button type="button" class="btn btn-sm btn-default js-select-all">Select all</button>
                                    <button type="button" class="btn btn-sm btn-default js-clear-all">Clear</button>
                                </div>
                            </div>
                            <div class="va-type-grid">
                                @forelse($profileTypes as $type)
                                    @php $checked = in_array(strtoupper(trim($type)), array_map('strtoupper', $selectedTypes)); @endphp
                                    <label class="va-type-option {{ $checked ? 'selected' : '' }}" data-type="{{ strtolower($type) }}">
                                        <input type="checkbox" name="profile_types[]" value="{{ strtoupper(trim($type)) }}" {{ $checked ? 'checked' : '' }}>
                                        <span>{{ strtoupper($type) }}</span>
                                    </label>
                                @empty
                                    <span class="text-muted">No Bcommz profile types are available yet.</span>
                                @endforelse
                            </div>
                            <div class="va-settings-note">
                                At least one profile type must be selected. Deselecting a type stops future automatic additions; it does not delete attendees already provisioned.
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside>
                <section class="va-settings-card">
                    <div class="va-settings-card-head">
                        <h3><i class="fa fa-bolt"></i> Provisioning Policy</h3>
                        <p>What happens when a matching Bcommz profile is saved.</p>
                    </div>
                    <div class="va-settings-card-body">
                        <div class="va-policy-list">
                            <div class="va-policy-item">
                                <span class="va-policy-icon"><i class="fa fa-check"></i></span>
                                <div><strong>Automatic dashboard entry</strong><span>The profile is created or updated in Virtual Attendance without duplication.</span></div>
                            </div>
                            <div class="va-policy-item">
                                <span class="va-policy-icon"><i class="fa fa-shield"></i></span>
                                <div><strong>Access enabled</strong><span>The attendee is marked verified and paid because access is organiser-managed.</span></div>
                            </div>
                            <div class="va-policy-item">
                                <span class="va-policy-icon"><i class="fa fa-qrcode"></i></span>
                                <div><strong>QR pass generated</strong><span>A unique attendee credential is generated automatically.</span></div>
                            </div>
                            <div class="va-policy-item">
                                <span class="va-policy-icon"><i class="fa fa-refresh"></i></span>
                                <div><strong>Existing profiles synchronized</strong><span>Saving these settings immediately imports all matching profiles.</span></div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="va-settings-card">
                    <div class="va-settings-card-head">
                        <h3><i class="fa fa-line-chart"></i> Current Reach</h3>
                    </div>
                    <div class="va-settings-card-body">
                        <p style="margin:0;color:#687782;line-height:1.6;">
                            <strong style="display:block;color:#2b2f33;font-size:24px;">{{ number_format($eligibleProfiles) }}</strong>
                            existing Bcommz profile{{ $eligibleProfiles === 1 ? '' : 's' }} currently match this policy.
                        </p>
                    </div>
                </section>
            </aside>
        </div>
    </form>
</div>

<script>
(function () {
    var options = $('.va-type-option');
    var search = $('.js-type-search');

    function refreshSelected() {
        options.each(function () {
            $(this).toggleClass('selected', $(this).find('input').is(':checked'));
        });
    }

    options.on('change', 'input', refreshSelected);
    search.on('input', function () {
        var term = String($(this).val() || '').toLowerCase();
        options.each(function () {
            $(this).toggle($(this).data('type').indexOf(term) !== -1);
        });
    });
    $('.js-select-all').on('click', function () {
        options.filter(':visible').find('input').prop('checked', true);
        refreshSelected();
    });
    $('.js-clear-all').on('click', function () {
        options.find('input').prop('checked', false);
        refreshSelected();
    });
})();
</script>
@endsection
