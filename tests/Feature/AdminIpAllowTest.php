<?php

namespace Tests\Feature;

use Tests\TestCase;

/** ADMIN_ALLOW_IPS guards the Filament panel as well as the legacy admin routes. */
class AdminIpAllowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // CI runs PHPUnit before `npm run build`; the panel's Vite theme has no manifest there.
        $this->withoutVite();
    }

    public function test_panel_open_when_allowlist_empty(): void
    {
        config(['admin.allow_ips' => []]);

        $this->get('/admin/login')->assertOk();
    }

    public function test_panel_blocked_for_ip_outside_allowlist(): void
    {
        config(['admin.allow_ips' => ['10.9.9.9']]);

        $this->get('/admin/login')->assertForbidden();
    }

    public function test_panel_open_for_allowlisted_ip(): void
    {
        config(['admin.allow_ips' => ['127.0.0.1']]);

        $this->get('/admin/login')->assertOk();
    }
}
