<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Mail\StandClaimCodeMail;
use App\Models\StandAllocation;
use App\Models\StandRequest;
use App\Support\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Host admin → Stands (/host/stands) and Stand requests (/host/stand-requests). Allocating a stand
 * emails the exhibitor a claim code; they claim it on the exhibitor portal. Every action answers
 * with the whole exhibition state (Exhibition::hostState) so the page can redraw from it.
 */
class ExhibitionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:exhibition-manage']);
    }

    public function stands()
    {
        return view('host.stands', ['state' => Exhibition::hostState()]);
    }

    public function requests()
    {
        return view('host.requests', ['state' => Exhibition::hostState()]);
    }

    /** Allocate a stand to a stand request, or to someone the team agreed terms with directly. */
    public function allocate(Request $request, string $stand)
    {
        $stand = $this->stand($stand);
        $data = $request->validate([
            'request' => ['nullable', 'integer'],
            'company' => ['required_without:request', 'nullable', 'string', 'max:190'],
            'contact' => ['required_without:request', 'nullable', 'string', 'max:190'],
            'email' => ['required_without:request', 'nullable', 'email', 'max:190'],
            'rate' => ['nullable', 'string', 'max:60'],
        ], [], ['contact' => 'contact person']);

        $allocation = DB::transaction(function () use ($data, $stand) {
            if (StandAllocation::where('stand', $stand)->lockForUpdate()->exists()) {
                throw ValidationException::withMessages(['stand' => "Stand {$stand} has just been allocated by someone else. Pick another."]);
            }

            $standRequest = null;
            if (! empty($data['request'])) {
                $standRequest = StandRequest::lockForUpdate()->find($data['request']);
                if (! $standRequest || $standRequest->status !== StandRequest::NEW) {
                    throw ValidationException::withMessages(['request' => 'That request has already been dealt with. Reload the page.']);
                }
            }

            $allocation = new StandAllocation([
                'stand' => $stand,
                'stand_request_id' => optional($standRequest)->id,
                'company' => $standRequest ? $standRequest->company : $data['company'],
                'contact_name' => $standRequest ? $standRequest->contact_name : $data['contact'],
                'email' => $standRequest ? $standRequest->email : $data['email'],
                'phone' => optional($standRequest)->phone,
                'rate' => $data['rate'] ?? null,
            ]);
            $allocation->claim_code = StandAllocation::generateCode();
            $allocation->allocated_by = Auth::id();
            $allocation->save();

            if ($standRequest) {
                $standRequest->forceFill(['status' => StandRequest::ALLOCATED, 'stand' => $stand, 'decided_at' => now(), 'decided_by' => Auth::id()])->save();
            }

            return $allocation;
        });

        $sent = $this->sendCode($allocation);

        return $this->state($sent
            ? "Stand <b>{$stand}</b> allocated. Claim code <b>{$allocation->claim_code}</b> emailed to <b>".e($allocation->email).'</b>.'
            : "Stand <b>{$stand}</b> allocated with claim code <b>{$allocation->claim_code}</b>, but the email couldn’t be sent. Check the mail settings, then use Resend.", $sent);
    }

    public function resend(string $stand)
    {
        $allocation = StandAllocation::where('stand', $this->stand($stand))->firstOrFail();
        if ($allocation->is_claimed) {
            return $this->state("Stand <b>{$allocation->stand}</b> has already been claimed.", false);
        }

        return $this->sendCode($allocation)
            ? $this->state('Claim code resent to <b>'.e($allocation->email).'</b>.')
            : $this->state('The email couldn’t be sent. Check the mail settings and try again.', false);
    }

    /** Cancel an allocation (code not used yet) or release a claimed stand. Either way it's available again. */
    public function release(string $stand)
    {
        $stand = $this->stand($stand);
        $allocation = StandAllocation::where('stand', $stand)->first();
        if (! $allocation) {
            return $this->state("Stand <b>{$stand}</b> is already available.");
        }

        DB::transaction(function () use ($allocation) {
            if ($allocation->stand_request_id) {
                StandRequest::whereKey($allocation->stand_request_id)->update(['status' => StandRequest::NEW, 'stand' => null, 'decided_at' => null, 'decided_by' => null]);
            }
            $allocation->delete();
        });

        return $this->state($allocation->is_claimed
            ? "Stand <b>{$stand}</b> released from ".e($allocation->company).'. It’s available again.'
            : "Stand <b>{$stand}</b> is available again. Its claim code no longer works.");
    }

    public function decline(StandRequest $standRequest)
    {
        if ($standRequest->status !== StandRequest::NEW) {
            return $this->state('That request has already been dealt with.', false);
        }
        $standRequest->forceFill(['status' => StandRequest::DECLINED, 'decided_at' => now(), 'decided_by' => Auth::id()])->save();

        return $this->state('Request from <b>'.e($standRequest->company).'</b> declined.');
    }

    public function reopen(StandRequest $standRequest)
    {
        if ($standRequest->status === StandRequest::DECLINED) {
            $standRequest->forceFill(['status' => StandRequest::NEW, 'decided_at' => null, 'decided_by' => null])->save();
        }

        return $this->state('Request from <b>'.e($standRequest->company).'</b> reopened.');
    }

    private function stand(string $stand): string
    {
        $stand = strtoupper($stand);
        abort_unless(Exhibition::exists($stand), 404);

        return $stand;
    }

    private function sendCode(StandAllocation $allocation): bool
    {
        try {
            Mail::to($allocation->email, $allocation->contact_name)->send(new StandClaimCodeMail($allocation));
        } catch (\Throwable $e) {
            Log::error('Stand claim code email failed for stand '.$allocation->stand.': '.$e->getMessage());

            return false;
        }
        $allocation->forceFill(['code_sent_at' => now(), 'code_email_count' => $allocation->code_email_count + 1])->save();

        return true;
    }

    private function state(string $message, bool $ok = true)
    {
        return response()->json(['message' => $message, 'ok' => $ok, 'state' => Exhibition::hostState()]);
    }
}
