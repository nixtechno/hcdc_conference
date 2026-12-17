<?php

namespace App\Events;

use App\Models\VipWorkflow;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VipWorkflowStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $workflow;
    public $oldStatus;
    public $newStatus;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(VipWorkflow $workflow, $oldStatus, $newStatus)
    {
        $this->workflow = $workflow;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }
}
