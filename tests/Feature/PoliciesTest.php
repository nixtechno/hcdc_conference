<?php

namespace Tests\Feature;

use Tests\TestCase;

class PoliciesTest extends TestCase
{
    public function test_the_policies_page_has_all_three_policies(): void
    {
        $this->get('/policies')->assertOk()
            ->assertSee('id="terms"', false)->assertSee('id="data-protection"', false)->assertSee('id="cookies"', false)
            ->assertSee('Host Communities Development Conference 2027 (HCDC 2027)', false)
            ->assertDontSee('Nigeria International Energy Summit')->assertDontSee('NIES');
    }

    public function test_every_page_links_the_policies_and_has_the_cookie_banner(): void
    {
        foreach (['/', '/policies', '/exhibit', '/registration', '/speaker-registration'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee(route('policies').'#terms', false)
                ->assertSee(route('policies').'#data-protection', false)
                ->assertSee(route('policies').'#cookies', false)
                ->assertSee('data-cookie-banner', false)
                ->assertSee('info@brevityanderson.com');
        }
    }

    public function test_the_landing_page_no_longer_mentions_nies(): void
    {
        $this->get('/')->assertOk()->assertDontSee('NIES speakers')->assertDontSee('NIES sponsors')->assertDontSee('Nigeria International Energy Summit');
    }

    public function test_public_forms_ask_for_the_terms(): void
    {
        $this->get('/speaker-registration')->assertSee('name="terms"', false);
        $this->get('/exhibit')->assertSee('name="terms"', false);
        $this->get('/exhibitor-portal?tab=claim')->assertSee('name="terms"', false);
    }
}
