<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LiveDashboardDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_live_dashboard_returns_paginated_session_activity_from_the_schema(): void
    {
        $this->withoutMiddleware();

        $sessionId = DB::table('visitor_sessions')->insertGetId([
            'session_id' => 'visitor-session-001',
            'ip' => '192.0.2.10',
            'user_agent' => 'Example Browser',
            'current_route' => '/insurance/quote?tracking=sample',
            'current_url' => 'https://example.test/insurance/quote?tracking=sample',
            'last_seen_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('visitor_events')->insert([
            'visitor_session_id' => $sessionId,
            'kind' => 'PAGE_VIEW',
            'event_name' => 'page_view',
            'page_url' => '/insurance/quote',
            'metadata' => json_encode(['form_step' => 2]),
            'is_sensitive' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson(route('super_admin.live-dashboard.live-data', [
            'draw' => 3,
            'start' => 0,
            'length' => 10,
        ]))
            ->assertOk()
            ->assertJsonPath('draw', 3)
            ->assertJsonPath('recordsTotal', 1)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.session_id', 'visitor-session-001')
            ->assertJsonPath('data.0.ip_address', '192.0.2.10')
            ->assertJsonPath('data.0.current_route', '/insurance/quote')
            ->assertJsonPath('data.0.event_count', 1)
            ->assertJsonPath('data.0.is_active', true)
            ->assertJsonPath('statistics.online', 1)
            ->assertJsonPath('statistics.total', 1)
            ->assertJsonMissingPath('data.0.metadata')
            ->assertJsonMissingPath('data.0.otp_code');
    }

    public function test_live_dashboard_search_filters_sessions_without_breaking_counts(): void
    {
        $this->withoutMiddleware();

        foreach ([
            ['visitor-session-001', '192.0.2.10', '/insurance/quote'],
            ['visitor-session-002', '192.0.2.11', '/home'],
        ] as [$sessionId, $ip, $route]) {
            DB::table('visitor_sessions')->insert([
                'session_id' => $sessionId,
                'ip' => $ip,
                'current_route' => $route,
                'last_seen_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->getJson(route('super_admin.live-dashboard.live-data', [
            'draw' => 1,
            'start' => 0,
            'length' => 25,
            'search' => ['value' => 'quote'],
        ]))
            ->assertOk()
            ->assertJsonPath('recordsTotal', 2)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonPath('data.0.current_route', '/insurance/quote');
    }
}
