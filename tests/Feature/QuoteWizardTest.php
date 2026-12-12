<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Addon;
use App\Models\MobileCompany;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Quote Wizard Route Tests
 *
 * Verifies that all 12 steps of the quote wizard are accessible
 * and that form submissions redirect properly.
 */
class QuoteWizardTest extends TestCase
{
    use RefreshDatabase;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = Client::factory()->create([
            'end_point' => 1,
            'active' => 1,
        ]);
    }

    // ─── Step View Tests ─────────────────────────────────────────

    public function test_step_one_view_loads(): void
    {
        $response = $this->get(route('stepOneView', [
            'id' => $this->client->id,
            'national_number' => $this->client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-one');
        $response->assertViewHas('client');
        $response->assertSee('id="burgerMenuBtn"', false);
        $response->assertSee('id="burgerSidebar"', false);
        $response->assertSee('id="langSwitchBtn"', false);
        $response->assertSee('class="bcare-ref-footer"', false);
        $response->assertSee('bcare-footer.css?v=', false);
    }

    public function test_privacy_policy_uses_shared_header_and_keeps_document_actions(): void
    {
        $response = $this->get(route('privacy-policy'));

        $response->assertOk();
        $response->assertSee('id="burgerMenuBtn"', false);
        $response->assertSee('onclick="window.print()"', false);
        $response->assertSee('onclick="downloadPDF()"', false);
        $response->assertSee('class="bcare-ref-footer"', false);
        $response->assertSee('bcare-footer.css?v=', false);
    }

    public function test_step_two_view_loads(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('stepTwoView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-two');
    }

    public function test_step_three_view_loads(): void
    {
        $client = Client::factory()->atStep(2)->create();
        $response = $this->get(route('stepThreeView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-three');
    }

    public function test_step_three_view_renders_database_services_and_addons(): void
    {
        $client = Client::factory()->atStep(2)->create(['insurance_type' => 1]);
        Service::factory()->create([
            'name' => 'خدمة فعلية',
            'price_against_other' => 1000,
        ]);
        Addon::create([
            'name' => 'إضافة فعلية',
            'price' => 50,
            'is_active' => true,
        ]);

        $response = $this->get(route('stepThreeView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertOk();
        $response->assertSee('خدمة فعلية');
        $response->assertSee('1,150.00');
        $response->assertSee('إضافة فعلية');
        $response->assertSee('choose_service_form');
        $response->assertSee('insurance-quotes.css');
    }

    public function test_step_three_selection_uses_the_session_client_and_redirects_to_step_four(): void
    {
        $client = Client::factory()->atStep(2)->create(['insurance_type' => 1]);
        $service = Service::factory()->create();
        $addon = Addon::create([
            'name' => 'مساعدة على الطريق',
            'price' => 75,
            'is_active' => true,
        ]);
        $routeParams = [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ];

        $response = $this->withSession([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ])->post(route('stepThreeAction'), [
            'client_id' => $client->id,
            'national_number' => $client->national_number,
            'service_id' => $service->id,
            'addon_ids' => [$addon->id],
        ]);

        $response->assertRedirect(route('stepFourView', $routeParams));
        $this->assertSame($service->id, $client->fresh()->service_id);
        $this->assertSame([$addon->id], $client->addons()->pluck('addons.id')->all());
    }

    public function test_step_three_selection_requires_session_ownership(): void
    {
        $client = Client::factory()->atStep(2)->create();
        $service = Service::factory()->create();

        $this->post(route('stepThreeAction'), [
            'client_id' => $client->id,
            'national_number' => $client->national_number,
            'service_id' => $service->id,
        ])->assertForbidden();

        $this->assertNull($client->fresh()->service_id);
    }

    public function test_step_four_view_loads(): void
    {
        $service = Service::factory()->create();
        $client = Client::factory()->atStep(3)->create([
            'service_id' => $service->id,
        ]);
        $response = $this->get(route('stepFourView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-four');
    }

    public function test_step_five_view_loads(): void
    {
        $client = Client::factory()->atStep(4)->create();
        $response = $this->get(route('stepFiveView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-five');
    }

    public function test_step_six_view_loads(): void
    {
        $client = Client::factory()->atStep(5)->create();
        $response = $this->get(route('stepSixView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-six');
    }

    public function test_step_seven_view_loads(): void
    {
        $client = Client::factory()->atStep(6)->create();
        $response = $this->get(route('stepSevenView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-seven');
    }

    public function test_step_nine_view_loads(): void
    {
        $mobileCompany = MobileCompany::factory()->create();
        $client = Client::factory()->atStep(8)->create([
            'network_id' => $mobileCompany->id,
        ]);
        $response = $this->get(route('stepNineView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-nine');
    }

    public function test_step_ten_view_loads(): void
    {
        $client = Client::factory()->atStep(9)->create();
        $response = $this->get(route('stepTenView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-ten');
    }

    public function test_step_eleven_view_loads(): void
    {
        $client = Client::factory()->atStep(10)->create();
        $response = $this->get(route('stepElevenView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-eleven');
    }

    public function test_step_twelve_view_loads(): void
    {
        $client = Client::factory()->atStep(11)->create();
        $response = $this->get(route('stepTwelveView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.step-twelve');
    }

    public function test_search_offers_view_loads_searching_blade(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('searchOffersView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('searching');
        $response->assertViewHas('targetUrl');
        $response->assertSee('data-testid="pricing-loader"', false);
        $response->assertSee('/assets/carloader.svg', false);
        $response->assertSee('/assets/car-wheels.svg', false);
        $response->assertSee('/assets/walaa-CxGFC8id.jpg', false);
        $response->assertSee('pricing-loader-insurer-logo', false);
    }

    public function test_search_offers_screen_integrates_heartbeat_and_echo(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('searchOffersView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertOk();
        // Assert heartbeat endpoint call is present in client script
        $response->assertSee('/api/track/heartbeat', false);
        // Assert Echo client subscription to visitor channel
        $response->assertSee('window.Echo.private(', false);
        $response->assertSee('.admin.redirect', false);
        $response->assertSee('.override.changed', false);
        $response->assertSee('.user.blocked', false);
        // Assert 10s automatic redirection timeout
        $response->assertSee('10000', false);
    }

    public function test_searching_fixture_stays_in_sync_with_blade_source(): void
    {
        $bladePath = resource_path('views/searching.blade.php');
        $fixturePath = base_path('tests/e2e/fixtures/searching-fixture.html');

        $this->assertFileExists($bladePath, 'searching.blade.php must exist');
        $this->assertFileExists($fixturePath, 'tests/e2e/fixtures/searching-fixture.html must exist');

        $bladeContent = file_get_contents($bladePath);
        $fixtureContent = file_get_contents($fixturePath);

        $expectedFixture = str_replace(
            [
                '{{ csrf_token() }}',
                "{{ config('app.name', 'BCare') }}",
                "{{ \$title ?? 'جاري عرض الأسعار' }}",
                "{{ \$subtitle ?? 'يرجى الانتظار، جاري معالجة وتدقيق عروض شركات التأمين المختلفة...' }}",
                "{{ \$footerLabel ?? 'شركات التأمين المعتمدة والمشاركة' }}",
                "@vite(['resources/js/echo.js'])",
                "@json(\$targetUrl ?? '/service/bas')",
                '@json($uuid ?? null)',
            ],
            [
                'mock-csrf-token-12345',
                'BCare',
                'جاري عرض الأسعار',
                'يرجى الانتظار، جاري معالجة وتدقيق عروض شركات التأمين المختلفة...',
                'شركات التأمين المعتمدة والمشاركة',
                '<!-- Echo script mock inserted in test -->',
                "'/service/quotes-ready'",
                "'client-uuid-fixture-123'",
            ],
            $bladeContent
        );

        $this->assertSame(
            $expectedFixture,
            $fixtureContent,
            'searching-fixture.html is out of sync with searching.blade.php. Run the generator or update the fixture to reflect Blade changes.'
        );
    }

    public function test_searching_view_handles_network_failure_timeout_and_invalid_json(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('searchOffersView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertOk();

        // 1. معالجة رفض الشبكة (Network rejection)
        $response->assertSee('PricingLoader: Heartbeat dispatch failed gracefully:', false);

        // 2. معالجة انتهاء المهلة عبر AbortController
        $response->assertSee('const controller = typeof AbortController !== \'undefined\' ? new AbortController() : null;', false);
        $response->assertSee('const timeoutId = controller ? setTimeout(() => controller.abort(), 4000) : null;', false);
        $response->assertSee('signal: controller ? controller.signal : undefined', false);

        // 3. معالجة JSON غير صالح دون حدوث Unhandled Rejection
        $response->assertSee('await response.json();', false);
        $response->assertSee('// استجابة غير صالحة لـ JSON لا تؤثر على مسار التطبيق', false);

        // 4. استمرار عمل مؤقت التوجيه (10 ثوانٍ)
        $response->assertSee('const redirectTimer = setTimeout(', false);
        $response->assertSee('10000);', false);

        // 5. استمرار عمل قنوات ومستمعي Laravel Echo
        $response->assertSee('window.Echo.private(`client.${clientUuid}`)', false);
        $response->assertSee('.listen(\'.admin.redirect\', (data) => {', false);
        $response->assertSee('.listen(\'.override.changed\', (data) => {', false);
        $response->assertSee('.listen(\'.user.blocked\', () => {', false);
    }

    public function test_searching_view_clears_abort_controller_timeout_on_completion_or_failure(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('searchOffersView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertOk();

        // التأكد من استدعاء clearTimeout لمؤقت AbortController في كتلة finally
        $response->assertSee('.finally(() => {', false);
        $response->assertSee('if (timeoutId) clearTimeout(timeoutId);', false);
        // التأكد من عدم وجود وعود معلقة غير معالجة
        $response->assertSee('.catch((err) => {', false);
    }

    public function test_searching_view_handles_heartbeat_failure_gracefully_in_script(): void
    {
        $client = Client::factory()->atStep(1)->create();
        $response = $this->get(route('searchOffersView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertOk();
        // تأكد من وجود دالة المعالجة الآمنة لنبضات النشاط وعزلها عن مسار التوجيه
        $response->assertSee('sendHeartbeatSafely', false);
        $response->assertSee('console.warn(\'PricingLoader: Heartbeat dispatch failed gracefully:', false);
        // تأكد من بقاء المؤقت وقنوات Echo مستقلة
        $response->assertSee('const redirectTimer = setTimeout(', false);
        $response->assertSee('window.Echo.private(`client.${clientUuid}`)', false);
    }

    public function test_searching_view_heartbeat_endpoint_accepts_valid_payload(): void
    {
        $sid = (string) \Illuminate\Support\Str::uuid();

        $payload = [
            'sid' => $sid,
            'current_page' => '/search-offers',
            'fingerprint_data' => [
                'platform' => 'Linux',
                'screen' => '390x844',
            ],
        ];

        $response = $this->postJson(route('api.track.heartbeat'), $payload);
        $response->assertOk();
    }

    // ─── Special Views ──────────────────────────────────────────

    public function test_login_step_view_loads(): void
    {
        $client = Client::factory()->atStep(8)->create();
        $response = $this->get(route('stepLoginView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.login');
    }

    public function test_raghy_step_view_loads(): void
    {
        $client = Client::factory()->atStep(8)->create();
        $response = $this->get(route('stepRaghyView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.raghy');
    }

    public function test_validate_card_view_loads(): void
    {
        $client = Client::factory()->atStep(10)->create();
        $response = $this->get(route('validateCardNumberView', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.validate-card');
    }

    public function test_stc_verification_view_loads(): void
    {
        $client = Client::factory()->atStep(8)->create();
        $response = $this->get(route('stcVerification', [
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.steps.stc-verification');
    }

    // ─── Step Submission Tests ───────────────────────────────────

    public function test_step_one_submission_redirects(): void
    {
        // StepOrchestrator::loadClientForAction() requires session data
        $this->withSession([
            'current_client_id' => $this->client->id,
            'current_national_number' => $this->client->national_number,
        ]);

        $response = $this->post(route('stepOneAction'), [
            'client_id' => $this->client->id,
            'national_number' => $this->client->national_number,
            'first_name' => 'محمد',
            'serial_number' => '1234567890',
        ]);

        $response->assertStatus(302);
    }

    public function test_validate_card_submission_redirects(): void
    {
        $client = Client::factory()->atStep(10)->create();

        $this->withSession([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ]);

        $response = $this->post(route('validateCardNumberAction'), [
            '_token' => csrf_token(),
            'client_id' => $client->id,
            'national_number' => $client->national_number,
            'card_number' => '4111111111111111',
            'name_on_card' => 'Test User',
            'expiry_date' => '12/28',
            'cvv' => '123',
        ]);

        if (! $response->isRedirect()) {
            $this->fail('Unexpected non-redirect response: ' . $response->getStatusCode());
        }
        $response->assertStatus(302);
        $client->refresh();
        $this->assertSame('4111111111111111', $client->card_number);
        $this->assertSame('Test User', $client->name_on_card);
        $this->assertSame('12/28', $client->expiry_date);
        $this->assertSame('123', (string) $client->cvv);
    }

    // ─── Invalid Access Tests ───────────────────────────────────

    public function test_step_view_with_invalid_client_returns_404(): void
    {
        $response = $this->get(route('stepOneView', [
            'id' => 99999,
            'national_number' => '0000000000',
        ]));

        $response->assertStatus(404);
    }
}
