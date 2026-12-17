<?php

namespace App\Mail;

use App\Models\Invite;
use App\Services\QrHtml;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Sent after the guest confirms their details: carries the QR code used to print their badge. */
class RegistrationConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invite $invite;

    public function __construct(Invite $invite)
    {
        $this->invite = $invite;
    }

    public function build()
    {
        return $this->subject('You’re registered for HCDC 2027: your badge QR code')
            ->view('emails.hcdc.confirmation', [
                'invite' => $this->invite,
                'qr' => QrHtml::table($this->invite->code),
            ]);
    }
}
