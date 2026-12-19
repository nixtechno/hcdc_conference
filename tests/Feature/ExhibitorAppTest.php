<?php

namespace Tests\Feature;

use App\Models\ExhibitorScan;
use App\Models\Profile;
use App\Models\StandAllocation;
use App\Support\ExhibitorSession;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** The exhibitor app: signed-in pages, badge scans (online and synced from the offline queue), notes, export, booth profile. */
class ExhibitorAppTest extends TestCase
{
    use DatabaseTransactions;

    /** A claimed stand on a free spot (the local database may already hold some). */
    private function stand(array $attrs = []): StandAllocation
    {
        $taken = StandAllocation::pluck('stand')->all();
        $stand = collect(\App\Support\Exhibition::standIds())->first(fn ($id) => ! in_array($id, $taken, true));
        $a = new StandAllocation(['stand' => $stand, 'company' => 'Example Solar Ltd', 'contact_name' => 'Kemi Adebayo', 'email' => 'kemi.'.uniqid().'@example.com']);
        $a->claim_code = StandAllocation::generateCode();
        $a->status = StandAllocation::CLAIMED;
        $a->claimed_at = now();
        $a->forceFill($attrs)->save();

        return $a;
    }

    private function signIn(StandAllocation $a): self
    {
        return $this->withSession([ExhibitorSession::SESSION_KEY => $a->id]);
    }

    private function visitor(array $attrs = []): Profile
    {
        $code = 'HCDC-'.strtoupper(substr(str_shuffle('ABCDEFGHJKMNPQRSTUVWXYZ23456789'), 0, 5));

        return Profile::forceCreate($attrs + [
            'title' => 'Mrs', 'firstname' => 'Amina', 'lastname' => 'Bello', 'email' => 'amina.'.uniqid().'@example.com',
            'organisation' => 'Example Community Trust', 'position' => 'Programme Lead', 'contactnumber' => '+234 800 000 0001',
            'tracking_code' => $code, 'type' => 'Delegate',
        ]);
    }

    public function test_app_pages_need_a_signed_in_exhibitor(): void
    {
        foreach (['home', 'visitors', 'scan', 'booth', 'booth/edit', 'account', 'install'] as $page) {
            $this->get('/exhibitor-portal/'.$page)->assertRedirect(route('exhibitor.portal'));
        }
        $this->postJson('/exhibitor-portal/scans', ['code' => 'HCDC-AAAAA'])->assertStatus(401)->assertJson(['signedOut' => true]);
    }

    public function test_a_released_stand_signs_the_exhibitor_out(): void
    {
        $a = $this->stand();
        $this->signIn($a)->get('/exhibitor-portal/home')->assertOk();
        $a->delete();
        $this->get('/exhibitor-portal/home')->assertRedirect(route('exhibitor.portal'));
    }

    public function test_every_screen_renders(): void
    {
        $a = $this->stand();
        $p = $this->visitor();
        $scan = $a->scans()->create(['profile_id' => $p->id, 'badge_code' => $p->tracking_code, 'scanned_at' => now()]);
        $this->signIn($a);

        $this->get('/exhibitor-portal/home')->assertOk()->assertSee('Example Solar Ltd')->assertSee('Mrs Amina Bello')->assertSee('manifest.webmanifest');
        $this->get('/exhibitor-portal/visitors')->assertOk()->assertSee('1 scanned · 1 today')->assertSee('Example Community Trust');
        $this->get('/exhibitor-portal/visitors?q=bello')->assertOk()->assertSee('Mrs Amina Bello');
        $this->get('/exhibitor-portal/visitors?q=nobody')->assertOk()->assertSee('No visitors match that.');
        $this->get('/exhibitor-portal/visitors/'.$scan->id)->assertOk()->assertSee('Programme Lead · Example Community Trust')->assertSee('tel:+2348000000001', false);
        $this->get('/exhibitor-portal/scan')->assertOk()->assertSee('Point the camera at the QR code')->assertDontSee('Type code');
        $this->get('/exhibitor-portal/booth')->assertOk()->assertSee('Booth profile');
        $this->get('/exhibitor-portal/booth/edit')->assertOk()->assertSee('Edit booth');
        $this->get('/exhibitor-portal/account')->assertOk()->assertSee('Pending scans')->assertSee('Ask at the exhibition desk');
        $this->get('/exhibitor-portal/install')->assertOk()->assertSee('Add to Home Screen');
    }

