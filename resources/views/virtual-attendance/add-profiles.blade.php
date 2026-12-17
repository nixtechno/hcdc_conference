@extends('layouts.master')

@section('content')
@php
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag;
    }
@endphp

<style>
    .va-add-page { padding: 74px 24px 36px; }
    .va-add-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }
    .va-add-head h2 { margin: 0 0 6px; }
    .va-add-head p { max-width: 720px; margin: 0; color: #687782; line-height: 1.55; }
    .va-add-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .va-filter-card, .va-profile-card {
        background: #fff;
        border: 1px solid #e6e9ed;
        border-radius: 6px;
        box-shadow: 0 1px 2px rgba(0,0,0,.035);
    }
    .va-filter-card { padding: 16px; margin-bottom: 16px; }
    .va-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.4fr) minmax(180px, .8fr) minmax(180px, .8fr) auto;
        gap: 10px;
        align-items: end;
    }
    .va-filter-grid .form-group { margin-bottom: 0; }
    .va-filter-buttons { display: flex; gap: 7px; }
    .va-profile-card { overflow: hidden; }
    .va-profile-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 14px 16px;
        border-bottom: 1px solid #edf0f2;
        background: #fbfcfd;
    }
    .va-profile-toolbar p { margin: 0; color: #687782; font-size: 13px; }
    .va-table-wrap { width: 100%; overflow-x: auto; }
    .va-profile-table { min-width: 880px; margin: 0; }
    .va-profile-table td, .va-profile-table th { vertical-align: middle !important; }
    .va-check-cell { width: 46px; text-align: center; }
    .va-person { display: flex; align-items: center; gap: 10px; }
    .va-avatar {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        border-radius: 50%;
        background: #edf2ff;
        color: #4c51bf;
        font-size: 12px;
        font-weight: 700;
    }
    .va-person strong, .va-person small { display: block; }
    .va-person small { margin-top: 2px; color: #7d8790; }
    .va-type-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 12px;
        background: #edf2ff;
        color: #4c51bf;
        font-size: 11px;
        font-weight: 600;
    }
    .va-empty { padding: 42px 18px !important; }
    .va-pagination { padding: 14px 16px; border-top: 1px solid #edf0f2; }
    @media (max-width: 980px) {
        .va-filter-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 640px) {
        .va-add-page { padding: 64px 12px 24px; }
        .va-filter-grid { grid-template-columns: 1fr; }
        .va-add-actions, .va-add-actions .btn, .va-filter-buttons, .va-filter-buttons .btn { width: 100%; }
    }
</style>

<div class="va-add-page">
    <div class="va-add-head">
        <div>
            <h2>Add <strong>Attendees</strong></h2>
            <p>Select existing Bcommz profiles and grant them Virtual Attendance access. Admin additions can include any profile type, independent of the automatic eligibility settings.</p>
        </div>
        <div class="va-add-actions">
            <a href="{{ route('profiles.create') }}" class="btn btn-default">
                <i class="fa fa-plus"></i> Create Bcommz Profile
            </a>
            <a href="{{ route('va.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Attendees
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('va.attendees.add') }}" class="va-filter-card">
        <div class="va-filter-grid">
            <div class="form-group">
                <label>Search Profiles</label>
                <input type="search" name="q" class="form-control" value="{{ request('q') }}"
                       placeholder="Name, email, organisation or job title">
            </div>
            <div class="form-group">
                <label>Project</label>
                <select name="project_id" class="form-control">
                    <option value="">All projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ (string) $selectedProjectId === (string) $project->id ? 'selected' : '' }}>
                            {{ $project->name ?: $project->short_name ?: 'Project #' . $project->id }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Profile Type</label>
                <select name="type" class="form-control">
                    <option value="">All profile types</option>
                    @foreach($profileTypes as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="va-filter-buttons">
                <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Filter</button>
                <a href="{{ route('va.attendees.add', ['project_id' => '']) }}" class="btn btn-default">Clear</a>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('va.attendees.store') }}" id="add-attendees-form">
        @csrf
        <div class="va-profile-card">
            <div class="va-profile-toolbar">
                <p>
                    <strong>{{ number_format($profiles->total()) }}</strong>
                    available profile{{ $profiles->total() === 1 ? '' : 's' }}
                </p>
                <button type="submit" class="btn btn-success js-add-selected" disabled>
                    <i class="fa fa-user-plus"></i> Add Selected
                    <span class="js-selected-count"></span>
                </button>
            </div>

            <div class="va-table-wrap">
                <table class="table table-hover va-profile-table">
                    <thead>
                        <tr>
                            <th class="va-check-cell">
                                <input type="checkbox" class="js-select-page" title="Select all profiles on this page">
                            </th>
                            <th>Profile</th>
                            <th>Type</th>
                            <th>Organisation</th>
                            <th>Position</th>
                            <th>Project</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profiles as $profile)
                            @php
                                $name = trim($profile->firstname . ' ' . $profile->lastname);
                                $initials = strtoupper(substr($profile->firstname, 0, 1) . substr($profile->lastname, 0, 1));
                            @endphp
                            <tr>
                                <td class="va-check-cell">
                                    <input type="checkbox" name="profile_ids[]" value="{{ $profile->id }}" class="js-profile-check">
                                </td>
                                <td>
                                    <div class="va-person">
                                        <span class="va-avatar">{{ $initials ?: 'VA' }}</span>
                                        <div>
                                            <strong>{{ $name ?: $profile->email }}</strong>
                                            <small>{{ $profile->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="va-type-badge">{{ $profile->type ?: 'UNSPECIFIED' }}</span></td>
                                <td>{{ $profile->organisation ?: '—' }}</td>
                                <td>{{ $profile->position ?: '—' }}</td>
                                <td>{{ optional($profile->project)->name ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted va-empty">
                                    <i class="fa fa-check-circle" style="display:block;font-size:26px;margin-bottom:8px;color:#38a169;"></i>
                                    No available profiles match these filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($profiles->hasPages())
                <div class="va-pagination">{{ $profiles->links() }}</div>
            @endif
        </div>
    </form>
</div>

<script>
(function () {
    var checks = $('.js-profile-check');
    var selectPage = $('.js-select-page');
    var submit = $('.js-add-selected');
    var countLabel = $('.js-selected-count');

    function refreshSelection() {
        var selected = checks.filter(':checked').length;
        submit.prop('disabled', selected === 0);
        countLabel.text(selected ? '(' + selected + ')' : '');
        selectPage.prop('checked', checks.length > 0 && selected === checks.length);
        selectPage.prop('indeterminate', selected > 0 && selected < checks.length);
    }

    selectPage.on('change', function () {
        checks.prop('checked', $(this).is(':checked'));
        refreshSelection();
    });
    checks.on('change', refreshSelection);
    refreshSelection();
})();
</script>
@endsection
