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

    /** One person's registration form, filled in. */
    private function person(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Hon', 'firstname' => 'Test', 'lastname' => 'Guest', 'gender' => 'Female',
            'email' => 'test.guest@example.com', 'position' => 'Chair', 'organisation' => 'Example Trust',
            'location' => 'Nigeria', 'state' => 'Federal Capital Territory', 'address' => '1 Example Road',
        ];
    }

    private function register(string $code, array $people, array $extra = [])
    {
        return $this->post('/registration', $extra + ['code' => $code, 'people' => $people, 'consent' => '1', 'terms' => '1']);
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

    public function test_everything_but_street_address_and_socials_is_required(): void
    {
        Mail::fake();
        $invite = new Invite($this->guest());
        $invite->code = Invite::generateCode();
        $invite->save();

        $this->post('/registration', ['code' => $invite->code, 'people' => [[]]])
            ->assertSessionHasErrors([
                'people.0.title', 'people.0.firstname', 'people.0.lastname', 'people.0.gender', 'people.0.email',
                'people.0.position', 'people.0.organisation', 'people.0.location', 'people.0.state', 'consent', 'terms',
            ])
            ->assertSessionDoesntHaveErrors(['people.0.address', 'people.0.twitter', 'people.0.linkedin', 'people.0.facebook']);

        $this->register($invite->code, [$this->person(['state' => 'Atlantis', 'gender' => 'Other'])])
            ->assertSessionHasErrors(['people.0.state', 'people.0.gender']);

        $this->register($invite->code, [$this->person(['address' => null, 'twitter' => '@testguest', 'linkedin' => 'https://linkedin.com/in/test-guest'])])
            ->assertRedirect(route('registration'));

        $profile = DB::table('profiles')->where('tracking_code', $invite->code)->first();
        $this->assertSame('+234 800 000 0000', $profile->contactnumber);
        $this->assertSame('Female', $profile->gender);
        $this->assertSame('@testguest', $profile->twitter);
        $this->assertSame('https://linkedin.com/in/test-guest', $profile->linkedin);
        $this->assertNull($profile->facebook);
        $this->assertSame($invite->id, (int) $profile->invite_id);
    }

    public function test_guest_registers_with_the_invite_code(): void
    {
        Mail::fake();
        $invite = new Invite($this->guest(['type' => 'Speaker']));
        $invite->code = Invite::generateCode();
        $invite->save();

        $this->get('/registration?code='.strtolower($invite->code))
            ->assertOk()->assertSee('Confirm your details')->assertSee('value="Test"', false)
            ->assertSee('name="people[0][gender]"', false)->assertSee('name="people[0][twitter]"', false)
            ->assertSee('name="terms"', false)->assertSee(route('policies').'#terms', false);

        $this->register($invite->code, [$this->person(['firstname' => 'Corrected'])], ['consent' => null])
            ->assertSessionHasErrors('consent');

        $this->register($invite->code, [$this->person(['firstname' => 'Corrected'])])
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
        $mail = (new RegistrationConfirmedMail(\App\Models\Profile::find($profile->id)))->build();
        $html = view($mail->view, $mail->buildViewData())->render();
        $this->assertStringContainsString('Please find attached your badge QR code', $html);
        $this->assertStringContainsString($invite->code, $html);
        $this->assertCount(1, $mail->rawAttachments);
        $this->assertSame('HCDC-2027-badge-'.$invite->code.'.pdf', $mail->rawAttachments[0]['name']);
        $this->assertSame('application/pdf', $mail->rawAttachments[0]['options']['mime']);
        $this->assertStringStartsWith('%PDF', $mail->rawAttachments[0]['data']);

        // The success screen shows once, then the code reads as already used.
        $this->get('/registration')->assertSee('You’re all set, Corrected', false);
        $this->get('/registration?code='.$invite->code)->assertSee('already registered');

        // A second submit doesn't create a second profile.
        $this->register($invite->code, [$this->person()]);
        $this->assertSame(1, DB::table('profiles')->where('tracking_code', $invite->code)->count());
    }

    public function test_one_code_registers_a_group_with_different_passes(): void
    {
        Mail::fake();
        $invite = new Invite($this->guest());
        $invite->setGuests([
            ['type' => 'Delegate', 'title' => 'Mr', 'firstname' => 'Second', 'lastname' => 'Guest', 'email' => 'second.guest@example.com', 'position' => 'Treasurer', 'contactnumber' => '+234 800 000 0002'],
            ['type' => 'Delegate', 'firstname' => 'Third', 'lastname' => 'Guest', 'email' => 'third.guest@example.com'],
        ]);
        $invite->code = Invite::generateCode();
        $invite->save();
        $this->assertSame(['VIP', 'Delegate', 'Delegate'], $invite->fresh()->pass_list);
        $this->assertSame('1 VIP, 2 Delegate', $invite->fresh()->pass_summary);

        $this->get('/registration?code='.$invite->code)->assertOk()
            ->assertSee('Register your group')->assertSee('This code registers 3 people (1 VIP, 2 Delegate)', false)
            ->assertSee('name="people[2][email]"', false)->assertDontSee('name="people[3][email]"', false)
            // Each form starts with what the host entered for that person.
            ->assertSee('value="second.guest@example.com"', false)->assertSee('value="Treasurer"', false)->assertSee('Third Guest')
            ->assertSee('Register 3 people');

        // Every form has to be filled in.
        $this->register($invite->code, [$this->person()])->assertSessionHasErrors('people');
        $this->register($invite->code, [$this->person(), $this->person(['firstname' => 'Second']), ['firstname' => 'Third']])
            ->assertSessionHasErrors(['people.2.email', 'people.2.gender']);

        $this->register($invite->code, [
            $this->person(),
            $this->person(['firstname' => 'Second', 'gender' => 'Male', 'email' => 'second.guest@example.com']),
            $this->person(['firstname' => 'Third', 'email' => 'third.guest@example.com']),
        ])->assertRedirect(route('registration'));

        $profiles = DB::table('profiles')->where('invite_id', $invite->id)->orderBy('id')->get();
        $this->assertCount(3, $profiles);
        $this->assertSame(['vip', 'delegate', 'delegate'], $profiles->pluck('type')->all());
        $this->assertSame($invite->code, $profiles[0]->tracking_code);
        $this->assertCount(3, $profiles->pluck('tracking_code')->unique());
        foreach ($profiles as $p) {
            $this->assertMatchesRegularExpression('/^HCDC-[A-HJ-NP-Z2-9]{5}$/', $p->tracking_code);
        }
        // Each person keeps the phone number staff entered for them.
        $this->assertSame('+234 800 000 0000', $profiles[0]->contactnumber);
        $this->assertSame('+234 800 000 0002', $profiles[1]->contactnumber);
        $this->assertNull($profiles[2]->contactnumber);

        foreach (['test.guest@example.com', 'second.guest@example.com', 'third.guest@example.com'] as $i => $email) {
            Mail::assertSent(RegistrationConfirmedMail::class, fn ($mail) => $mail->hasTo($email) && $mail->profile->tracking_code === $profiles[$i]->tracking_code);
        }
        $this->get('/registration')->assertSee('3 places at HCDC 2027 are confirmed')->assertSee('second.guest@example.com');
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
