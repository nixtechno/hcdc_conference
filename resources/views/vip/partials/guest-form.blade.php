<div class="vip-modal-grid">
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', optional($profile)->title) }}" placeholder="Mr, Dr, HE">
    </div>
    <div class="form-group">
        <label>Priority</label>
        <select name="priority_level" class="form-control">
            <option value="">Set later</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority }}" {{ old('priority_level', optional($workflow)->priority_level) === $priority ? 'selected' : '' }}>{{ $priority }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>First Name</label>
        <input type="text" name="firstname" class="form-control" required value="{{ old('firstname', optional($profile)->firstname) }}">
    </div>
    <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="lastname" class="form-control" required value="{{ old('lastname', optional($profile)->lastname) }}">
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', optional($profile)->email) }}">
    </div>
    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="contactnumber" class="form-control" value="{{ old('contactnumber', optional($profile)->contactnumber) }}">
    </div>
    <div class="form-group">
        <label>Organisation</label>
        <input type="text" name="organisation" class="form-control" value="{{ old('organisation', optional($profile)->organisation) }}">
    </div>
    <div class="form-group">
        <label>Position</label>
        <input type="text" name="position" class="form-control" value="{{ old('position', optional($profile)->position) }}">
    </div>
    <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', optional($profile)->location) }}">
    </div>
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control" required>
            @foreach($statusOptions as $status)
                <option value="{{ $status }}" {{ old('status', optional($workflow)->status ?: \App\Constants\VipStatus::REGISTERED) === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
</div>
