<?php

namespace Tests\Feature;

use App\Domains\Customer\Models\ClientDecision;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Redirecting customers and sending OTP / Nafath codes from the reference
 * dashboard: who may do it, which customer it reaches, and what the page shows.
 */
class ClientRedirectAndCodePermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['access-dashboard', 'dashboard-send-prompts', 'dashboard-manage-cards', 'dashboard-manage-clients'] as $name) {
            Permission::findOrCreate($name, 'web');
        }
    }

    private function operator(array $permissions): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo($permissions);

        return $user;
    }

    /**
     * A client with a real-format Saudi ID (starts with 1). insurance_requests.identity_number
     * is a bigint, so a random factory ID with a leading zero would never match the client.
     */
    private function client(array $attributes = []): Client
    {
        static $next = 0;

        return Client::factory()->create(array_merge([
            'national_number' => (string) (1100000000 + (++$next)),
        ], $attributes));
    }

    private function insuranceRequest(array $overrides = []): InsuranceRequest
    {
        return InsuranceRequest::create(array_merge([
            'insurance_category' => 1,
            'identity_number' => '1098765432',
            'applicant_name' => 'Test Visitor',
            'full_name' => 'Test Visitor',
            'phone' => '0551112233',
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ], $overrides));
    }

    public static function promptRoutes(): array
    {
        return [
            'redirect' => ['/dashboard/redirect-user', ['end_point' => 7]],
            'otp' => ['/dashboard/send-otp', ['otp_code' => '123456']],
            'nafath' => ['/dashboard/send-nafath', ['nafath_code' => '45']],
        ];
    }

    /** @dataProvider promptRoutes */
    public function test_view_only_operator_cannot_redirect_or_send_codes(string $url, array $payload): void
    {
        $client = $this->client(['end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number, 'phone' => $client->phone]);

        $this->actingAs($this->operator(['access-dashboard']))
            ->postJson($url, $payload + ['visitor_id' => $req->id, 'client_id' => $client->id])
            ->assertForbidden();

        $this->assertSame(0, (int) $client->fresh()->end_point);
        $this->assertSame(0, ClientDecision::count());
    }

    /** @dataProvider promptRoutes */
    public function test_operator_with_send_prompts_reaches_the_customer(string $url, array $payload): void
    {
        $client = $this->client(['end_point' => 0, 'can_proceed' => false]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number, 'phone' => $client->phone]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson($url, $payload + ['visitor_id' => $req->id, 'client_id' => $client->id])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTrue((bool) $client->fresh()->can_proceed);
        $this->assertSame(1, ClientDecision::where('client_id', $client->id)->count());
    }

    public function test_send_prompts_does_not_grant_card_decisions(): void
    {
        $client = $this->client(['verified_visa' => 0]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/approve-card', ['visitor_id' => $req->id, 'client_id' => $client->id])
            ->assertForbidden();

        $this->assertSame(0, (int) $client->fresh()->verified_visa);
    }

    public function test_redirect_never_reaches_an_unrelated_client_through_an_empty_phone(): void
    {
        // A different customer who also has no phone on file.
        $other = $this->client(['phone' => null, 'end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => '2000000001', 'phone' => null]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/redirect-user', ['visitor_id' => $req->id, 'end_point' => 9])
            ->assertOk();

        $this->assertSame(0, (int) $other->fresh()->end_point);
        $this->assertSame(0, ClientDecision::count());
        $this->assertSame('step_9', $req->fresh()->next_page);
    }

    public function test_redirect_matches_the_client_by_national_number_when_no_client_id_is_sent(): void
    {
        $client = $this->client(['end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number, 'phone' => null]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/redirect-user', ['visitor_id' => $req->id, 'end_point' => 7])
            ->assertOk();

        $this->assertSame(7, (int) $client->fresh()->end_point);
    }

    public function test_send_otp_without_a_linked_client_reports_not_found(): void
    {
        $other = $this->client(['phone' => null, 'end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => '2000000002', 'phone' => null]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/send-otp', ['visitor_id' => $req->id])
            ->assertNotFound()
            ->assertJson(['success' => false]);

        $this->assertSame(0, (int) $other->fresh()->end_point);
        $this->assertSame(0, ClientDecision::count());
    }

    public function test_send_otp_rejects_codes_that_are_not_4_to_8_digits(): void
    {
        $client = $this->client(['end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number]);
        $operator = $this->operator(['access-dashboard', 'dashboard-send-prompts']);

        foreach (['12', 'abcd', '123456789'] as $bad) {
            $this->actingAs($operator)
                ->postJson('/dashboard/send-otp', ['visitor_id' => $req->id, 'client_id' => $client->id, 'otp_code' => $bad])
                ->assertStatus(422)
                ->assertJsonValidationErrors('otp_code');
        }

        $this->assertSame(0, ClientDecision::count());
    }

    public function test_send_otp_stores_the_code_and_moves_the_client_to_the_otp_screen(): void
    {
        $client = $this->client(['end_point' => 0]);
        $req = $this->insuranceRequest(['identity_number' => $client->national_number]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/send-otp', ['visitor_id' => $req->id, 'otp_code' => '4321'])
            ->assertOk();

        $client->refresh();
        $this->assertSame(5, (int) $client->end_point);
        $this->assertSame('4321', (string) $client->otp_number);
        $this->assertSame(ClientDecision::TYPE_SEND_OTP, ClientDecision::where('client_id', $client->id)->value('type'));
    }

    public function test_send_nafath_for_an_unknown_visitor_reports_not_found(): void
    {
        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/send-nafath', ['visitor_id' => 999999, 'nafath_code' => '45'])
            ->assertNotFound()
            ->assertJson(['success' => false]);
    }

    public function test_send_nafath_without_a_client_still_updates_the_request(): void
    {
        $req = $this->insuranceRequest(['identity_number' => '2000000003', 'phone' => null]);

        $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->postJson('/dashboard/send-nafath', ['visitor_id' => $req->id, 'nafath_code' => '45'])
            ->assertOk();

        $req->refresh();
        $this->assertSame('45', (string) $req->nafath_code);
        $this->assertSame('nafath', $req->next_page);
    }

    public function test_page_hides_redirect_and_code_controls_from_view_only_operators(): void
    {
        $html = $this->actingAs($this->operator(['access-dashboard']))
            ->get('/dashboard')
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString('@click="redirectUser()"', $html);
        $this->assertStringNotContainsString('@click="sendOtpCode()"', $html);
        $this->assertStringNotContainsString('@click="sendNafathCode()"', $html);
        $this->assertStringNotContainsString('@click="approveCard()"', $html);
        $this->assertStringNotContainsString('@click="toggleBlock()"', $html);
        $this->assertStringContainsString('ليست لديك صلاحية توجيه العملاء', $html);
        $this->assertStringContainsString(e(json_encode(['sendPrompts' => false, 'manageCards' => false, 'manageClients' => false])), $html);
    }

    public function test_page_shows_only_the_controls_the_operator_may_use(): void
    {
        $html = $this->actingAs($this->operator(['access-dashboard', 'dashboard-send-prompts']))
            ->get('/dashboard')
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('@click="redirectUser()"', $html);
        $this->assertStringContainsString('@click="sendOtpCode()"', $html);
        $this->assertStringContainsString('@click="sendNafathCode()"', $html);
        $this->assertStringNotContainsString('@click="approveCard()"', $html);
        $this->assertStringNotContainsString('@click="toggleBlock()"', $html);
        $this->assertStringContainsString(e(json_encode(['sendPrompts' => true, 'manageCards' => false, 'manageClients' => false])), $html);
    }
}
