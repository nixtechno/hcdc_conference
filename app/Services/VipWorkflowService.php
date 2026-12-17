<?php

namespace App\Services;

use App\Models\VipWorkflow;
use App\Models\VipWorkflowLog;
use App\Constants\VipStatus;
use App\Events\VipWorkflowStatusChanged;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VipWorkflowService
{
    public function transition(VipWorkflow $workflow, string $newStatus, array $details = [], string $action = null)
    {
        if (!in_array($newStatus, VipStatus::all())) {
            throw new \Exception("Invalid status: {$newStatus}");
        }

        $oldStatus = $workflow->status;

        DB::transaction(function () use ($workflow, $newStatus, $oldStatus, $details, $action) {
            $workflow->update(['status' => $newStatus]);

            VipWorkflowLog::create([
                'vip_workflow_id' => $workflow->id,
                'user_id'         => Auth::id(),
                'action'          => $action ?? $this->actionFromStatus($newStatus),
                'details'         => array_merge($details, [
                    'previous_status' => $oldStatus,
                    'new_status'      => $newStatus,
                ]),
            ]);

            event(new VipWorkflowStatusChanged($workflow, $oldStatus, $newStatus));
        });

        return $workflow;
    }

    protected function actionFromStatus(string $status): string
    {
        return match($status) {
            VipStatus::DIRECTOR_APPROVED            => 'guest_approved',
            VipStatus::HOTEL_RESERVED               => 'hotel_booking_confirmed',
            VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT => 'flight_details_updated',
            VipStatus::PROTOCOL_ASSIGNED            => 'protocol_assignment_added',
            VipStatus::PENDING_CONCIERGE_INTAKE,
            VipStatus::CONCIERGE_PROCESSING         => 'concierge_assigned',
            VipStatus::IN_TRANSIT,
            VipStatus::GUEST_ARRIVED_CITY           => 'guest_arrived',
            VipStatus::CHECKOUT_DEPARTURE_SCHEDULED,
            VipStatus::GUEST_HANDED_TO_AIRPORT_CONCIERGE,
            VipStatus::GUEST_DEPARTED               => 'departure_briefing',
            default                                 => 'status_updated',
        };
    }

    public function getTimeline(VipWorkflow $workflow)
    {
        return $workflow->logs()->orderBy('created_at', 'asc')->get();
    }
}
