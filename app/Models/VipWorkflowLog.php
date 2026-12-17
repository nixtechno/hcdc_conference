<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipWorkflowLog extends Model
{
    protected $fillable = [
        'vip_workflow_id', 'user_id', 'action', 'details'
    ];

    protected $casts = [
        'details' => 'json',
    ];

    public function workflow()
    {
        return $this->belongsTo(VipWorkflow::class, 'vip_workflow_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
