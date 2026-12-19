<?php

namespace Tests\Feature;

use App\Mail\SpeakerApplicationReceivedMail;
use App\Models\SpeakerApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/** The public speaker form (/speaker-registration) and the host admin's Speakers page. */
class SpeakerApplicationTest extends TestCase
{
    use DatabaseTransactions;

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Dr', 'firstname' => 'Ngozi', 'lastname' => 'Example', 'email' => 'ngozi.speaker@example.com',
            'contactnumber' => '+234 800 000 0002', 'organisation' => 'Example Development Trust', 'position' => 'Chair',
            'location' => 'Nigeria', 'track' => 'governance', 'format' => 'Panel discussion',
            'talk_title' => 'Trustees who deliver', 'abstractq' => 'How trusts can report better to their communities.',
            'bio' => 'Ngozi chairs an example trust.', 'twitter' => '@ngozi_example', 'linkedin' => 'https://linkedin.com/in/example',
            'consent' => '1', 'terms' => '1', 'photo' => UploadedFile::fake()->image('ngozi.jpg', 400, 400),
        ];
    }

    private function reviewer(): User
    {
        $user = User::forceCreate(['name' => 'Programme Lead', 'email' => 'programme-'.uniqid().'@example.com', 'password' => bcrypt('secret-pass')]);
        Permission::firstOrCreate(['name' => 'speaker-manage', 'guard_name' => 'web']);
        $user->givePermissionTo('speaker-manage');

        return $user;
    }

    public function test_the_form_page_renders_with_its_tracks(): void
    {
        $this->get('/speaker-registration')->assertOk()
            ->assertSee('action="'.route('speaker.registration.store').'"', false)
            ->assertSee('Governance &amp; Trustee Effectiveness', false);
    }

    public function test_an_application_is_saved_with_its_photo_and_acknowledged(): void
    {
        Storage::fake('local');
        Mail::fake();

        $this->postJson('/speaker-registration', $this->form())->assertOk()->assertJson(['ok' => true]);

        $application = SpeakerApplication::where('email', 'ngozi.speaker@example.com')->firstOrFail();
        $this->assertSame('How trusts can report better to their communities.', $application->abstract);
        $this->assertSame('ngozi_example', $application->twitter);
        Storage::disk('local')->assertExists($application->photo_path);
        Mail::assertSent(SpeakerApplicationReceivedMail::class, fn ($mail) => $mail->hasTo('ngozi.speaker@example.com'));

        $mail = (new SpeakerApplicationReceivedMail($application))->build();
        $this->assertStringContainsString('Trustees who deliver', view($mail->view, $mail->buildViewData())->render());
    }

    public function test_the_form_is_validated(): void
    {
        $tooLong = implode(' ', array_fill(0, 151, 'word'));

        $this->postJson('/speaker-registration', $this->form(['track' => 'nope', 'bio' => $tooLong, 'consent' => null, 'photo' => UploadedFile::fake()->create('cv.pdf', 10)]))
            ->assertStatus(422)->assertJsonValidationErrors(['track', 'bio', 'consent', 'photo']);
        $this->assertSame(0, SpeakerApplication::where('email', 'ngozi.speaker@example.com')->count());
    }

    public function test_reviewers_see_applications_their_photos_and_the_export(): void
    {
        Storage::fake('local');
        Mail::fake();
        $this->postJson('/speaker-registration', $this->form())->assertOk();
        $application = SpeakerApplication::where('email', 'ngozi.speaker@example.com')->firstOrFail();
        $reviewer = $this->reviewer();

        $this->get('/host/speakers')->assertRedirect('/host/login');
        $this->get(route('host.speakers.photo', $application))->assertRedirect('/host/login');

        $this->actingAs($reviewer)->get('/host/speakers')->assertOk()->assertSee('Trustees who deliver')->assertSee('Dr Ngozi Example');
        $this->actingAs($reviewer)->get('/host/speakers?track=energy')->assertDontSee('Trustees who deliver');
        $this->actingAs($reviewer)->get(route('host.speakers.show', $application))->assertOk()
            ->assertSee('How trusts can report better to their communities.')->assertSee(route('host.speakers.photo', $application), false);
        $this->actingAs($reviewer)->get(route('host.speakers.photo', $application))->assertOk();

        $csv = $this->actingAs($reviewer)->get('/host/speakers/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('Trustees who deliver', $csv);

        // A speaker-only account signs in to the Speakers page and sees nothing else.
        $this->post('/host/logout');
        $this->post('/host/login', ['email' => $reviewer->email, 'password' => 'secret-pass'])->assertRedirect(route('host.speakers'));
        $this->get('/host/stands')->assertForbidden();
    }
}
