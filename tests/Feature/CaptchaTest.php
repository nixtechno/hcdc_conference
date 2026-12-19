<?php

namespace Tests\Feature;

use App\Models\Invite;
use App\Models\StandAllocation;
use App\Models\StandRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use NoCaptcha;
use Tests\TestCase;

/**
 * With reCAPTCHA keys set, the public forms and sign-ins show the checkbox and refuse a submit
 * without a passing check (App\Support\Captcha). Google is never called: the check is mocked.
 */
class CaptchaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        config(['captcha.secret' => 'test-secret', 'captcha.sitekey' => 'test-site-key']);
    }

    public function test_public_pages_show_the_checkbox(): void
    {
        foreach (['/exhibit', '/exhibitor-portal', '/speaker-registration', '/host/login'] as $page) {
            $this->get($page)->assertOk()->assertSee('data-sitekey="test-site-key"', false)->assertSee('recaptcha/api.js', false);
        }
    }

    public function test_the_exhibitor_portal_shows_one_checkbox_per_form(): void
    {
        $this->assertSame(2, substr_count($this->get('/exhibitor-portal')->getContent(), 'class="g-recaptcha"'));
    }

    public function test_forms_are_refused_without_the_check(): void
    {
        $this->postJson('/exhibit/stand-request', [
            'company' => 'Example Ltd', 'contact_name' => 'A Person', 'email' => 'captcha.stand@example.com', 'phone' => '0800',
        ])->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');
        $this->assertSame(0, StandRequest::where('email', 'captcha.stand@example.com')->count());

        $this->postJson('/speaker-registration', ['firstname' => 'A'])->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');
        $this->postJson('/exhibitor-portal/login', ['email' => 'a@example.com', 'access_code' => 'EXH-AAAAAA'])->assertJsonValidationErrors('g-recaptcha-response');
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => 'EXH-AAAAAA'])->assertJsonValidationErrors('g-recaptcha-response');
    }

    public function test_a_failed_check_is_refused_and_a_passing_one_goes_through(): void
    {
        NoCaptcha::shouldReceive('verifyResponse')->once()->andReturn(false);
        $this->postJson('/exhibit/stand-request', [
            'company' => 'Example Ltd', 'contact_name' => 'A Person', 'email' => 'captcha.stand@example.com', 'phone' => '0800', 'g-recaptcha-response' => 'bad',
        ])->assertStatus(422)->assertJsonValidationErrors(['g-recaptcha-response' => 'The robot check didn’t go through. Tick the box again.']);

        NoCaptcha::shouldReceive('verifyResponse')->once()->andReturn(true);
        $this->postJson('/exhibit/stand-request', [
            'company' => 'Example Ltd', 'contact_name' => 'A Person', 'email' => 'captcha.stand@example.com', 'phone' => '0800', 'g-recaptcha-response' => 'good', 'terms' => '1',
        ])->assertOk();
        $this->assertSame(1, StandRequest::where('email', 'captcha.stand@example.com')->count());
    }

    public function test_the_landing_code_card_has_the_checkbox(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('action="'.route('registration.code').'"', false)
            ->assertSee('data-sitekey="test-site-key"', false);
    }

    public function test_a_typed_code_needs_the_check_but_the_email_link_does_not(): void
    {
        $invite = new Invite(['type' => 'Delegate', 'firstname' => 'Ada', 'lastname' => 'Guest', 'email' => 'captcha.guest@example.com']);
        $invite->code = Invite::generateCode();
        $invite->save();

        // A code typed into the URL only fills in the code step; it doesn't say whether the code exists.
        $this->get('/registration?code='.$invite->code)->assertOk()
            ->assertSee('value="'.$invite->code.'"', false)->assertSee('data-sitekey="test-site-key"', false)
            ->assertDontSee('Confirm your details')->assertDontSee('Ada Guest');

        // The code form needs the check.
        $this->postJson('/registration/code', ['code' => $invite->code])->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');

        // Unknown code with a passing check.
        NoCaptcha::shouldReceive('verifyResponse')->andReturn(true);
        $this->postJson('/registration/code', ['code' => 'HCDC-NOPE1', 'g-recaptcha-response' => 'good'])
            ->assertStatus(422)->assertJsonValidationErrors(['code' => 'We couldn’t find that code. Check your invitation and try again.']);

        // Known code, typed in lower case without the dash: on to the details step.
        $typed = strtolower(str_replace('-', '', $invite->code));
        $this->postJson('/registration/code', ['code' => $typed, 'g-recaptcha-response' => 'good'])
            ->assertOk()->assertJson(['redirect' => route('registration', ['code' => $invite->code])]);
        $this->get('/registration?code='.$invite->code)->assertOk()->assertSee('Confirm your details')->assertSee('Ada Guest');

        // Without JavaScript the form posts and redirects.
        $this->flushSession();
        $this->post('/registration/code', ['code' => $invite->code, 'g-recaptcha-response' => 'good'])->assertRedirect(route('registration', ['code' => $invite->code]));

        // The invitation email's signed link skips the code step, on a fresh session.
        $this->flushSession();
        $link = \App\Http\Controllers\RegistrationController::signedLink($invite);
        $this->assertStringContainsString('signature=', $link);
        $this->get($link)->assertRedirect(route('registration', ['code' => $invite->code]));
        $this->get('/registration?code='.$invite->code)->assertSee('Confirm your details');

        // A tampered link doesn't.
        $this->flushSession();
        $this->get(str_replace($invite->code, 'HCDC-ZZZZZ', $link))->assertOk()->assertDontSee('Confirm your details');
    }

    public function test_confirming_details_still_needs_the_check(): void
    {
        $invite = new Invite(['type' => 'Delegate', 'firstname' => 'Ada', 'lastname' => 'Guest', 'email' => 'captcha.guest@example.com']);
        $invite->code = Invite::generateCode();
        $invite->save();

        $this->from('/registration?code='.$invite->code)->post('/registration', [
            'code' => $invite->code, 'consent' => '1', 'terms' => '1', 'people' => [[
                'title' => 'Mrs', 'firstname' => 'Ada', 'lastname' => 'Guest', 'gender' => 'Female', 'email' => 'captcha.guest@example.com',
                'position' => 'Lead', 'organisation' => 'Example Trust', 'location' => 'Nigeria', 'state' => 'Lagos',
            ]],
        ])->assertSessionHasErrors('g-recaptcha-response');
        $this->assertNull($invite->fresh()->registered_at);
    }

    public function test_claiming_needs_a_checked_code_from_the_same_session(): void
    {
        $allocation = new StandAllocation(['stand' => 'B38', 'company' => 'Example Co', 'contact_name' => 'A Person', 'email' => 'captcha.claim@example.com']);
        $allocation->claim_code = StandAllocation::generateCode();
        $allocation->save();
        $details = ['claim_code' => $allocation->claim_code, 'company' => 'Example Co', 'contact_name' => 'A Person', 'email' => 'captcha.claim@example.com', 'terms' => '1'];

        // Straight to step 2, skipping the robot check: refused.
        $this->postJson('/exhibitor-portal/claim', $details)->assertStatus(422)->assertJsonValidationErrors('claim_code');

        NoCaptcha::shouldReceive('verifyResponse')->once()->andReturn(true);
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => $allocation->claim_code, 'g-recaptcha-response' => 'good'])->assertOk();
        $this->postJson('/exhibitor-portal/claim', $details)->assertOk();
        $this->assertSame(StandAllocation::CLAIMED, $allocation->fresh()->status);
    }
}
