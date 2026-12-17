<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InviteImportTest extends TestCase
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

    /** The downloaded template with $rows filled in under the headings, as an upload. */
    private function filledTemplate(User $admin, array $rows): UploadedFile
    {
        $response = $this->actingAs($admin)->get(route('invites.import.template'));
        $path = tempnam(sys_get_temp_dir(), 'inv').'.xlsx';
        file_put_contents($path, $response->streamedContent());

        $book = IOFactory::load($path);
        $book->getSheetByName('Invitations')->fromArray($rows, null, 'A2');
        IOFactory::createWriter($book, 'Xlsx')->save($path);

        return new UploadedFile($path, 'guests.xlsx', null, null, true);
    }

    public function test_template_has_the_columns_and_a_pass_type_list(): void
    {
        $response = $this->actingAs($this->admin())->get(route('invites.import.template'));
        $response->assertOk()->assertHeader('content-disposition', 'attachment; filename=hcdc-2027-invitations-template.xlsx');

        $path = tempnam(sys_get_temp_dir(), 'inv').'.xlsx';
        file_put_contents($path, $response->streamedContent());
        $sheet = IOFactory::load($path)->getSheetByName('Invitations');

        $this->assertSame(['Pass type *', 'Title', 'First name *', 'Last name *', 'Email *'], array_slice($sheet->rangeToArray('A1:M1')[0], 0, 5));
        $this->assertStringContainsString('Delegate', $sheet->getCell('A2')->getDataValidation()->getFormula1());
        $this->assertSame('', (string) $sheet->getCell('A2')->getValue());
    }

    public function test_upload_creates_and_emails_every_guest(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $file = $this->filledTemplate($admin, [
            ['vip', 'Hon', 'Ada', 'Example', 'Ada.Example@example.com', '08000000001', 'Chair', 'Example Trust', '', '', '', '', 'Seat front row'],
            [],
            ['Delegate', '', 'Bayo', 'Sample', 'bayo.sample@example.com'],
        ]);

        $this->actingAs($admin)->post(route('invites.import.store'), ['file' => $file, 'email' => '1'])
            ->assertRedirect(route('invites.index', ['status' => 'emailed']))
            ->assertSessionHas('success', 'Created 2 invitations. Emailed 2.');

        $ada = Invite::where('email', 'ada.example@example.com')->firstOrFail();
        $this->assertSame('VIP', $ada->type);
        $this->assertSame('08000000001', $ada->contactnumber);
        $this->assertSame('Nigeria', $ada->location);
        $this->assertSame('Seat front row', $ada->note);
        $this->assertSame($admin->id, $ada->create_user_id);
        $this->assertNotNull($ada->emailed_at);
        $this->assertMatchesRegularExpression('/^HCDC-[A-HJ-NP-Z2-9]{5}$/', $ada->code);
        Mail::assertSent(InvitationMail::class, 2);
    }

    public function test_a_bad_row_stops_the_whole_upload_and_is_listed(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $existing = new Invite(['type' => 'Guest', 'firstname' => 'Old', 'lastname' => 'Guest', 'email' => 'old.guest@example.com']);
        $existing->code = Invite::generateCode();
        $existing->save();

        $file = $this->filledTemplate($admin, [
            ['Delegate', '', 'Fine', 'Row', 'fine.row@example.com'],
            ['Wizard', '', 'Bad', 'Type', 'bad.type@example.com'],
            ['Delegate', '', 'No', 'Email', ''],
            ['Delegate', '', 'Again', 'Row', 'FINE.ROW@example.com'],
            ['Delegate', '', 'Old', 'Guest', 'old.guest@example.com'],
        ]);

        $this->actingAs($admin)->from(route('invites.import'))->post(route('invites.import.store'), ['file' => $file])
            ->assertRedirect(route('invites.import'));

        $this->assertSame(0, Invite::where('email', 'fine.row@example.com')->count());
        Mail::assertNothingSent();

        $problems = session('import_problems');
        $this->assertSame([3, 4, 5, 6], array_keys($problems));
        $this->assertStringContainsString('pass type', $problems[3]['messages'][0]);
        $this->assertStringContainsString('email', $problems[4]['messages'][0]);
        $this->assertSame('This email is also on row 2.', $problems[5]['messages'][0]);
        $this->assertSame('This guest already has an invitation ('.$existing->code.').', $problems[6]['messages'][0]);

        $this->actingAs($admin)->get(route('invites.import'))->assertOk()->assertSee('Rows to fix')->assertSee('This email is also on row 2.');
    }

    public function test_a_csv_with_its_own_headings_works(): void
    {
        $admin = $this->admin();
        $csv = "First name,Surname,Email address,Type,Organization\nChi,Example,chi.example@example.com,Speaker,Example Org\n";
        $file = UploadedFile::fake()->createWithContent('guests.csv', $csv);

        $this->actingAs($admin)->post(route('invites.import.store'), ['file' => $file])
            ->assertRedirect(route('invites.index', ['status' => 'not_sent']));

        $chi = Invite::where('email', 'chi.example@example.com')->firstOrFail();
        $this->assertSame(['Speaker', 'Example Org'], [$chi->type, $chi->organisation]);
        $this->assertNull($chi->emailed_at);
    }

    public function test_a_file_without_the_required_headings_is_refused(): void
    {
        $file = UploadedFile::fake()->createWithContent('guests.csv', "Name,Phone\nSomeone,0800\n");

        $this->actingAs($this->admin())->from(route('invites.import'))->post(route('invites.import.store'), ['file' => $file])
            ->assertRedirect(route('invites.import'))
            ->assertSessionHas('error', fn ($m) => str_contains($m, 'missing Pass type, First name, Last name, Email'));
    }

    public function test_staff_without_the_permission_cannot_upload(): void
    {
        $user = User::forceCreate(['name' => 'No Perm', 'email' => 'noperm-'.uniqid().'@example.com', 'password' => bcrypt(Str::random(32))]);
        $this->actingAs($user)->get(route('invites.import'))->assertForbidden();
        $this->actingAs($user)->get(route('invites.import.template'))->assertForbidden();
    }
}
