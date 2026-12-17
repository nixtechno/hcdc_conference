<div class="form-group">
    <label>Title *</label>
    <input type="text" name="title" class="form-control" required>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Speaker</label>
            <input type="text" name="speaker" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Speaker Title</label>
            <input type="text" name="speaker_title" class="form-control">
        </div>
    </div>
</div>
<div class="form-group">
    <label>Speaker Avatar URL</label>
    <input type="text" name="speaker_avatar" class="form-control">
</div>
<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="3"></textarea>
</div>
<div class="form-group">
    <label>YouTube Video ID <small class="text-muted">(e.g. dQw4w9WgXcQ)</small></label>
    <input type="text" name="youtube_id" class="form-control">
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Track</label>
            <input type="text" name="track" class="form-control" placeholder="e.g. Keynote, Fintech, Mobile">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="upcoming">Upcoming</option>
                <option value="live">Live</option>
                <option value="ended">Ended</option>
            </select>
        </div>
    </div>
</div>
