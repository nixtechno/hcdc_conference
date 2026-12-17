<?php

namespace App\Listeners;

use App\Events\VaDelegateStatusChanged;
use App\Constants\DelegateStatus;

class HandleVaDelegateNotifications
{
    public function handle(VaDelegateStatusChanged $event): void
    {
        $delegate  = $event->delegate;
        $newStatus = $event->newStatus;

        // Placeholder: wire up email/push notifications per status here.
        // e.g. verified → send confirmation email
        //      paid     → send portal access email with QR code
        //      completed → send certificate-ready notification
        match ($newStatus) {
            DelegateStatus::VERIFIED  => $this->onVerified($delegate),
            DelegateStatus::PAID      => $this->onPaid($delegate),
            DelegateStatus::COMPLETED => $this->onCompleted($delegate),
            default                   => null,
        };
    }

    private function onVerified($delegate): void
    {
        // TODO: send email verification confirmation
    }

    private function onPaid($delegate): void
    {
        // TODO: send portal access email with QR code
    }

    private function onCompleted($delegate): void
    {
        // TODO: send certificate notification
    }
}
