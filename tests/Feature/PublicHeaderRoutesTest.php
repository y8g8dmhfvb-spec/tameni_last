<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHeaderRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession($this->customerAvailabilitySession());
    }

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

    public function test_mobile_header_component_places_arabic_actions_and_logo_from_locale(): void
    {
        app()->setLocale('ar');

        $this->view('components.mobile-header')
            ->assertSee('data-mobile-header', false)
            ->assertSee('aria-label="Switch language to English"', false)
            ->assertSee('<span>EN</span>', false)
            ->assertSee('aria-label="القائمة"', false)
            ->assertSee('width="140"', false)
            ->assertSee('height="44"', false);
    }

    public function test_mobile_header_component_places_english_actions_and_logo_from_locale(): void
    {
        app()->setLocale('en');

        $this->view('components.mobile-header')
            ->assertSee('aria-label="تغيير اللغة إلى العربية"', false)
            ->assertSee('<span>AR</span>', false)
            ->assertSee('aria-label="Menu"', false);
    }

    public function test_shared_header_contains_locale_aware_mobile_grid_css(): void
    {
        $this->view('layouts.header')
            ->assertSee('grid-template-columns: 44px minmax(0, 1fr) 44px;', false)
            ->assertSee('left: 50%;', false)
            ->assertSee('transform: translate(-50%, -50%);', false)
            ->assertSee('html[lang="ar"] .header-actions', false)
            ->assertSee('html[lang="ar"] .menu-section', false)
            ->assertSee('html[lang="en"] .header-actions', false)
            ->assertSee('html[lang="en"] .menu-section', false);
    }

    public function test_homepage_mobile_form_type_tabs_use_equal_full_width_buttons(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('grid-template-columns: repeat(2, minmax(0, 1fr));', false)
            ->assertSee('width: 100% !important;', false)
            ->assertSee('height: 48px;', false)
            ->assertSee('@media (max-width: 320px)', false);
    }

    public function test_mobile_layout_uses_safe_edges_and_stacking_zones(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('overflow-x: hidden;', false)
            ->assertSee('env(safe-area-inset-bottom, 0px)', false)
            ->assertSee('env(safe-area-inset-right, 0px)', false)
            ->assertSee('z-index: 998;', false)
            ->assertSee('z-index: 1999;', false);
    }

    public function test_shared_footer_matches_mobile_payment_and_accordion_contract(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('footer-ref-mobile-payment', false)
            ->assertSee('footer-ref-payment-icons', false)
            ->assertSee('tabby.svg', false)
            ->assertSee('amex.svg', false)
            ->assertSee('mada.svg', false)
            ->assertSee('sadad.svg', false)
            ->assertSee('visa.svg', false)
            ->assertSee('mastercard.svg', false)
            ->assertDontSee('applepay.png', false)
            ->assertSee('طرق الدفع', false)
            ->assertSee('footer-ref-mobile-accordion', false)
            ->assertSee('منتجات الأفراد', false)
            ->assertSee('مصادر', false)
            ->assertSee('الشركة', false)
            ->assertSee('سياسة الخصوصية', false)
            ->assertSee('الشروط والأحكام', false)
            ->assertSee('20152/80', false);
    }

    public function test_homepage_does_not_render_success_partners_section(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertDontSee('partners partners-section', false)
            ->assertDontSee('شركاؤنا في النجاح', false)
            ->assertDontSee('partners-grid-9', false);
    }

    public function test_homepage_mobile_registration_states_match_the_reference_layout(): void
    {
        $response = $this->get(route('welcome'));

        $response->assertOk()
            ->assertSee('id="identityFieldsCol"', false)
            ->assertSee('class="identity-fields-row"', false)
            ->assertSee('id="buyer_identity_group"', false)
            ->assertSee('.bcare-form .ownership-transfer .identity-fields-row', false)
            ->assertSee('grid-template-columns: minmax(0, 1fr);', false)
            ->assertSee('class="form-group d-none" id="seller_identity_group"', false)
            ->assertSee('name="seller_identity_number"', false)
            ->assertSee('disabled', false)
            ->assertSee('class="form-group " id="serial_number_group"', false)
            ->assertSee('class="form-group customs-fields-row d-none" id="customs_fields_group"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('aria-pressed="false"', false)
            ->assertSee('id="captcha_input"', false)
            ->assertSee('aria-label="رمز التحقق"', false)
            ->assertSee('aria-label="رقم هوية البائع"', false)
            ->assertSee('aria-label="رقم الهوية / الإقامة"', false)
            ->assertSee('aria-label="الرقم التسلسلي"', false)
            ->assertSee('aria-label="الرقم الجمركي"', false)
            ->assertSee('aria-label="سنة صنع المركبة"', false)
            ->assertSee('aria-label="نموذج الاستعلام الأولي لتأمين المركبات"', false)
            ->assertSee('role="radiogroup" aria-labelledby="purpose_type_label"', false)
            ->assertSee('role="radiogroup" aria-labelledby="vehicle_registration_label"', false)
            ->assertSee('id="agreement"', false)
            ->assertSee('id="submit-btn"', false)
            ->assertSee('$(CONFIG.selectors.customsFieldsGroup).addClass(CONFIG.classes.dNone);', false);
    }

    public function test_homepage_and_insurance_statements_render_the_same_header(): void
    {
        $this->withSession(array_merge($this->customerAvailabilitySession(), [
            'insuranceRequest' => ['id' => 1],
        ]));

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
        $this->withSession($this->customerAvailabilitySession());
        $csrfToken = csrf_token();

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('customer.policies.lookup'), [
                '_token' => $csrfToken,
                'identity_number' => '123',
                'vehicle_identifier' => 'invalid',
            ])->assertUnprocessable();
        }

        $this->post(route('customer.policies.lookup'), [
            '_token' => $csrfToken,
            'identity_number' => '123',
            'vehicle_identifier' => 'invalid',
        ])->assertTooManyRequests();
    }

    private function customerAvailabilitySession(): array
    {
        return [
            'customer_availability' => [
                'status' => 'available',
                'country_code' => 'SA',
                'checked_at' => now()->timestamp,
            ],
        ];
    }
}
