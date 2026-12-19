<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/** Host admin (/host/...): sign-in, access by permission, and the invitations page. */
class HostAdminPagesTest extends TestCase
{
    use DatabaseTransactions;

    private function user(array $permissions = [], string $password = 'secret-pass'): User
    {
        $user = User::forceCreate(['name' => 'Host Tester', 'email' => 'host-'.uniqid().'@example.com', 'password' => bcrypt($password)]);
        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            $user->givePermissionTo($name);
        }

        return $user;
    }

    private function admin(): User
    {
        return $this->user(['invite-manage', 'exhibition-manage']);
    }

    public function test_host_pages_send_guests_to_the_host_sign_in(): void
    {
        $this->get('/host')->assertRedirect('/host/login');
        $this->get('/host/invitations')->assertRedirect('/host/login');
        $this->get('/host/stands')->assertRedirect('/host/login');
        $this->get('/host/stand-requests')->assertRedirect('/host/login');
    }

    public function test_sign_in_page_renders_without_the_admin_nav(): void
    {
        $this->get('/host/login')
            ->assertOk()
            ->assertSee('id="host-login"', false)
            ->assertSee('action="'.route('host.login.submit').'"', false)
            ->assertSee('noindex', false)
            ->assertDontSee('class="host-nav"', false);
    }

    public function test_admin_signs_in_and_out(): void
    {
        $admin = $this->admin();

        $this->post('/host/login', ['email' => $admin->email, 'password' => 'secret-pass'])->assertRedirect(route('host.invites'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/host/invitations')->assertOk()->assertSee($admin->email)->assertSee('Sign out');

        $this->post('/host/logout')->assertRedirect(route('host.login'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_refused(): void
    {
        $admin = $this->admin();

        $this->from('/host/login')->post('/host/login', ['email' => $admin->email, 'password' => 'nope'])
            ->assertRedirect('/host/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_accounts_without_host_rights_cannot_sign_in(): void
    {
        $user = $this->user();

        $this->from('/host/login')->post('/host/login', ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertSessionHasErrors(['email' => 'This account can’t use the host admin. Ask an administrator for access.']);
        $this->assertGuest();
    }

    public function test_recaptcha_is_required_when_its_keys_are_set(): void
    {
        config(['captcha.secret' => 'test-secret', 'captcha.sitekey' => 'test-site-key']);
        $admin = $this->admin();

        $this->get('/host/login')->assertSee('g-recaptcha', false);
        $this->from('/host/login')->post('/host/login', ['email' => $admin->email, 'password' => 'secret-pass'])
            ->assertSessionHasErrors('g-recaptcha-response');
        $this->assertGuest();
    }

    public function test_exhibition_only_accounts_see_just_the_exhibition(): void
    {
        $user = $this->user(['exhibition-manage']);

        $this->post('/host/login', ['email' => $user->email, 'password' => 'secret-pass'])->assertRedirect(route('host.stands'));
        $this->get('/host/invitations')->assertForbidden();
        $this->get('/host/stands')->assertOk()->assertSee('Stand requests')->assertDontSee(route('host.invites'), false);
    }

    public function test_invitations_list_filters_by_status_and_search(): void
    {
        $admin = $this->admin();
        $emailed = $this->invite(['firstname' => 'Zainab', 'email' => 'zainab@example.com'], ['emailed_at' => now()]);
        $fresh = $this->invite(['firstname' => 'Obinna', 'email' => 'obinna@example.com']);

        $this->actingAs($admin)->get('/host/invitations')->assertOk()->assertSee($emailed->code)->assertSee($fresh->code)
            ->assertSee(route('invites.letter', $fresh), false);
        $this->actingAs($admin)->get('/host/invitations?status=emailed')->assertSee($emailed->code)->assertDontSee($fresh->code);
        $this->actingAs($admin)->get('/host/invitations?q=obinna')->assertSee($fresh->code)->assertDontSee($emailed->code);
    }

    public function test_new_invitation_is_created_and_emailed(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $response = $this->actingAs($admin)->postJson('/host/invitations', [
            'type' => 'VIP', 'title' => 'Dr', 'firstname' => 'Kemi', 'lastname' => 'Adebayo', 'email' => 'kemi@example.com', 'then' => 'email',
        ]);

        $invite = Invite::where('email', 'kemi@example.com')->firstOrFail();
        $response->assertOk()->assertJson(['redirect' => route('host.invites')]);
        $this->assertNotNull($invite->emailed_at);
        $this->assertSame('Nigeria', $invite->location);
        Mail::assertSent(InvitationMail::class, fn ($mail) => $mail->hasTo('kemi@example.com'));
        $this->actingAs($admin)->get('/host/invitations')->assertSee($invite->code)->assertSee('was emailed to', false);
    }

    public function test_new_invitation_reports_missing_fields(): void
    {
        $this->actingAs($this->admin())->postJson('/host/invitations', ['type' => 'Nobody', 'firstname' => 'A'])
            ->assertStatus(422)->assertJsonValidationErrors(['type', 'lastname', 'email']);
    }

    public function test_email_and_resend_from_the_list(): void
    {
        Mail::fake();
        $invite = $this->invite();
        $admin = $this->admin();

        $this->actingAs($admin)->postJson(route('host.invites.send', $invite))->assertOk()->assertJsonFragment(['when' => 'Emailed '.now()->format('j M')]);
        $this->actingAs($admin)->postJson(route('host.invites.send', $invite))->assertOk();
        $this->assertSame(2, $invite->fresh()->email_count);
        Mail::assertSent(InvitationMail::class, 2);
    }

    public function test_bulk_upload_checks_then_imports(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $csv = "Pass type,First name,Last name,Email\nDelegate,Amina,Bello,amina.bulk@example.com\nMedia,Chidi,Okafor,chidi.bulk@example.com\n";

        $check = $this->actingAs($admin)->post('/host/invitations/import/check', ['file' => UploadedFile::fake()->createWithContent('guests.csv', $csv)], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['name' => 'guests.csv', 'total' => 2, 'ready' => 2, 'problems' => []]);
        $this->assertSame(0, Invite::whereIn('email', ['amina.bulk@example.com', 'chidi.bulk@example.com'])->count());

        $this->actingAs($admin)->postJson('/host/invitations/import', ['token' => $check->json('token'), 'email' => true])
            ->assertOk()->assertJson(['redirect' => route('host.invites', ['status' => 'emailed'])]);
        $this->assertSame(2, Invite::whereIn('email', ['amina.bulk@example.com', 'chidi.bulk@example.com'])->whereNotNull('emailed_at')->count());
        Mail::assertSent(InvitationMail::class, 2);

        // The check can only be used once.
        $this->actingAs($admin)->postJson('/host/invitations/import', ['token' => $check->json('token')])->assertStatus(422);
    }

    public function test_bulk_upload_with_problems_imports_nothing(): void
    {
        $admin = $this->admin();
        $csv = "Pass type,First name,Last name,Email\nDelegates,Amina,Bello,amina.bad@example.com\nDelegate,Chidi,Okafor,\n";

        $check = $this->actingAs($admin)->post('/host/invitations/import/check', ['file' => UploadedFile::fake()->createWithContent('guests.csv', $csv)], ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['ready' => 0, 'token' => null]);
        $this->assertSame([2, 3], array_column($check->json('problems'), 'row'));

        $this->actingAs($admin)->postJson('/host/invitations/import', ['token' => 'anything'])->assertStatus(422);
        $this->assertSame(0, Invite::where('email', 'amina.bad@example.com')->count());
    }

    private function invite(array $details = [], array $state = []): Invite
    {
        $invite = new Invite($details + ['type' => 'Delegate', 'firstname' => 'Test', 'lastname' => 'Guest', 'email' => 'guest-'.Str::random(6).'@example.com']);
        $invite->code = Invite::generateCode();
        $invite->forceFill($state)->save();

        return $invite;
    }
}