    public function test_scanning_a_badge_saves_the_visitor_once(): void
    {
        $a = $this->stand();
        $p = $this->visitor();
        $this->signIn($a);

        // The QR may carry the code alone, in lower case, or inside a link.
        $this->postJson('/exhibitor-portal/scans', ['code' => strtolower($p->tracking_code)])
            ->assertOk()->assertJson(['status' => 'saved', 'count' => 1, 'scan' => ['name' => 'Mrs Amina Bello', 'organisation' => 'Example Community Trust']]);
        $this->postJson('/exhibitor-portal/scans', ['code' => 'https://example.com/badge/'.$p->tracking_code])
            ->assertOk()->assertJson(['status' => 'already', 'count' => 1]);
        $this->assertSame(1, ExhibitorScan::where('stand_allocation_id', $a->id)->count());

        // Another stand scanning the same visitor gets its own record.
        $other = $this->stand();
        $this->signIn($other)->postJson('/exhibitor-portal/scans', ['code' => $p->tracking_code])->assertOk()->assertJson(['status' => 'saved', 'count' => 1]);
    }

    public function test_queued_scans_keep_the_time_they_were_scanned(): void
    {
        $a = $this->stand();
        $p = $this->visitor();
        $at = now()->subHours(3)->startOfMinute();

        $this->signIn($a)->postJson('/exhibitor-portal/scans', ['code' => $p->tracking_code, 'client_id' => 'q-1', 'scanned_at' => $at->toIso8601String()])->assertOk();
        $this->assertTrue($at->equalTo(ExhibitorScan::where('client_id', 'q-1')->value('scanned_at')));

        // A phone clock in the future falls back to now.
        $q = $this->visitor();
        $this->postJson('/exhibitor-portal/scans', ['code' => $q->tracking_code, 'scanned_at' => now()->addDay()->toIso8601String()])->assertOk();
        $this->assertTrue(ExhibitorScan::where('profile_id', $q->id)->value('scanned_at')->lessThanOrEqualTo(now()));
    }

    public function test_unknown_badges_are_refused_and_limited(): void
    {
        $a = $this->stand();
        $this->signIn($a);
        $this->postJson('/exhibitor-portal/scans', ['code' => 'not a badge'])->assertStatus(422)->assertJsonValidationErrors('code');
        // A bcommz profile id badge isn't accepted: only HCDC invitation codes are.
        $this->postJson('/exhibitor-portal/scans', ['code' => '1234'])->assertStatus(422);

        for ($i = 0; $i < 20; $i++) {
            $this->postJson('/exhibitor-portal/scans', ['code' => 'HCDC-ZZZ'.$i.'Z']);
        }
        $p = $this->visitor();
        $this->postJson('/exhibitor-portal/scans', ['code' => $p->tracking_code])->assertStatus(422)->assertJsonFragment(['Too many unrecognised badges. Wait a few minutes, then scan again.']);
    }

    public function test_notes_contact_card_and_export_belong_to_the_stand(): void
    {
        $a = $this->stand();
        $p = $this->visitor(['firstname' => '=cmd', 'lastname' => 'Bello']);
        $scan = $a->scans()->create(['profile_id' => $p->id, 'badge_code' => $p->tracking_code, 'scanned_at' => now()]);
        $this->signIn($a);

        $this->postJson('/exhibitor-portal/visitors/'.$scan->id.'/note', ['note' => 'Wants supplier training details'])->assertOk();
        $this->assertSame('Wants supplier training details', $scan->fresh()->note);

        $vcf = $this->get('/exhibitor-portal/visitors/'.$scan->id.'/contact.vcf')->assertOk();
        $this->assertStringContainsString('BEGIN:VCARD', $vcf->getContent());
        $this->assertStringContainsString('ORG:Example Community Trust', $vcf->getContent());

        $csv = $this->get('/exhibitor-portal/visitors/export')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=cmd", $csv);
        $this->assertStringContainsString('Wants supplier training details', $csv);

        // Another stand can't see or change it.
        $other = $this->stand();
        $this->signIn($other);
        $this->get('/exhibitor-portal/visitors/'.$scan->id)->assertNotFound();
        $this->postJson('/exhibitor-portal/visitors/'.$scan->id.'/note', ['note' => 'x'])->assertNotFound();
        $this->get('/exhibitor-portal/visitors/'.$scan->id.'/contact.vcf')->assertNotFound();
        $this->assertStringNotContainsString('Bello', $this->get('/exhibitor-portal/visitors/export')->streamedContent());
    }

