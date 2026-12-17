<div class="form-group">
    <label>Existing Profile</label>
    @php
        $profileOptions = $availableProfiles->map(function ($profile) {
            $profileName = trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'Profile #' . $profile->id;
            $profileDetails = array_filter([
                $profile->type,
                $profile->organisation,
                $profile->position,
                $profile->email,
                $profile->contactnumber,
            ]);

            return [
                'id' => (string) $profile->id,
                'text' => $profileName . (!empty($profileDetails) ? ' - ' . implode(' | ', $profileDetails) : ''),
            ];
        })->values();
        $selectedProfile = $profileOptions->firstWhere('id', (string) old('profile_id'));
    @endphp
    <input
        type="hidden"
        name="profile_id"
        class="form-control js-vip-profile-select"
        value="{{ old('profile_id') }}"
        data-placeholder="Search by name, organisation, email, or phone"
        data-options='@json($profileOptions)'
        data-selected-text="{{ $selectedProfile['text'] ?? '' }}"
        required
    >
    @if($availableProfiles->isEmpty())
        <small class="text-danger">No available profiles found. Create a profile first, or remove an existing VIP workflow assignment.</small>
    @else
        <small class="text-muted">Shows created profiles in the active project that are not already assigned to the VIP workflow.</small>
    @endif
</div>

<div class="vip-modal-grid">
    <div class="form-group">
        <label>Priority</label>
        <select name="priority_level" class="form-control">
            <option value="">Set later</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority }}" {{ old('priority_level') === $priority ? 'selected' : '' }}>{{ $priority }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control" required>
            @foreach($statusOptions as $status)
                <option value="{{ $status }}" {{ old('status', \App\Constants\VipStatus::REGISTERED) === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
</div>
