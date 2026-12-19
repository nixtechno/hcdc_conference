<?php

namespace Tests\Feature;

use App\Mail\StandClaimCodeMail;
use App\Mail\StandClaimedMail;
use App\Mail\StandRequestReceivedMail;
use App\Models\StandAllocation;
use App\Models\StandRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * The exhibition end to end: a stand request from /exhibit, allocated in the host admin (which
 * emails a claim code), claimed and signed in on the exhibitor portal, then released.
 */
class ExhibitionFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        $user = User::forceCreate(['name' => 'Stand Admin', 'email' => 'stands-'.uniqid().'@example.com', 'password' => bcrypt('secret-pass')]);
        Permission::firstOrCreate(['name' => 'exhibition-manage', 'guard_name' => 'web']);
        $user->givePermissionTo('exhibition-manage');

        return $user;
    }

    private function requestData(array $overrides = []): array
    {
        return $overrides + [
            'company' => 'Example Solar Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi.stand@example.com',
            'phone' => '+234 800 000 0000', 'sector' => 'Energy', 'preferred_stand' => 'B20', 'requirements' => 'Power at the back',
            'terms' => '1',
        ];
    }

    private function freeStand(): string
    {
        // Not B20: the flow tests use that one.
        return collect(\App\Support\Exhibition::freeStandIds())->first(fn ($id) => $id[0] === 'B' && $id !== 'B20');
    }

    public function test_stand_requests_need_the_terms_and_a_free_stand(): void
    {
        $this->postJson('/exhibit/stand-request', $this->requestData(['terms' => null]))
            ->assertStatus(422)->assertJsonValidationErrors('terms');

        $taken = $this->freeStand();
        $allocation = new StandAllocation(['stand' => $taken, 'company' => 'Example Co', 'contact_name' => 'A Person', 'email' => 'taken.'.uniqid().'@example.com']);
        $allocation->claim_code = StandAllocation::generateCode();
        $allocation->save();

        $this->get('/exhibit')->assertOk()->assertDontSee('<option value="'.$taken.'">', false)->assertSee('<option value="'.$this->freeStand().'">', false);
        $this->postJson('/exhibit/stand-request', $this->requestData(['preferred_stand' => $taken]))
            ->assertStatus(422)->assertJsonValidationErrors('preferred_stand');
    }

    public function test_claimed_booths_show_their_profile_on_the_floor_plan(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $stand = $this->freeStand();
        $allocation = new StandAllocation(['stand' => $stand, 'company' => 'Example Booth Ltd', 'contact_name' => 'A Person', 'email' => 'booth.'.uniqid().'@example.com']);
        $allocation->claim_code = StandAllocation::generateCode();
        $allocation->save();

        // Allocated but not claimed: no profile, and its files aren't served.
        $this->get('/exhibit')->assertSee('"'.$stand.'":null', false);

        $dir = 'exhibitor-booths/'.$allocation->id;
        \Illuminate\Support\Facades\Storage::disk('local')->put($dir.'/logo.png', 'png');
        \Illuminate\Support\Facades\Storage::disk('local')->put($dir.'/photo-1.jpg', 'jpg');
        \Illuminate\Support\Facades\Storage::disk('local')->put($dir.'/old.jpg', 'jpg');
        $this->get(route('exhibition.booth.media', [$stand, 'logo.png']))->assertNotFound();

        $allocation->forceFill([
            'status' => StandAllocation::CLAIMED, 'claimed_at' => now(), 'website' => 'https://www.example.com/',
            'about' => 'We build mini-grids.', 'logo_path' => $dir.'/logo.png', 'photos' => [$dir.'/photo-1.jpg'],
            'booth_contact_name' => 'Ada Example', 'booth_contact_email' => 'ada.booth@example.com',
        ])->save();

        $this->get('/exhibit')->assertOk()
            ->assertSee('Example Booth Ltd')->assertSee('We build mini-grids.')->assertSee('ada.booth@example.com')
            ->assertSee(json_encode(route('exhibition.booth.media', [$stand, 'logo.png'])), false);
        $this->get(route('exhibition.booth.media', [$stand, 'logo.png']))->assertOk();
        $this->get(route('exhibition.booth.media', [$stand, 'photo-1.jpg']))->assertOk();
        // Only the current logo and photos are served.
        $this->get(route('exhibition.booth.media', [$stand, 'old.jpg']))->assertNotFound();
    }

    public function test_visitors_send_a_stand_request(): void
    {
        Mail::fake();
        $this->postJson('/exhibit/stand-request', $this->requestData())->assertOk();
        Mail::assertSent(StandRequestReceivedMail::class, fn ($mail) => $mail->hasTo('kemi.stand@example.com'));

        $request = StandRequest::where('email', 'kemi.stand@example.com')->firstOrFail();
        $this->assertSame(StandRequest::NEW, $request->status);
        $this->assertSame('B20', $request->preferred_stand);
    }

    public function test_stand_request_is_validated(): void
    {
        $this->postJson('/exhibit/stand-request', $this->requestData(['preferred_stand' => 'Z99', 'phone' => '', 'email' => 'not-an-email']))
            ->assertStatus(422)->assertJsonValidationErrors(['preferred_stand', 'phone', 'email']);
    }

    public function test_the_hidden_bot_field_drops_the_request(): void
    {
        $this->postJson('/exhibit/stand-request', $this->requestData(['website' => 'http://spam.example']))->assertOk();
        $this->assertSame(0, StandRequest::where('email', 'kemi.stand@example.com')->count());
    }

    public function test_from_request_to_claimed_stand_and_back(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $request = StandRequest::create($this->requestData());

        // The request shows in the host admin, and the nav counts it.
        $this->actingAs($admin)->get('/host/stand-requests')->assertOk()->assertSee('Example Solar Ltd')->assertSee('data-new-badge >', false);

        // Allocate B20: a claim code goes out and the request is marked allocated.
        $this->actingAs($admin)->postJson('/host/stands/b20/allocate', ['request' => $request->id, 'rate' => '₦1,000,000'])
            ->assertOk()->assertJsonPath('ok', true)->assertJsonPath('state.stands.B20.status', 'sent');
        $allocation = StandAllocation::where('stand', 'B20')->firstOrFail();
        $this->assertMatchesRegularExpression('/^EXH-[A-HJ-NP-Z2-9]{6}$/', $allocation->claim_code);
        $this->assertSame('Example Solar Ltd', $allocation->company);
        $this->assertSame(StandRequest::ALLOCATED, $request->fresh()->status);
        Mail::assertSent(StandClaimCodeMail::class, fn ($mail) => $mail->hasTo('kemi.stand@example.com') && $mail->allocation->is($allocation));
        $mail = (new StandClaimCodeMail($allocation))->build();
        $html = view($mail->view, $mail->buildViewData())->render();
        $this->assertStringContainsString($allocation->claim_code, $html);
        $this->assertStringContainsString('code='.$allocation->claim_code, $html);

        // The public plan shows it as taken, without a name until it's claimed.
        $this->get('/exhibit')->assertOk()->assertSee('"B20":null', false);

        // The same stand can't be allocated twice.
        $this->actingAs($admin)->postJson('/host/stands/B20/allocate', ['company' => 'Other', 'contact' => 'Someone', 'email' => 'other@example.com'])
            ->assertStatus(422)->assertJsonValidationErrors('stand');

        // Resend.
        $this->actingAs($admin)->postJson('/host/stands/B20/resend')->assertOk();
        $this->assertSame(2, $allocation->fresh()->code_email_count);

        // The exhibitor claims it on the portal (code typed without the dash, in lower case).
        auth()->logout();
        $typed = strtolower(str_replace('-', '', $allocation->claim_code));
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => $typed])
            ->assertOk()->assertJson(['stand' => 'B20', 'company' => 'Example Solar Ltd', 'email' => 'kemi.stand@example.com']);
        $this->postJson('/exhibitor-portal/claim', ['claim_code' => $typed, 'company' => 'Example Solar Nigeria Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi.stand@example.com'])
            ->assertStatus(422)->assertJsonValidationErrors('terms');
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => $typed])->assertOk();
        $this->postJson('/exhibitor-portal/claim', ['claim_code' => $typed, 'company' => 'Example Solar Nigeria Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi.stand@example.com', 'terms' => '1'])
            ->assertOk()->assertJson(['stand' => 'B20']);
        $this->assertSame(StandAllocation::CLAIMED, $allocation->fresh()->status);
        Mail::assertSent(StandClaimedMail::class, fn ($mail) => $mail->hasTo('kemi.stand@example.com') && $mail->allocation->is($allocation));
        $this->get('/exhibit')->assertSee('"B20":{"company":"Example Solar Nigeria Ltd"', false);

        // A used code can't be claimed again.
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => $allocation->claim_code])
            ->assertStatus(422)->assertJsonValidationErrors('claim_code');

        // Sign in with email + code.
        $this->postJson('/exhibitor-portal/login', ['email' => 'other@example.com', 'access_code' => $allocation->claim_code])->assertStatus(422);
        $this->postJson('/exhibitor-portal/login', ['email' => 'KEMI.stand@example.com', 'access_code' => $allocation->claim_code])
            ->assertOk()->assertJsonPath('redirect', route('exhibitor.app.home'));
        $this->get('/exhibitor-portal')->assertRedirect(route('exhibitor.app.home'));
        $this->get('/exhibitor-portal/home')->assertOk()->assertSee('Example Solar Nigeria Ltd')->assertSee('Stand B20');
        $this->post('/exhibitor-portal/logout')->assertRedirect(route('exhibitor.portal'));
        $this->get('/exhibitor-portal')->assertOk()->assertSee('Claim your stand');
        $this->get('/exhibitor-portal/home')->assertRedirect(route('exhibitor.portal'));

        // The host releases it: available again, and the request goes back to new.
        $released = $this->actingAs($admin)->deleteJson('/host/stands/B20')->assertOk();
        $this->assertArrayNotHasKey('B20', $released->json('state.stands') ?? []);
        $this->assertNull(StandAllocation::where('stand', 'B20')->first());
        $this->assertSame(StandRequest::NEW, $request->fresh()->status);
    }

    public function test_allocate_to_someone_without_a_request(): void
    {
        Mail::fake();
        $admin = $this->admin();

        $this->actingAs($admin)->postJson('/host/stands/A02/allocate', ['company' => 'Example Telecoms'])
            ->assertStatus(422)->assertJsonValidationErrors(['contact', 'email']);
        $this->actingAs($admin)->postJson('/host/stands/A02/allocate', ['company' => 'Example Telecoms', 'contact' => 'Ada Example', 'email' => 'ada@example.com'])
            ->assertOk()->assertJsonPath('state.stands.A02.company', 'Example Telecoms');
        $this->actingAs($admin)->postJson('/host/stands/Z99/allocate', ['company' => 'X', 'contact' => 'Y', 'email' => 'y@example.com'])->assertNotFound();
        Mail::assertSent(StandClaimCodeMail::class, 1);
    }

    public function test_decline_and_reopen_a_request(): void
    {
        $admin = $this->admin();
        $request = StandRequest::create($this->requestData());

        $this->actingAs($admin)->postJson(route('host.requests.decline', $request))->assertOk();
        $this->assertSame(StandRequest::DECLINED, $request->fresh()->status);
        $this->actingAs($admin)->postJson(route('host.requests.reopen', $request))->assertOk();
        $this->assertSame(StandRequest::NEW, $request->fresh()->status);
    }

    public function test_unknown_codes_and_unclaimed_sign_ins_are_refused(): void
    {
        $this->postJson('/exhibitor-portal/claim/check', ['claim_code' => 'EXH-ZZZZZZ'])->assertStatus(422)->assertJsonValidationErrors('claim_code');

        $allocation = new StandAllocation(['stand' => 'B39', 'company' => 'Example Co', 'contact_name' => 'A Person', 'email' => 'person@example.com']);
        $allocation->claim_code = StandAllocation::generateCode();
        $allocation->save();
        $this->postJson('/exhibitor-portal/login', ['email' => 'person@example.com', 'access_code' => $allocation->claim_code])
            ->assertStatus(422)->assertJsonValidationErrors('access_code');
    }

    public function test_stand_actions_need_the_exhibition_permission(): void
    {
        $user = User::forceCreate(['name' => 'No Rights', 'email' => 'norights-'.uniqid().'@example.com', 'password' => bcrypt('secret-pass')]);

        $this->actingAs($user)->postJson('/host/stands/B01/allocate', ['company' => 'X', 'contact' => 'Y', 'email' => 'y@example.com'])->assertForbidden();
        $this->actingAs($user)->get('/host/stands')->assertForbidden();
    }
}
