@if($module === 'flights')
    <div class="vip-modal-grid">
        <div class="form-group">
            <label>Airline</label>
            <input type="text" name="airline" class="form-control" required value="{{ old('airline', optional(optional($workflow)->flightDetails)->airline) }}">
        </div>
        <div class="form-group">
            <label>Flight Number</label>
            <input type="text" name="flight_number" class="form-control" required value="{{ old('flight_number', optional(optional($workflow)->flightDetails)->flight_number) }}">
        </div>
        <div class="form-group">
            <label>Arrival Time</label>
            <input type="datetime-local" name="arrival_time" class="form-control" required value="{{ old('arrival_time', optional(optional(optional($workflow)->flightDetails)->arrival_time)->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="form-group">
            <label>Departure Time</label>
            <input type="datetime-local" name="departure_time" class="form-control" required value="{{ old('departure_time', optional(optional(optional($workflow)->flightDetails)->departure_time)->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="form-group">
            <label>Visa / Immigration Status</label>
            <input type="text" name="visa_status" class="form-control" value="{{ old('visa_status', optional(optional($workflow)->flightDetails)->visa_status) }}">
        </div>
    </div>
@elseif($module === 'hotels')
    @php($currentMealPlan = old('meal_plan', optional(optional($workflow)->hotelBooking)->meal_plan))
    <div class="vip-modal-grid">
        <div class="form-group">
            <label>Hotel Name</label>
            <input type="text" name="hotel_name" class="form-control" required value="{{ old('hotel_name', optional(optional($workflow)->hotelBooking)->hotel_name) }}">
        </div>
        <div class="form-group">
            <label>Room Details</label>
            <input type="text" name="room_details" class="form-control" value="{{ old('room_details', optional(optional($workflow)->hotelBooking)->room_details) }}">
        </div>
        <div class="form-group" style="grid-column: 1 / -1">
            <label>Address</label>
            <textarea name="address" rows="3" class="form-control" required>{{ old('address', optional(optional($workflow)->hotelBooking)->address) }}</textarea>
        </div>
        <div class="form-group" style="grid-column: 1 / -1">
            <label>Meal Plan</label>
            <div style="display:flex; gap:24px; margin-top:6px;">
                @foreach(['Just Sleep', 'Sleep and Breakfast', 'Open'] as $plan)
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="radio" name="meal_plan" value="{{ $plan }}"
                            {{ $currentMealPlan === $plan ? 'checked' : '' }}
                            style="width:16px; height:16px; cursor:pointer;">
                        {{ $plan }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>
@elseif($module === 'concierge')
    <div class="vip-modal-grid">
        <div class="form-group">
            <label>Concierge</label>
            <select name="assigned_concierge_id" class="form-control js-vip-modal-select" data-search="true" data-placeholder="Search and select a concierge" required>
                <option value="">Select concierge</option>
                @foreach($concierges as $concierge)
                    <option value="{{ $concierge->id }}" {{ old('assigned_concierge_id', optional($workflow)->assigned_concierge_id) == $concierge->id ? 'selected' : '' }}>{{ $concierge->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                @foreach($statusOptions as $status)
                    <option value="{{ $status }}" {{ old('status', optional($workflow)->status ?: \App\Constants\VipStatus::PENDING_CONCIERGE_INTAKE) === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="grid-column: 1 / -1">
            <label>Notes</label>
            <textarea name="notes" rows="3" class="form-control" placeholder="Handling notes, special requests, pickup needs">{{ old('notes') }}</textarea>
        </div>
    </div>
@else
    @php($assignment = optional($workflow)->protocolAssignments ? optional($workflow)->protocolAssignments->last() : null)
    <div class="vip-modal-grid">
        <div class="form-group">
            <label>Protocol Officer</label>
            <select name="user_id" class="form-control js-vip-modal-select" data-search="true" data-placeholder="Search and select an officer" required>
                <option value="">Select officer</option>
                @foreach($protocolOfficers as $officer)
                    <option value="{{ $officer->id }}" {{ old('user_id', optional($assignment)->user_id) == $officer->id ? 'selected' : '' }}>{{ $officer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Vehicle Type</label>
            <input type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type', optional($assignment)->vehicle_type) }}">
        </div>
        <div class="form-group">
            <label>Plate Number</label>
            <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number', optional($assignment)->plate_number) }}">
        </div>
        <div class="form-group">
            <label>Driver Name</label>
            <input type="text" name="driver_name" class="form-control" value="{{ old('driver_name', optional($assignment)->driver_name) }}">
        </div>
    </div>
@endif