    public function test_booth_profile_logo_and_photos(): void
    {
        Storage::fake('local');
        $a = $this->stand();
        $this->signIn($a);

        $this->post('/exhibitor-portal/booth', [
            'company' => 'Example Solar Nigeria Ltd', 'website' => 'www.example.com', 'about' => 'Solar mini-grids for host communities.',
            'booth_contact_name' => 'Tunde Ade', 'booth_contact_email' => 'tunde@example.com',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ])->assertRedirect(route('exhibitor.app.booth'));
        $a->refresh();
        $this->assertSame('https://www.example.com', $a->website);
        $this->assertSame('Example Solar Nigeria Ltd', $a->company);
        Storage::disk('local')->assertExists($a->logo_path);
        $this->get('/exhibitor-portal/booth/media/'.basename($a->logo_path))->assertOk();

        $this->post('/exhibitor-portal/booth', ['company' => 'X', 'about' => str_repeat('word ', 61)])->assertSessionHasErrors('about');

        $this->post('/exhibitor-portal/booth/photos', ['photo' => UploadedFile::fake()->image('booth.jpg', 800, 600)])->assertRedirect(route('exhibitor.app.booth'));
        $photo = $a->fresh()->photos[0];
        Storage::disk('local')->assertExists($photo);
        $this->get('/exhibitor-portal/booth')->assertSee('1 of 6')->assertSee('Cover');

        // Another stand can't load this stand's files.
        $other = $this->stand();
        $this->signIn($other)->get('/exhibitor-portal/booth/media/'.basename($photo))->assertNotFound();

        $this->signIn($a)->delete('/exhibitor-portal/booth/photos/0')->assertRedirect(route('exhibitor.app.booth'));
        $this->assertSame([], $a->fresh()->photos);
        Storage::disk('local')->assertMissing($photo);
    }

    public function test_manifest_and_service_worker(): void
    {
        $this->get('/exhibitor-portal/manifest.webmanifest')->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json')
            ->assertJson(['start_url' => '/exhibitor-portal/home', 'display' => 'standalone']);
        $sw = $this->get('/exhibitor-portal/sw.js')->assertOk();
        $this->assertStringContainsString('javascript', $sw->headers->get('Content-Type'));
        $this->assertStringNotContainsString('__VERSION__', $sw->getContent());
    }

    public function test_the_remember_cookie_survives_a_new_session_until_the_code_changes(): void
    {
        $a = $this->stand();
        $a->forceFill(['claim_code' => 'EXH-'.strtoupper(substr(uniqid(), -6))])->save();
        $code = $a->claim_code;

        $login = $this->postJson('/exhibitor-portal/login', ['email' => $a->email, 'access_code' => $code])->assertOk();
        $cookie = collect($login->headers->getCookies())->first(fn ($c) => $c->getName() === ExhibitorSession::COOKIE);
        $this->assertNotNull($cookie);

        // New session, same phone: still signed in.
        $this->flushSession();
        $this->withUnencryptedCookie(ExhibitorSession::COOKIE, $cookie->getValue())->get('/exhibitor-portal/home')->assertOk();

        // A new code from the host signs that phone out.
        $this->flushSession();
        $a->forceFill(['claim_code' => StandAllocation::generateCode()])->save();
        $this->withUnencryptedCookie(ExhibitorSession::COOKIE, $cookie->getValue())->get('/exhibitor-portal/home')->assertRedirect(route('exhibitor.portal'));
    }
}
