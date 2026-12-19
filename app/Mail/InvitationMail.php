<?php

namespace App\Mail;

use App\Models\Invite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Letter of invitation carrying the guest's registration code (sent from Invitations in bcommz). */
class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invite $invite;

    public function __construct(Invite $invite)
    {
        $this->invite = $invite;
    }

    public function build()
    {
        return $this->subject('You’re invited to HCDC 2027: your registration code inside')
            ->view('emails.hcdc.invitation', [
                'invite' => $this->invite,
                'registerUrl' => \App\Http\Controllers\RegistrationController::signedLink($this->invite),
            ]);
    }
}
