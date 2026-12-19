<?php

namespace App\Mail;

use App\Models\StandRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Confirms a stand request from the exhibition page; the stand itself comes later with StandClaimCodeMail. */
class StandRequestReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public StandRequest $standRequest;

    public function __construct(StandRequest $standRequest)
    {
        $this->standRequest = $standRequest;
    }

    public function build()
    {
        return $this->subject('We’ve received your HCDC 2027 stand request')
            ->view('emails.hcdc.stand-request', ['standRequest' => $this->standRequest]);
    }
}
