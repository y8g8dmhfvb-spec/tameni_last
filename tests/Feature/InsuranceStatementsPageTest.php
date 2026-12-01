<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsuranceStatementsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_statements_page_renders_shared_shell_and_preserves_form_fields(): void
    {
        $response = $this->withSession([
            'insuranceRequest' => [
                'id' => 1,
                'identity_number' => '1234567890',
            ],
        ])
            ->get(route('insuranceStatements'));

        $response->assertOk()
            ->assertSee('id="burgerMenuBtn"', false)
            ->assertSee('name="insurance_type"', false)
            ->assertSee('id="policy_start_date"', false)
            ->assertDontSee('document_start_date', false)
            ->assertDontSee('name="identity_number"', false)
            ->assertDontSee('name="birth_date"', false)
            ->assertDontSee('name="city"', false)
            ->assertDontSee('name="driving_years"', false)
            ->assertDontSee('name="usage_category"', false)
            ->assertDontSee('name="maintenance_type"', false)
            ->assertDontSee('name="car_plate_number_ar"', false)
            ->assertDontSee('name="car_plate_text_ar"', false)
            ->assertDontSee('name="has_additional_driver"', false)
            ->assertSee('bcare-progress-container .progress-step', false)
            ->assertSee("next('.progress-line')", false)
            ->assertSee("$('.progress-step.completed')", false)
            ->assertDontSee("$('.step')", false)
            ->assertDontSee('packagesPage', false)
            ->assertDontSee('id="priceSummaryPage"', false)
            ->assertDontSee('id="paymentPage"', false)
            ->assertDontSee('id="paymentForm"', false)
            ->assertSee('class="bcare-ref-footer"', false);

        preg_match_all(
            '/<img\b[^>]*\bloading\s*=\s*(["\'])lazy\1[^>]*>/i',
            $response->getContent(),
            $lazyImages
        );

        $this->assertNotEmpty($lazyImages[0], 'The page should render its lazy-loaded footer images.');
        foreach ($lazyImages[0] as $image) {
            $this->assertMatchesRegularExpression('/\bwidth\s*=\s*(["\'])\d+\1/i', $image);
            $this->assertMatchesRegularExpression('/\bheight\s*=\s*(["\'])\d+\1/i', $image);
        }
    }
}
