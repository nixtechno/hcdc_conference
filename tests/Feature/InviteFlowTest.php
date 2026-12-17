<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use App\Mail\RegistrationConfirmedMail;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InviteFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        $user = User::forceCreate(['name' => 'Test Admin', 'email' => 'test-admin-'.uniqid().'@example.com', 'password' => bcrypt(Str::random(32))]);
        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $role->givePermissionTo('invite-manage');
        $user->assignRole($role);

        return $user;
    }

    private function guest(array $overrides = []): array
    {
        return $overrides + [
            'type' => 'VIP', 'title' => 'Hon', 'firstname' => 'Test', 'lastname' => 'Guest',
            'email' => 'test.guest@example.com', 'contactnumber' => '+234 800 000 0000',
            'position' => 'Chair', 'organisation' => 'Example Trust', 'address' => '1 Example Road',
            'city' => 'Abuja', 'state' => 'Federal Capital Territory', 'location' => 'Nigeria',
        ];
    }

    public function test_guests_cannot_open_invitations(): void
    {
        $this->get('/invites')->assertRedirect('/login');
    }

    public function test_users_without_the_permission_are_refused(): void
    {
        $user = User::forceCreate(['name' => 'No Perm', 'email' => 'noperm-'.uniqid().'@example.com', 'password' => bcrypt(Str::random(32))]);
        $this->actingAs($user)->get('/invites')->assertForbidden();
    }

    public function test_admin_creates_and_emails_an_invite(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->actingAs($admin)->get('/invites/create')->assertOk()->assertSee('New invitation');

        $response = $this->actingAs($admin)->post('/invites', $this->guest() + ['then' => 'email']);
        $invite = Invite::where('email', 'test.guest@example.com')->firstOrFail();

        $response->assertRedirect(route('invites.show', $invite));
        $this->assertMatchesRegularExpression('/^HCDC-[A-HJ-NP-Z2-9]{5}$/', $invite->code);
        $this->assertNotNull($invite->emailed_at);
        $this->assertSame(1, $invite->email_count);
        Mail::assertSent(InvitationMail::class, fn ($mail) => $mail->hasTo('test.guest@example.com') && $mail->invite->is($invite));

        $this->actingAs($admin)->get('/invites')->assertOk()->assertSee($invite->code)->assertSee('Emailed');
        $this->actingAs($admin)->get(route('invites.show', $invite))->assertOk()->assertSee($invite->code);
        $this->actingAs($admin)->get(route('invites.preview', $invite))->assertOk()->assertSee($invite->code)->assertSee('/registration?code='.$invite->code, false);
        $this->actingAs($admin)->get(route('invites.letter', $invite))->assertOk()->assertSee('Letter of invitation')->assertSee($invite->code);
        $this->assertNotNull($invite->fresh()->printed_at);
    }

    public function test_only_title_names_and_email_are_required(): void
    {
        Mail::fake();
        $invite = new Invite($this->guest());
        $invite->code = Invite::generateCode();
        $invite->save();

        $this->post('/registration', ['code' => $invite->code, 'consent' => '1'])
            ->assertSessionHasErrors(['title', 'firstname', 'lastname', 'email'])
            ->assertSessionDoesntHaveErrors(['position', 'organisation', 'address', 'state', 'location']);

        $this->post('/registration', ['code' => $invite->code, 'consent' => '1', 'title' => 'Mr', 'firstname' => 'A', 'lastname' => 'B', 'email' => 'a.b@example.com', 'state' => 'Atlantis'])
            ->assertSessionHasErrors('state');

        $this->post('/registration', ['code' => $invite->code, 'consent' => '1', 'title' => 'Mr', 'firstname' => 'A', 'lastname' => 'B', 'email' => 'a.b@example.com'])
            ->assertRedirect(route('registration'));

        $profile = DB::table('profiles')->where('tracking_code', $invite->code)->first();
        $this->assertSame('+234 800 000 0000', $profile->contactnumber);
        $this->assertNull($profile->organisation);
    }

    public function test_guest_registers_with_the_invite_code(): void
    {
        Mail::fake();
        $invite = new Invite($this->guest(['type' => 'Speaker']));
        $invite->code = Invite::generateCode();
        $invite->save();

        $this->get('/registration?code='.strtolower($invite->code))
            ->assertOk()->assertSee('Confirm your details')->assertSee('value="Test"', false);

        $this->post('/registration', $this->guest(['code' => $invite->code, 'firstname' => 'Corrected']))
            ->assertSessionHasErrors('consent');

        $this->post('/registration', $this->guest(['code' => $invite->code, 'firstname' => 'Corrected', 'consent' => '1']))
            ->assertRedirect(route('registration'));

        $invite->refresh();
        $this->assertNotNull($invite->registered_at);
        $this->assertSame('Corrected', $invite->firstname);

        $profile = DB::table('profiles')->where('tracking_code', $invite->code)->first();
        $this->assertNotNull($profile);
        $this->assertSame($invite->profile_id, $profile->id);
        $this->assertSame('speaker', $profile->type);
        $this->assertSame('Corrected', $profile->firstname);
        $this->assertSame('Abuja', $profile->city);

        Mail::assertSent(RegistrationConfirmedMail::class, fn ($mail) => $mail->hasTo('test.guest@example.com'));
        $mail = (new RegistrationConfirmedMail($invite))->build();
        $html = view($mail->view, $mail->buildViewData())->render();
        $this->assertStringContainsString('aria-label="QR code '.$invite->code.'"', $html);

        // The success screen shows once, then the code reads as already used.
        $this->get('/registration')->assertSee('You’re all set, Corrected', false);
        $this->get('/registration?code='.$invite->code)->assertSee('already registered');

        // A second submit doesn't create a second profile.
        $this->post('/registration', $this->guest(['code' => $invite->code, 'consent' => '1']));
        $this->assertSame(1, DB::table('profiles')->where('tracking_code', $invite->code)->count());
    }

    public function test_unknown_code_shows_an_error(): void
    {
        $this->get('/registration?code=HCDC-NOPE1')->assertOk()->assertSee('We couldn’t find the code HCDC-NOPE1', false);
    }

    public function test_registered_invites_cannot_be_edited_or_deleted(): void
    {
        $admin = $this->admin();
        $invite = new Invite($this->guest());
        $invite->code = Invite::generateCode();
        $invite->registered_at = now();
        $invite->save();

        $this->actingAs($admin)->get(route('invites.edit', $invite))->assertRedirect(route('invites.show', $invite));
        $this->actingAs($admin)->delete(route('invites.destroy', $invite));
        $this->assertNotNull($invite->fresh());
    }
}
