<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BcareMotorFormComponentTest extends TestCase
{
    public function test_component_renders_default_new_insurance_with_istimara(): void
    {
        $view = $this->blade('<x-bcare-motor-form />');

        $view->assertSee('name="form_type" value="new"', false);
        $view->assertSee('class="form-type-btn active" data-form-type="new"', false);
        $view->assertSee('id="identity_number"', false);
        $view->assertSee('رقم الهوية / الإقامة');
        $view->assertSee('value="serial" checked', false);
        $view->assertSee('id="serial_number_group"', false);
        $view->assertSee('name="serial_number"', false);
        $view->assertSee('name="captcha_verification"', false);
        $view->assertSee('id="agreement"', false);
        $view->assertSee('إظهار العروض');
    }

    public function test_component_renders_customs_card_fields_when_selected(): void
    {
        $view = $this->blade('<x-bcare-motor-form :vehicleRegistration="'customs'" />');

        $view->assertSee('value="customs" checked', false);
        $view->assertSee('id="customs_fields_group"', false);
        $view->assertSee('name="manufacturing_year"', false);
        $view->assertSee('name="customs_number"', false);
        $view->assertSee('سنة صنع المركبة');
        $view->assertSee('الرقم الجمركي');
    }

    public function test_component_renders_transfer_ownership_with_both_seller_and_buyer_ids(): void
    {
        $view = $this->blade('<x-bcare-motor-form :formType="'transfer'" />');

        $view->assertSee('name="form_type" value="transfer"', false);
        $view->assertSee('class="form-type-btn active" data-form-type="transfer"', false);
        $view->assertSee('id="seller_identity_number"', false);
        $view->assertSee('رقم هوية البائع');
        $view->assertSee('رقم هوية المشتري');
        // Customs is restricted in transfer mode
        $view->assertSee('customs_radio_label" class="radio-label  d-none"', false);
    }

    public function test_component_contains_luhn_algorithm_and_mobile_agreement_handling(): void
    {
        $view = $this->blade('<x-bcare-motor-form />');

        $view->assertSee('function isValidLuhnId', false);
        $view->assertSee('normalizeDigits', false);
        $view->assertSee('window.innerWidth <= 768', false);
        $view->assertSee('agreementCheckbox.checked = true', false);
        $view->assertSee('bcareShake', false);
    }

    public function test_component_includes_info_modals_for_istimara_and_customs(): void
    {
        $view = $this->blade('<x-bcare-motor-form />');

        $view->assertSee('serial_modal', false);
        $view->assertSee('customs_modal', false);
        $view->assertSee('أين أجد الرقم التسلسلي؟', false);
        $view->assertSee('أين أجد الرقم الجمركي؟', false);
    }
}
