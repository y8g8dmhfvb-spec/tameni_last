<?php

namespace Tests\Feature;

use Tests\TestCase;

class InsuranceStatementsPageTest extends TestCase
{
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
            ->assertSee('id="identity_number"', false)
            ->assertSee('value="1234567890"', false)
            ->assertSee('name="insurance_type"', false)
            ->assertSee('name="car_plate_number_ar"', false)
            ->assertSee('name="car_plate_text_ar"', false)
            ->assertSee('id="additionalDriverSection"', false)
            ->assertSee('id="policy_start_date"', false)
            ->assertSee("$('#has_additional_driver')", false)
            ->assertSee("$('#additionalDriverSection')", false)
            ->assertDontSee('additional_driver_yes', false)
            ->assertDontSee('additionalDriverDetails', false)
            ->assertDontSee('document_start_date', false)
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
