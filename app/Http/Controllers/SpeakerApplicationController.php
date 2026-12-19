<?php

namespace App\Http\Controllers;

use App\Mail\SpeakerApplicationReceivedMail;
use App\Models\SpeakerApplication;
use App\Support\Captcha;
use App\Support\SpeakerProgramme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * The public speaker form (/speaker-registration): three steps, sent with JavaScript, with
 * reCAPTCHA. Saves the application and the headshot (privately), then emails the applicant to say
 * it was received. The programme committee reviews applications on the host admin's Speakers page.
 */
class SpeakerApplicationController extends Controller
{
    public function show()
    {
        return view('site.speaker-registration', [
            'tracks' => SpeakerProgramme::TRACKS,
            'formats' => SpeakerProgramme::FORMATS,
        ]);
    }

    public function store(Request $request)
    {
        $words = fn (int $limit) => function ($attribute, $value, $fail) use ($limit) {
            if (SpeakerProgramme::words($value) > $limit) {
                $fail("Please keep the :attribute to {$limit} words or fewer.");
            }
        };

        $data = $request->validate([
            'title' => ['required', 'string', 'max:20'],
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'contactnumber' => ['required', 'string', 'max:40'],
            'organisation' => ['required', 'string', 'max:190'],
            'position' => ['required', 'string', 'max:190'],
            'location' => ['required', 'string', 'max:120'],
            'track' => ['required', Rule::in(array_keys(SpeakerProgramme::TRACKS))],
            'format' => ['required', Rule::in(SpeakerProgramme::FORMATS)],
            'talk_title' => ['required', 'string', 'max:140'],
            'abstractq' => ['required', 'string', 'max:4000', $words(SpeakerProgramme::ABSTRACT_WORDS)],
            'bio' => ['required', 'string', 'max:2000', $words(SpeakerProgramme::BIO_WORDS)],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'linkedin' => ['nullable', 'url', 'max:190'],
            'twitter' => ['nullable', 'string', 'max:60'],
            'facebook' => ['nullable', 'url', 'max:190'],
            'consent' => ['accepted'],
            'terms' => ['accepted'],
        ] + Captcha::rules(), [
            'terms.accepted' => 'Please accept the terms and conditions and the data protection policy.',
            'photo.mimes' => 'Upload a JPG, PNG or WebP photo.',
            'photo.max' => 'The photo must be under 5 MB.',
            'consent.accepted' => 'Please confirm the details and agree to publication if selected.',
        ] + Captcha::messages(), [
            'firstname' => 'first name', 'lastname' => 'last name', 'contactnumber' => 'phone number',
            'position' => 'designation', 'location' => 'country', 'talk_title' => 'proposed title',
            'abstractq' => 'abstract', 'bio' => 'biography', 'linkedin' => 'LinkedIn link', 'facebook' => 'Facebook link',
        ]);

        $application = new SpeakerApplication(collect($data)->except(['abstractq', 'photo', 'consent', 'terms', Captcha::FIELD])->all());
        $application->abstract = $data['abstractq'];
        $application->twitter = isset($data['twitter']) ? ltrim(trim($data['twitter']), '@') : null;
        $application->photo_path = $request->file('photo')->store('speaker-photos', 'local');
        $application->save();

        try {
            Mail::to($application->email, $application->full_name)->send(new SpeakerApplicationReceivedMail($application));
        } catch (\Throwable $e) {
            Log::error('Speaker application email failed for application '.$application->id.': '.$e->getMessage());
        }

        return response()->json(['ok' => true]);
    }

}
