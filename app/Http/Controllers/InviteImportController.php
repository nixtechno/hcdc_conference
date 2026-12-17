<?php

namespace App\Http\Controllers;

use App\Mail\InvitationMail;
use App\Models\Invite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * bcommz → Invitations → Bulk upload. Staff download an Excel template, fill in one guest per row
 * and upload it (xlsx, xls or csv). Every row is checked first: if any row has a problem nothing is
 * created and the problems are listed by row, so the file can be fixed and uploaded again.
 */
class InviteImportController extends Controller
{
    /** Template columns: field => heading. Headings ending in * are required. */
    public const COLUMNS = [
        'type' => 'Pass type *',
        'title' => 'Title',
        'firstname' => 'First name *',
        'lastname' => 'Last name *',
        'email' => 'Email *',
        'contactnumber' => 'Phone',
        'position' => 'Designation',
        'organisation' => 'Organisation',
        'address' => 'Street address',
        'city' => 'City',
        'state' => 'State',
        'location' => 'Country',
        'note' => 'Note (staff only)',
    ];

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

    private const MAX_ROWS = 1000;

    public function __construct()
    {
        $this->middleware(['auth', 'permission:invite-manage']);
    }

    public function create()
    {
        return view('invites.import', ['problems' => session('import_problems', [])]);
    }

    public function template()
    {
        $book = new Spreadsheet();
        $sheet = $book->getActiveSheet()->setTitle('Invitations');
        $last = count(self::COLUMNS);
        $lastCol = $this->col($last);

        foreach (array_values(self::COLUMNS) as $i => $heading) {
            $sheet->setCellValue($this->col($i + 1).'1', $heading);
            $sheet->getColumnDimension($this->col($i + 1))->setWidth(max(14, strlen($heading) + 6));
        }
        $sheet->getStyle("A1:{$lastCol}1")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A1:{$lastCol}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0D3F33');
        $sheet->freezePane('A2');

        // Keep phone numbers as typed (leading 0 or +234).
        $phoneCol = $this->col(array_search('contactnumber', array_keys(self::COLUMNS)) + 1);
        $sheet->getStyle("{$phoneCol}2:{$phoneCol}".(self::MAX_ROWS + 1))->getNumberFormat()->setFormatCode('@');

        $this->dropdown($sheet, 'type', Invite::TYPES, 'Pick a pass type from the list.');
        $this->dropdown($sheet, 'title', ['Mr', 'Mrs', 'Ms', 'Dr', 'Professor', 'Engr', 'Hon', 'HE', 'Dame', 'Sir', 'Other'], null);

        $help = $book->createSheet()->setTitle('How to fill this in');
        $lines = [
            ['How to fill in the invitations template'],
            [''],
            ['One guest per row on the Invitations sheet. Leave the heading row as it is.'],
            ['Columns marked * are required: Pass type, First name, Last name and Email.'],
            ['Pass type must be one of: '.implode(', ', Invite::TYPES).'.'],
            ['Country is left as Nigeria when blank.'],
            ['Each email address can appear once, and not for a guest who already has an invitation.'],
            ['Note is for staff only; the guest never sees it.'],
            ['Up to '.self::MAX_ROWS.' guests per file. A registration code is created for each guest on upload.'],
            [''],
            ['If any row has a problem, nothing is created: the upload page lists the problems by row number.'],
        ];
        $help->fromArray($lines);
        $help->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $help->getColumnDimension('A')->setWidth(110);
        $book->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($book) {
            (new Xlsx($book))->save('php://output');
        }, 'hcdc-2027-invitations-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:xlsx,xls,csv,txt'],
        ], ['file.mimes' => 'Upload the template as an Excel (.xlsx, .xls) or CSV file.'], ['file' => 'file']);

        try {
            $rows = $this->readRows($request->file('file'));
        } catch (\Throwable $e) {
            Log::warning('Invite bulk upload could not be read: '.$e->getMessage());

            return back()->with('error', 'That file could not be read. Save it as .xlsx or .csv from the template and try again.');
        }

        if (isset($rows['error'])) {
            return back()->with('error', $rows['error']);
        }
        if ($rows === []) {
            return back()->with('error', 'The file has no guests in it. Add one guest per row under the heading row.');
        }
        if (count($rows) > self::MAX_ROWS) {
            return back()->with('error', 'That file has '.count($rows).' guests. Upload at most '.self::MAX_ROWS.' at a time.');
        }

        [$valid, $problems] = $this->check($rows);
        if ($problems) {
            return back()->with('import_problems', $problems)
                ->with('error', 'Nothing was created. Fix the '.count($problems).' '.(count($problems) === 1 ? 'row' : 'rows').' below and upload the file again.');
        }

        $invites = DB::transaction(function () use ($valid) {
            return array_map(function ($data) {
                $invite = new Invite($data);
                $invite->code = Invite::generateCode();
                $invite->create_user_id = Auth::id();
                $invite->save();

                return $invite;
            }, $valid);
        });

        $message = 'Created '.count($invites).' '.(count($invites) === 1 ? 'invitation' : 'invitations').'.';

        if ($request->boolean('email')) {
            @set_time_limit(0);
            $failed = 0;
            foreach ($invites as $invite) {
                try {
                    Mail::to($invite->email, $invite->full_name)->send(new InvitationMail($invite));
                    $invite->forceFill(['emailed_at' => now(), 'email_count' => 1])->save();
                } catch (\Throwable $e) {
                    $failed++;
                    Log::error('Invitation email failed for invite '.$invite->id.': '.$e->getMessage());
                }
            }
            $sent = count($invites) - $failed;
            $message .= ' Emailed '.$sent.'.';
            if ($failed) {
                return redirect()->route('invites.index', ['status' => 'not_sent'])
                    ->with('error', $message.' '.$failed.' could not be sent; they are listed under Not sent. Check the mail settings and use Email on each.');
            }

            return redirect()->route('invites.index', ['status' => 'emailed'])->with('success', $message);
        }

        return redirect()->route('invites.index', ['status' => 'not_sent'])
            ->with('success', $message.' They are under Not sent: print or email them from the list.');
    }

    /** Rows as [spreadsheet row number => [field => value]], skipping blank rows. */
    private function readRows($file): array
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
            $names = array_map(fn ($f) => rtrim(self::COLUMNS[$f], ' *'), $missing);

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
    private function check(array $rows): array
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

    private function dropdown($sheet, string $field, array $options, ?string $prompt): void
    {
        $col = $this->col(array_search($field, array_keys(self::COLUMNS)) + 1);
        $rule = new DataValidation();
        $rule->setType(DataValidation::TYPE_LIST)
            ->setAllowBlank(true)
            ->setShowDropDown(true)
            ->setShowErrorMessage(true)
            ->setErrorTitle('Not in the list')
            ->setError('Pick a value from the list.')
            ->setFormula1('"'.implode(',', $options).'"');
        if ($prompt) {
            $rule->setShowInputMessage(true)->setPrompt($prompt);
        }
        $sheet->setDataValidation("{$col}2:{$col}".(self::MAX_ROWS + 1), $rule);
    }

    private function col(int $n): string
    {
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($n);
    }
}
