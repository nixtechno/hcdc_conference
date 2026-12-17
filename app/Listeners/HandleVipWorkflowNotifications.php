<?php

namespace App\Listeners;

use App\Events\VipWorkflowStatusChanged;
use App\Constants\VipStatus;
use App\Models\User;

class HandleVipWorkflowNotifications
{

    /**
     * Handle the event.
     *
     * @param  VipWorkflowStatusChanged  $event
     * @return void
     */
    public function handle(VipWorkflowStatusChanged $event)
    {
        $workflow = $event->workflow;
        $newStatus = $event->newStatus;
        $guest = $workflow->profile;

        switch ($newStatus) {
            case VipStatus::DIRECTOR_APPROVED:
                $this->notifyRole('Hotel Officer', "Guest {$guest->firstname} {$guest->lastname} has been approved. Please proceed with hotel booking.");
                break;
            
            case VipStatus::HOTEL_RESERVED:
                $this->notifyRole('Concierge', "Hotel has been reserved for {$guest->firstname} {$guest->lastname}. Please capture flight details.");
                break;

            case VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT:
                $this->notifyRole('Protocol Officer', "Flight details added for {$guest->firstname} {$guest->lastname}. Please assign protocol.");
                break;

            // Add more cases as needed for other statuses
        }
    }

    protected function notifyRole($roleName, $message)
    {
        $users = User::whereHas('roles', fn($q) => $q->where('name', $roleName))->get();
        foreach ($users as $user) {
            \Log::info("Notification to {$roleName} ({$user->email}): {$message}");
        }
    }
}
