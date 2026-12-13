<?php

namespace Tests\Feature;

use App\Services\GeoIpService;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * Client IP and country must not be spoofable through request headers.
 * CF-* headers count only from Cloudflare edges; X-Forwarded-For only via TrustProxies.
 */
class GeoIpTrustTest extends TestCase
{
    private const CF_EDGE = '173.245.48.10';
    private const ATTACKER = '203.0.113.50';
    private const SPOOFED = '198.51.100.7';

    private function request(string $peer, array $headers = []): Request
    {
        $server = ['REMOTE_ADDR' => $peer];
        foreach ($headers as $name => $value) {
            $server['HTTP_' . strtoupper(str_replace('-', '_', $name))] = $value;
        }

        return Request::create('/', 'GET', [], [], [], $server);
    }

    private function service(): GeoIpService
    {
        return new GeoIpService();
    }

    public function test_direct_visitor_cannot_spoof_cf_connecting_ip(): void
    {
        $req = $this->request(self::ATTACKER, ['CF-Connecting-IP' => self::SPOOFED]);

        $this->assertSame(self::ATTACKER, $this->service()->resolveIp($req));
    }

    public function test_direct_visitor_cannot_spoof_x_forwarded_for_or_x_real_ip(): void
    {
        $req = $this->request(self::ATTACKER, [
            'X-Forwarded-For' => self::SPOOFED,
            'X-Real-IP' => self::SPOOFED,
        ]);

        $this->assertSame(self::ATTACKER, $this->service()->resolveIp($req));
    }

    public function test_cloudflare_edge_supplies_client_ip(): void
    {
        $req = $this->request(self::CF_EDGE, ['CF-Connecting-IP' => self::SPOOFED]);

        $this->assertTrue($this->service()->isFromCloudflare($req));
        $this->assertSame(self::SPOOFED, $this->service()->resolveIp($req));
    }

    public function test_direct_visitor_cannot_spoof_country(): void
    {
        config(['geoip.maxmind_db_path' => '/nonexistent.mmdb', 'geoip.remote_api_url' => 'http://127.0.0.1:9/{ip}']);
        $req = $this->request(self::ATTACKER, ['CF-IPCountry' => 'SA']);

        $geo = $this->service()->lookup(self::ATTACKER, $req);

        $this->assertNotSame('SA', $geo['country_code']);
    }

    public function test_cloudflare_edge_supplies_country(): void
    {
        $req = $this->request(self::CF_EDGE, ['CF-IPCountry' => 'SA']);

        $this->assertSame('SA', $this->service()->lookup(self::SPOOFED, $req)['country_code']);
    }

    public function test_cloudflare_trust_can_be_disabled(): void
    {
        config(['geoip.cloudflare_proxies' => []]);
        $req = $this->request(self::CF_EDGE, ['CF-Connecting-IP' => self::SPOOFED]);

        $this->assertSame(self::CF_EDGE, $this->service()->resolveIp($req));
    }

    public function test_trusted_proxy_x_forwarded_for_still_honoured(): void
    {
        Request::setTrustedProxies(['10.0.0.1'], Request::HEADER_X_FORWARDED_FOR);
        try {
            $req = $this->request('10.0.0.1', ['X-Forwarded-For' => self::SPOOFED]);
            $this->assertSame(self::SPOOFED, $this->service()->resolveIp($req));
        } finally {
            Request::setTrustedProxies([], Request::HEADER_X_FORWARDED_FOR);
        }
    }
}
