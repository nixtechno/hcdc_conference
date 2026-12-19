<?php

namespace App\Mail;

use App\Models\SpeakerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Tells a speaker applicant their application arrived and what happens next. */
class SpeakerApplicationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public SpeakerApplication $application;

    public function __construct(SpeakerApplication $application)
    {
        $this->application = $application;
    }

    public function build()
    {
        return $this->subject('We’ve received your application to speak at HCDC 2027')
            ->view('emails.hcdc.speaker-application', ['application' => $this->application]);
    }
}
