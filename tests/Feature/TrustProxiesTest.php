<?php

namespace Tests\Feature;

use App\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Tests\TestCase;

class TrustProxiesTest extends TestCase
{
    public function test_forwarded_client_ip_is_used_only_when_the_proxy_is_trusted(): void
    {
        config(['trustedproxy.proxies' => '192.0.2.10']);

        $trustedProxyRequest = Request::create('/', 'GET', [], [], [], [
            'REMOTE_ADDR' => '192.0.2.10',
            'HTTP_X_FORWARDED_FOR' => '198.51.100.25',
        ]);
        $trustedResponse = app(TrustProxies::class)->handle(
            $trustedProxyRequest,
            fn (Request $request) => response($request->ip())
        );

        $this->assertSame('198.51.100.25', $trustedResponse->getContent());

        $untrustedProxyRequest = Request::create('/', 'GET', [], [], [], [
            'REMOTE_ADDR' => '203.0.113.10',
            'HTTP_X_FORWARDED_FOR' => '198.51.100.25',
        ]);
        $untrustedResponse = app(TrustProxies::class)->handle(
            $untrustedProxyRequest,
            fn (Request $request) => response($request->ip())
        );

        $this->assertSame('203.0.113.10', $untrustedResponse->getContent());
    }
}
