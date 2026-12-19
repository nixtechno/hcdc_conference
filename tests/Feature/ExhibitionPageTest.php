<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExhibitionPageTest extends TestCase
{
    public function test_exhibition_page_renders_with_plan_and_request_form()
    {
        $response = $this->get('/exhibit');

        $response->assertOk();
        $response->assertSee('Explore the exhibition');
        $response->assertSee('data-floor-plan', false);
        $response->assertSee('id="stand-request"', false);
        $response->assertSee('exhibition-floor-plan.js', false);
        // All 44 stands can be picked as the preferred stand.
        $response->assertSee('<option value="A04">Stand A04</option>', false);
        $response->assertSee('<option value="B40">Stand B40</option>', false);
        // The shared header marks Exhibition as the current page.
        $this->assertMatchesRegularExpression(
            '#<a href="'.preg_quote(route('exhibition'), '#').'"\s+aria-current="page"\s*>Exhibition</a>#',
            $response->getContent()
        );
    }

    public function test_exhibition_page_links_to_sign_in_and_claim()
    {
        $response = $this->get('/exhibit');

        $response->assertSee('href="'.route('exhibitor.portal').'"', false);
        $response->assertSee('href="'.e(route('exhibitor.portal', ['tab' => 'claim'])).'"', false);
    }

    public function test_landing_page_invites_visitors_to_explore_the_exhibition()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Explore the exhibition')
            ->assertSee('href="'.route('exhibition').'"', false);
    }

    public function test_exhibitor_portal_opens_on_sign_in_by_default()
    {
        $content = $this->get('/exhibitor-portal')->assertOk()->assertSee('Exhibitor portal')->getContent();

        $this->assertMatchesRegularExpression('#id="tab-signin"[^>]*aria-selected="true"#', $content);
        $this->assertMatchesRegularExpression('#id="panel-claim"[^>]*\shidden#', $content);
    }

    public function test_exhibitor_portal_can_open_on_the_claim_tab()
    {
        $content = $this->get('/exhibitor-portal?tab=claim')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#id="tab-claim"[^>]*aria-selected="true"#', $content);
        $this->assertMatchesRegularExpression('#id="panel-signin"[^>]*\shidden#', $content);
        $this->assertStringContainsString('id="claim-code"', $content);
    }
}
