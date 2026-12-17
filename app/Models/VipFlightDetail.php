<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipFlightDetail extends Model
{
    protected $fillable = [
        'vip_workflow_id', 'airline', 'flight_number', 'arrival_time', 'departure_time',
        'visa_status', 'immigration_notes', 'transport_notes'
    ];

    protected $casts = [
        'arrival_time' => 'datetime',
        'departure_time' => 'datetime',
    ];

    public function workflow()
    {
        return $this->belongsTo(VipWorkflow::class, 'vip_workflow_id');
    }
}
