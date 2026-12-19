<?php

namespace App\Support;

use App\Http\Controllers\InviteImportController;
use App\Mail\InvitationMail;
use App\Models\Invite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Reading and checking a filled-in invitations template (xlsx, xls or csv). Used by the bulk upload
 * in bcommz (InviteImportController) and in the host admin (Host\InvitationController).
 * Every row is checked first; invitations are only created when no row has a problem.
 */
class InviteImport
{
    /** Other headings people are likely to use, so a hand-made sheet still works. */
    private const ALIASES = [
        'passtype' => 'type', 'type' => 'type', 'pass' => 'type',
        'title' => 'title',
        'firstname' => 'firstname', 'first' => 'firstname', 'givenname' => 'firstname',
        'lastname' => 'lastname', 'last' => 'lastname', 'surname' => 'lastname',
        'email' => 'email', 'emailaddress' => 'email',
        'phone' => 'contactnumber', 'phonenumber' => 'contactnumber', 'contactnumber' => 'contactnumber', 'mobile' => 'contactnumber',
        'designation' => 'position', 'position' => 'position', 'jobtitle' => 'position',
        'organisation' => 'organisation', 'organization' => 'organisation', 'company' => 'organisation',
        'streetaddress' => 'address', 'address' => 'address',
        'city' => 'city', 'town' => 'city', 'citytown' => 'city',
        'state' => 'state', 'region' => 'state', 'stateregion' => 'state',
        'country' => 'location', 'location' => 'location',
        'note' => 'note', 'notes' => 'note', 'notestaffonly' => 'note',
    ];

    public const MAX_ROWS = 1000;

    /** Rows as [spreadsheet row number => [field => value]], skipping blank rows. */
    public static function read($file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $reader = IOFactory::createReader(['xls' => 'Xls', 'csv' => 'Csv', 'txt' => 'Csv'][$ext] ?? 'Xlsx');
        $reader->setReadDataOnly(true);
        $book = $reader->load($file->getRealPath());
        $sheet = $book->getSheetByName('Invitations') ?? $book->getSheet(0);
        $grid = $sheet->toArray(null, true, false, false);

        $headings = array_shift($grid) ?? [];
        $map = [];
        foreach ($headings as $i => $heading) {
            $key = preg_replace('/[^a-z]/', '', strtolower((string) $heading));
            if (isset(self::ALIASES[$key]) && ! in_array(self::ALIASES[$key], $map, true)) {
                $map[$i] = self::ALIASES[$key];
            }
        }
        $missing = array_diff(['type', 'firstname', 'lastname', 'email'], $map);
        if ($missing) {
            $names = array_map(fn ($f) => rtrim(InviteImportController::COLUMNS[$f], ' *'), $missing);

            return ['error' => 'The heading row is missing '.implode(', ', $names).'. Download the template and copy your guests into it.'];
        }

        $rows = [];
        foreach ($grid as $n => $cells) {
            $row = [];
            foreach ($map as $i => $field) {
                $value = trim((string) ($cells[$i] ?? ''));
                $row[$field] = $value === '' ? null : $value;
            }
            if (array_filter($row, fn ($v) => $v !== null)) {
                $rows[$n + 2] = $row;
            }
        }

        return $rows;
    }

    /** @return array{0: array, 1: array} valid rows and [row number => [messages]] */
    public static function check(array $rows): array
    {
        $types = array_combine(array_map('strtolower', Invite::TYPES), Invite::TYPES);
        $existing = Invite::whereIn('email', array_filter(array_map(fn ($r) => strtolower($r['email'] ?? ''), $rows)))
            ->pluck('code', 'email')->mapWithKeys(fn ($code, $email) => [strtolower($email) => $code]);
        $seen = [];
        $valid = [];
        $problems = [];

        foreach ($rows as $n => $row) {
            $row['type'] = $types[strtolower($row['type'] ?? '')] ?? $row['type'];
            $row['email'] = isset($row['email']) ? strtolower($row['email']) : null;
            $row['location'] = $row['location'] ?? 'Nigeria';

            $messages = Validator::make($row, Invite::rules(), [], Invite::attributeNames())->errors()->all();
            if ($row['email']) {
                if (isset($seen[$row['email']])) {
                    $messages[] = 'This email is also on row '.$seen[$row['email']].'.';
                } elseif (isset($existing[$row['email']])) {
                    $messages[] = 'This guest already has an invitation ('.$existing[$row['email']].').';
                }
                $seen[$row['email']] ??= $n;
            }

            if ($messages) {
                $problems[$n] = ['name' => trim(($row['firstname'] ?? '').' '.($row['lastname'] ?? '')), 'messages' => $messages];
            } else {
                $valid[] = $row;
            }
        }

        return [$valid, $problems];
    }

    /** @return Invite[] */
    public static function create(array $valid): array
    {
        return DB::transaction(function () use ($valid) {
            return array_map(function ($data) {
                $invite = new Invite($data);
                $invite->code = Invite::generateCode();
                $invite->create_user_id = Auth::id();
                $invite->save();

                return $invite;
            }, $valid);
        });
    }

    /** Emails each new invitation. Returns how many could not be sent. */
    public static function email(array $invites): int
    {
        @set_time_limit(0);
        $failed = 0;
        foreach ($invites as $invite) {
            try {
                Mail::to($invite->email, $invite->full_name)->send(new InvitationMail($invite));
                $invite->forceFill(['emailed_at' => now(), 'email_count' => $invite->email_count + 1])->save();
            } catch (\Throwable $e) {
                $failed++;
                Log::error('Invitation email failed for invite '.$invite->id.': '.$e->getMessage());
            }
        }

        return $failed;
    }
}
