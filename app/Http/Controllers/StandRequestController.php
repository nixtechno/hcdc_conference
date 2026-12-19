<?php

namespace App\Http\Controllers;

use App\Mail\StandRequestReceivedMail;
use App\Models\StandRequest;
use App\Support\Captcha;
use App\Support\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * The stand request form on the public exhibition page (/exhibit), with reCAPTCHA. Reviewed in the host
 * admin. The requester gets an acknowledgement email (StandRequestReceivedMail).
 */
class StandRequestController extends Controller
{
    public function store(Request $request)
    {
        // Bots fill every field; people never see this one.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'company' => ['required', 'string', 'max:190'],
            'contact_name' => ['required', 'string', 'max:190'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'sector' => ['nullable', 'string', 'max:190'],
            'preferred_stand' => ['nullable', Rule::in(Exhibition::preferenceOptions())],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'terms' => ['accepted'],
        ] + Captcha::rules(), [
            'terms.accepted' => 'Please accept the terms and conditions and the data protection policy.',
        ] + Captcha::messages(), ['contact_name' => 'contact person', 'preferred_stand' => 'preferred stand']);
        unset($data['terms'], $data[Captcha::FIELD]);

        $standRequest = StandRequest::create($data);

        try {
            Mail::to($standRequest->email, $standRequest->contact_name)->send(new StandRequestReceivedMail($standRequest));
        } catch (\Throwable $e) {
            Log::error('Stand request email failed for request '.$standRequest->id.': '.$e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
