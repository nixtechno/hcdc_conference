<?php

namespace App\Mail;

use App\Models\StandAllocation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Tells an exhibitor which stand they have and gives them the claim code for the exhibitor portal. */
class StandClaimCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public StandAllocation $allocation;

    public function __construct(StandAllocation $allocation)
    {
        $this->allocation = $allocation;
    }

    public function build()
    {
        return $this->subject('Your HCDC 2027 exhibition stand '.$this->allocation->stand.': claim code inside')
            ->view('emails.hcdc.stand-claim-code', [
                'allocation' => $this->allocation,
                'claimUrl' => route('exhibitor.portal', ['tab' => 'claim', 'code' => $this->allocation->claim_code]),
            ]);
    }
}
