<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipProtocolAssignment extends Model
{
    protected $fillable = [
        'vip_workflow_id', 'user_id', 'vehicle_type', 'plate_number', 'driver_name'
    ];

    public function workflow()
    {
        return $this->belongsTo(VipWorkflow::class, 'vip_workflow_id');
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
