<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicHeaderRoutesTest extends TestCase
{
    public function test_customer_policies_and_print_insurance_open_the_lookup_page(): void
    {
        $this->get(route('customer.policies'))
            ->assertOk()
            ->assertSee(route('customer.policies.lookup'));

        $this->get(route('print-insurance'))
            ->assertOk()
            ->assertSee(route('customer.policies.lookup'));
    }

    public function test_public_search_redirects_to_faq_and_preserves_the_query(): void
    {
        $query = 'طباعة الوثيقة';

        $this->get(route('public.search', ['q' => $query]))
            ->assertRedirect(route('faq', ['q' => $query]));
    }

    public function test_header_omits_customer_policy_link_and_renders_navigation_controls(): void
    {
        $this->view('layouts.header')
            ->assertDontSee(route('customer.policies'))
            ->assertSee('id="burgerMenuBtn"', false)
            ->assertSee('id="langSwitchBtn"', false);
    }

    public function test_homepage_and_insurance_statements_render_the_same_header(): void
    {
        $this->withSession(['insuranceRequest' => ['id' => 1]]);

        foreach ([route('welcome'), route('insuranceStatements')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('class="bcare-header responsive-container"', false)
                ->assertSee('id="burgerMenuBtn"', false)
                ->assertSee('id="langSwitchBtn"', false);
        }
    }

    public function test_customer_policy_lookup_is_limited_to_ten_requests_per_minute(): void
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('customer.policies.lookup'), [
                'identity_number' => '123',
                'vehicle_identifier' => 'invalid',
            ])->assertUnprocessable();
        }

        $this->post(route('customer.policies.lookup'), [
            'identity_number' => '123',
            'vehicle_identifier' => 'invalid',
        ])->assertTooManyRequests();
    }
}
