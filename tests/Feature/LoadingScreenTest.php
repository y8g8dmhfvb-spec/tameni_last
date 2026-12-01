<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoadingScreenTest extends TestCase
{
    public function test_loading_screen_route_renders_successfully(): void
    {
        $this->withoutMiddleware()
            ->get(route('loading.screen'))
            ->assertOk()
            ->assertSee('تأمين سيارات')
            ->assertSee('role="status"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('aria-busy="true"', false)
            ->assertSee('__recaptcha_feature_shim', false)
            ->assertSee('private-state-token-redemption', false)
            ->assertSee('width=device-width, initial-scale=1', false)
            ->assertDontSee('maximum-scale=1', false)
            ->assertDontSee('user-scalable=0', false);
    }

    public function test_loading_screen_does_not_redirect_to_external_urls(): void
    {
        $this->withoutMiddleware();

        foreach ([
            'https://evil.example',
            '//evil.example',
            '/%2f%2fevil.example',
            '/%5c%5cevil.example',
        ] as $target) {
            $this->get('/loading?to=' . rawurlencode($target))
                ->assertOk()
                ->assertDontSee('evil.example');
        }
    }

    public function test_loading_screen_allows_internal_redirects(): void
    {
        $this->withoutMiddleware()
            ->get('/loading?to=%2Fpending-approval')
            ->assertOk()
            ->assertSee('window.location.assign(', false)
            ->assertSee('pending-approval', false);
    }
}
