<?php

namespace App\Http\Controllers;

use App\Models\Invite;
use App\Support\InviteImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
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
        'group' => 'Group',
    ];

    private const MAX_ROWS = InviteImport::MAX_ROWS;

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
            ['Group (optional): give people who register with one code the same group name, e.g. "Example Trust team". The first row of a group gets the letter and the code; everyone in the group is on that code and gets their own badge.'],
            ['Leave Group blank and each row gets its own code. One code can register up to '.Invite::MAX_PASSES.' people.'],
            ['Country is left as Nigeria when blank.'],
            ['Each email address can appear once, and not for a guest who already has an invitation.'],
            ['Note is for staff only; the guest never sees it.'],
            ['Up to '.self::MAX_ROWS.' guests per file. A registration code is created for each guest, or each group, on upload.'],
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
            $rows = InviteImport::read($request->file('file'));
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

        [$valid, $problems] = InviteImport::check($rows);
        if ($problems) {
            return back()->with('import_problems', $problems)
                ->with('error', 'Nothing was created. Fix the '.count($problems).' '.(count($problems) === 1 ? 'row' : 'rows').' below and upload the file again.');
        }

        $invites = InviteImport::create($valid);

        $message = 'Created '.count($invites).' '.(count($invites) === 1 ? 'invitation' : 'invitations').'.';

        if ($request->boolean('email')) {
            $failed = InviteImport::email($invites);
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
