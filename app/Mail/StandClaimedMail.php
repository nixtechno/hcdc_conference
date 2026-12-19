<?php

namespace App\Mail;

use App\Models\StandAllocation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Sent when an exhibitor claims their stand: it's theirs, and the claim code is now their access code. */
class StandClaimedMail extends Mailable
{
    use Queueable, SerializesModels;

    public StandAllocation $allocation;

    public function __construct(StandAllocation $allocation)
    {
        $this->allocation = $allocation;
    }

    public function build()
    {
        return $this->subject('Stand '.$this->allocation->stand.' is confirmed: sign in to the HCDC 2027 exhibitor portal')
            ->view('emails.hcdc.stand-claimed', [
                'allocation' => $this->allocation,
                'portalUrl' => route('exhibitor.portal'),
            ]);
    }
}
