<?php

namespace App\Mail;

use App\Models\Profile;
use App\Services\QrHtml;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to each person once their registration is confirmed. Their badge QR code comes as an
 * attached PDF to print or show on a phone at accreditation.
 */
class RegistrationConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Profile $profile;

    public function __construct(Profile $profile)
    {
        $this->profile = $profile;
    }

    public function build()
    {
        return $this->subject('You’re registered for HCDC 2027: your badge QR code is attached')
            ->view('emails.hcdc.confirmation', ['person' => $this->profile, 'attachmentName' => $this->attachmentName()])
            ->attachData($this->pdf(), $this->attachmentName(), ['mime' => 'application/pdf']);
    }

    public function attachmentName(): string
    {
        return 'HCDC-2027-badge-'.$this->profile->tracking_code.'.pdf';
    }

    /** The one-page PDF with the QR code. */
    public function pdf(): string
    {
        return Pdf::loadView('pdf.badge-qr', [
            'person' => $this->profile,
            'qr' => QrHtml::pngDataUri($this->profile->tracking_code),
            'logo' => public_path('assets/email/hcdc-2027-logo.png'),
        ])->setPaper('a4')->setOption('isFontSubsettingEnabled', true)->output();
    }
}
