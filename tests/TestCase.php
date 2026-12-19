<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        // reCAPTCHA is off in tests unless a test turns it on (see App\Support\Captcha).
        config(['captcha.secret' => null, 'captcha.sitekey' => null]);
    }
}
