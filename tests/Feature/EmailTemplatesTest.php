<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use App\Mail\RegistrationConfirmedMail;
use App\Mail\SpeakerApplicationReceivedMail;
use App\Mail\StandClaimCodeMail;
use App\Mail\StandClaimedMail;
use App\Mail\StandRequestReceivedMail;
use App\Models\Invite;
use App\Models\SpeakerApplication;
use App\Models\StandAllocation;
use App\Models\StandRequest;
use Tests\TestCase;

/** Every HCDC 2027 email renders in the shared template (emails/hcdc/layout.blade.php). */
class EmailTemplatesTest extends TestCase
{
    private function render($mailable): string
    {
        return $mailable->render();
    }

    private function assertHcdcTemplate(string $html, string $eyebrow, string $heading): void
    {
        $this->assertStringContainsString('assets/email/hcdc-2027-logo.png', $html);
        $this->assertStringContainsString('6–8 April 2027 · Abuja', $html);
        $this->assertStringContainsString($eyebrow, $html);
        $this->assertStringContainsString($heading, $html);
        $this->assertStringContainsString('HCDC 2027 Organising Committee', $html);
        $this->assertStringContainsString('Host Communities Development Conference 2027 · Abuja, Nigeria', $html);
    }

    public function test_every_email_uses_the_hcdc_template(): void
    {
        $invite = new Invite(['type' => 'Delegate', 'title' => 'Mrs', 'firstname' => 'Ada', 'lastname' => 'Guest', 'email' => 'ada@example.com']);
        $invite->code = 'HCDC-TEST1';
        $invite->id = 1;
        $this->assertHcdcTemplate($this->render(new InvitationMail($invite)), 'Letter of invitation', 'You’re invited to HCDC 2027');
        $profile = new \App\Models\Profile();
        foreach (['title' => 'Mrs', 'firstname' => 'Ada', 'lastname' => 'Guest', 'email' => 'ada@example.com', 'type' => 'delegate', 'tracking_code' => 'HCDC-TEST1'] as $k => $v) {
            $profile->{$k} = $v;
        }
        $html = $this->render(new RegistrationConfirmedMail($profile));
        $this->assertHcdcTemplate($html, 'Registration confirmed', 'You’re registered, Ada');
        $this->assertStringContainsString('HCDC-2027-badge-HCDC-TEST1.pdf', $html);

        $group = new Invite(['type' => 'VIP', 'firstname' => 'Ada', 'lastname' => 'Guest', 'email' => 'ada@example.com']);
        $group->code = 'HCDC-TEST2';
        $group->id = 2;
        $group->setGuests([
            ['type' => 'Delegate', 'firstname' => 'Bola', 'lastname' => 'Second', 'email' => 'bola@example.com', 'organisation' => 'Example Trust'],
            ['type' => 'Media', 'firstname' => 'Chika', 'lastname' => 'Third', 'email' => 'chika@example.com'],
        ]);
        $html = $this->render(new InvitationMail($group));
        $this->assertStringContainsString('This code registers <b>3 people</b>', $html);
        $this->assertStringContainsString('Bola Second', $html);
        $this->assertStringContainsString('Example Trust', $html);
        $this->assertStringContainsString('Chika Third', $html);

        $application = new SpeakerApplication(['title' => 'Dr', 'firstname' => 'Ngozi', 'lastname' => 'Speaker', 'email' => 'ngozi@example.com', 'talk_title' => 'Trust funds that last', 'track' => 'governance', 'format' => 'Talk']);
        $this->assertHcdcTemplate($this->render(new SpeakerApplicationReceivedMail($application)), 'Speaker application', 'Thank you for applying to speak');

        $request = new StandRequest(['company' => 'Example Solar Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi@example.com', 'phone' => '+234 800 000 0000', 'preferred_stand' => 'B20', 'requirements' => 'Power at the back']);
        $html = $this->render(new StandRequestReceivedMail($request));
        $this->assertHcdcTemplate($html, 'Exhibition', 'Thank you for your stand request');
        $this->assertStringContainsString('Stand B20 · Type B · 6 m²', $html);

        $allocation = new StandAllocation(['stand' => 'B20', 'company' => 'Example Solar Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi@example.com']);
        $allocation->claim_code = 'EXH-ABCDEF';
        $this->assertHcdcTemplate($this->render(new StandClaimCodeMail($allocation)), 'Exhibition', 'Stand B20 is reserved for you');
        $html = $this->render(new StandClaimedMail($allocation));
        $this->assertHcdcTemplate($html, 'Exhibition', 'Stand B20 is confirmed');
        $this->assertStringContainsString('EXH-ABCDEF', $html);
        $this->assertStringContainsString(route('exhibitor.portal'), $html);
    }
}
