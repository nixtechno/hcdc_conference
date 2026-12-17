<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipWorkflow extends Model
{
    protected $fillable = [
        'profile_id', 'status', 'priority_level', 'assigned_concierge_id'
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function hotelBooking()
    {
        return $this->hasOne(VipHotelBooking::class);
    }

    public function flightDetails()
    {
        return $this->hasOne(VipFlightDetail::class);
    }

    public function protocolAssignments()
    {
        return $this->hasMany(VipProtocolAssignment::class);
    }

    public function logs()
    {
        return $this->hasMany(VipWorkflowLog::class);
    }

    public function concierge()
    {
        return $this->belongsTo(User::class, 'assigned_concierge_id');
    }
}
