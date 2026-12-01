<?php

namespace Tests\Feature;

use Tests\TestCase;

class InsuranceStatementsPageTest extends TestCase
{
    public function test_statements_page_renders_shared_shell_and_preserves_form_fields(): void
    {
        $this->withSession([
            'insuranceRequest' => [
                'id' => 1,
                'identity_number' => '1234567890',
            ],
        ])
            ->get(route('insuranceStatements'))
            ->assertOk()
            ->assertSee('id="burgerMenuBtn"', false)
            ->assertSee('id="identity_number"', false)
            ->assertSee('value="1234567890"', false)
            ->assertSee('name="insurance_type"', false)
            ->assertSee('name="car_plate_number_ar"', false)
            ->assertSee('name="car_plate_text_ar"', false)
            ->assertSee('class="bcare-ref-footer"', false);
    }
}
