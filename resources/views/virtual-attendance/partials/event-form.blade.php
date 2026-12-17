<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" class="form-control" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="draft">Draft</option>
                <option value="upcoming">Upcoming</option>
                <option value="live">Live</option>
                <option value="ended">Ended</option>
            </select>
        </div>
    </div>
</div>
<div class="form-group">
    <label>Tagline</label>
    <input type="text" name="tagline" class="form-control">
</div>
<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="3"></textarea>
</div>
<div class="form-group">
    <label>Cover Image URL</label>
    <input type="text" name="cover_image" class="form-control">
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="Virtual">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Organizer</label>
            <input type="text" name="organizer" class="form-control">
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Ticket Price</label>
            <input type="number" name="ticket_price" class="form-control" value="0" min="0" step="0.01">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Currency</label>
            <input type="text" name="currency" class="form-control" value="NGN" maxlength="10">
        </div>
    </div>
</div>
<div class="form-group">
    <label>Tags <small class="text-muted">(comma-separated)</small></label>
    <input type="text" name="tags" class="form-control" placeholder="Technology, Innovation, Africa">
</div>
