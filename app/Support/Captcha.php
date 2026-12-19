<?php

namespace App\Support;

/**
 * Google reCAPTCHA (v2 checkbox) for public forms and sign-ins: the host admin and exhibitor portal
 * sign-ins, the exhibitor claim-code step, the stand request form, the speaker form and the
 * registration confirmation. Forms inside the portals don't use it.
 *
 * It is on whenever NOCAPTCHA_SITEKEY and NOCAPTCHA_SECRET are set (config/captcha.php). Views add
 * the widget with @include('partials.captcha'); controllers merge Captcha::rules() into validation.
 */
class Captcha
{
    public const FIELD = 'g-recaptcha-response';

    public static function enabled(): bool
    {
        return filled(config('captcha.secret')) && filled(config('captcha.sitekey'));
    }

    public static function rules(): array
    {
        return self::enabled() ? [self::FIELD => ['required', 'captcha']] : [];
    }

    public static function messages(): array
    {
        return [
            self::FIELD.'.required' => 'Tick “I’m not a robot” first.',
            self::FIELD.'.captcha' => 'The robot check didn’t go through. Tick the box again.',
        ];
    }
}
