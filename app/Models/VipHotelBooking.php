<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipHotelBooking extends Model
{
    protected $fillable = [
        'vip_workflow_id', 'hotel_name', 'address', 'latitude', 'longitude', 'room_details', 'meal_plan'
    ];

    public function workflow()
    {
        return $this->belongsTo(VipWorkflow::class, 'vip_workflow_id');
    }
}
