<?php

namespace Tests\Feature;

use App\Http\Middleware\IssueVisitorIdentity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Str;
use Tests\TestCase;

class InvoiceRouteAndVisitorChannelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'broadcasting.default' => 'pusher',
            'broadcasting.connections.pusher.key' => 'test-key',
            'broadcasting.connections.pusher.secret' => 'test-secret',
            'broadcasting.connections.pusher.app_id' => 'test-app-id',
            'broadcasting.connections.pusher.options' => [
                'cluster' => 'mt1',
                'host' => '127.0.0.1',
                'port' => 6001,
                'scheme' => 'http',
                'useTLS' => false,
            ],
        ]);
        Broadcast::forgetDrivers();
        require base_path('routes/channels.php');
    }

    /**
     * 1. Test /invoice route renders with default plan and base amounts.
     */
    public function test_invoice_route_renders_successfully_with_default_data(): void
    {
        $response = $this->get('/invoice');

        $response->assertStatus(200);
        $response->assertViewIs('invoice');
        $response->assertViewHas('planName', 'تأمين ضد الغير الأساسي');
        $response->assertViewHas('baseAmount', 750);
        $response->assertViewHas('totalAmount', 862.50);
        $response->assertViewHas('uuid');
    }

    /**
     * 2. Test /invoice route correctly parses query parameters and calculates VAT breakdown.
     */
    public function test_invoice_route_calculates_amounts_and_passes_custom_plan(): void
    {
        $response = $this->get('/invoice?plan=تأمين شامل مميز&amount=1150');

        $response->assertStatus(200);
        $response->assertViewIs('invoice');
        $response->assertViewHas('planName', 'تأمين شامل مميز');
        $response->assertViewHas('totalAmount', 1150.0);
        // 1150 / 1.15 = 1000.00
        $response->assertViewHas('baseAmount', 1000.0);
    }

    /**
     * 3. Test /invoice route receives and passes visitor UUID.
     */
    public function test_invoice_route_passes_visitor_uuid_from_cookie(): void
    {
        $visitorSid = (string) Str::uuid();

        $response = $this->withCookies([
            IssueVisitorIdentity::AUTH_COOKIE => $visitorSid,
        ])->get('/invoice');

        $response->assertStatus(200);
        $response->assertViewHas('uuid', $visitorSid);
    }

    /**
     * 4. Test visitor broadcast authorization succeeds for matching channel and cookie.
     */
    public function test_visitor_broadcast_auth_succeeds_with_matching_cookie_and_channel(): void
    {
        $visitorSid = (string) Str::uuid();

        $response = $this->withCredentials()->withCookies([
            IssueVisitorIdentity::AUTH_COOKIE => $visitorSid,
        ])->postJson('/broadcasting/visitor-auth', [
            'channel_name' => 'private-client.' . $visitorSid,
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['auth']);
    }

    /**
     * 5. Test visitor broadcast authorization is forbidden when channel SID does not match cookie.
     */
    public function test_visitor_broadcast_auth_fails_for_mismatched_channel_or_invalid_uuid(): void
    {
        $visitorSid = (string) Str::uuid();
        $otherSid = (string) Str::uuid();

        // Mismatched channel
        $response = $this->withCredentials()->withCookies([
            IssueVisitorIdentity::AUTH_COOKIE => $visitorSid,
        ])->postJson('/broadcasting/visitor-auth', [
            'channel_name' => 'private-client.' . $otherSid,
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(403);
    }

    /**
     * 6. Test visitor broadcast authorization is forbidden when no visitor cookie is provided.
     */
    public function test_visitor_broadcast_auth_fails_without_cookie(): void
    {
        $visitorSid = (string) Str::uuid();

        $response = $this->postJson('/broadcasting/visitor-auth', [
            'channel_name' => 'private-client.' . $visitorSid,
            'socket_id' => '1234.5678',
        ]);

        $response->assertStatus(403);
    }
}
