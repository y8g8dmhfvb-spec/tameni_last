<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GeoIP Resolution & Gatekeeping Service
 *
 * Handles IP extraction across reverse proxies, geolocation lookup,
 * country allowlist enforcement, and device gatekeeping.
 */
class GeoIpService
{
    /**
     * Resolve the client's real IP address handling proxies & Cloudflare
     *
     * Order of evaluation:
     * 1. CF-Connecting-IP (Cloudflare Edge)
     * 2. X-Forwarded-For (First non-trusted IP)
     * 3. X-Real-IP
     * 4. Direct socket/request IP
     */
    public function resolveIp(?Request $request = null): string
    {
        $req = $request ?: request();
        if (!$req) {
            return '127.0.0.1';
        }

        // 1. Cloudflare connecting IP
        $cfIp = $req->header('CF-Connecting-IP');
        if ($cfIp && filter_var(trim($cfIp), FILTER_VALIDATE_IP)) {
            return trim($cfIp);
        }

        // 2. X-Forwarded-For (first IP in comma-separated chain)
        $forwarded = $req->header('X-Forwarded-For');
        if ($forwarded) {
            $parts = explode(',', $forwarded);
            $firstIp = trim($parts[0] ?? '');
            if (filter_var($firstIp, FILTER_VALIDATE_IP)) {
                return $firstIp;
            }
        }

        // 3. X-Real-IP
        $realIp = $req->header('X-Real-IP');
        if ($realIp && filter_var(trim($realIp), FILTER_VALIDATE_IP)) {
            return trim($realIp);
        }

        // 4. Request IP fallback
        $ip = $req->ip();
        return ($ip && filter_var($ip, FILTER_VALIDATE_IP)) ? $ip : '127.0.0.1';
    }

    /**
     * Check if the IP is a local/private address
     */
    public function isLocalIp(string $ip): bool
    {
        return !filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );
    }

    /**
     * Perform GeoIP lookup with caching and multiple fallbacks
     *
     * @param string|null $ip
     * @param Request|null $request
     * @return array
     */
    public function lookup(?string $ip = null, ?Request $request = null): array
    {
        $req = $request ?: request();
        $targetIp = $ip ?: $this->resolveIp($req);
        $fallback = config('geoip.fallback', [
            'country_code' => 'SA',
            'country' => 'المملكة العربية السعودية',
            'city' => 'الرياض',
            'isp' => 'STC',
        ]);

        // Local development fallback
        if ($this->isLocalIp($targetIp)) {
            return array_merge([
                'ip' => $targetIp,
                'is_local' => true,
                'is_vpn' => false,
            ], $fallback);
        }

        // Check Cloudflare CF-IPCountry header for instant 0ms country code
        $cfCountry = null;
        if ($req) {
            $cfHeader = strtoupper(trim((string) $req->header('CF-IPCountry')));
            if (strlen($cfHeader) === 2 && !in_array($cfHeader, ['XX', 'T1'], true)) {
                $cfCountry = $cfHeader;
            }
        }

        $ttl = (int) config('geoip.cache_ttl', 86400);
        $cacheKey = "geoip_v1:{$targetIp}";

        return Cache::remember($cacheKey, $ttl, function () use ($targetIp, $cfCountry, $fallback) {
            // 1. Try local MaxMind MMDB if available
            $mmdbResult = $this->lookupFromMmdb($targetIp);
            if ($mmdbResult) {
                if ($cfCountry && empty($mmdbResult['country_code'])) {
                    $mmdbResult['country_code'] = $cfCountry;
                }
                return $mmdbResult;
            }

            // 2. Try remote API lookup (with 1.5s timeout)
            $remoteResult = $this->lookupFromRemoteApi($targetIp);
            if ($remoteResult) {
                if ($cfCountry && empty($remoteResult['country_code'])) {
                    $remoteResult['country_code'] = $cfCountry;
                }
                return $remoteResult;
            }

            // 3. Graceful fallback
            return array_merge([
                'ip' => $targetIp,
                'country_code' => $cfCountry ?: ($fallback['country_code'] ?? 'SA'),
                'country' => $fallback['country'] ?? 'المملكة العربية السعودية',
                'city' => $fallback['city'] ?? 'الرياض',
                'isp' => $fallback['isp'] ?? 'Unknown',
                'is_vpn' => false,
                'is_local' => false,
            ]);
        });
    }

    /**
     * Query MaxMind GeoLite2 MMDB database locally
     */
    protected function lookupFromMmdb(string $ip): ?array
    {
        $dbPath = config('geoip.database_path', database_path('geoip/GeoLite2-City.mmdb'));
        if (!file_exists($dbPath)) {
            return null;
        }

        try {
            if (class_exists('\GeoIp2\Database\Reader')) {
                $reader = new \GeoIp2\Database\Reader($dbPath);
                $record = $reader->city($ip);

                return [
                    'ip' => $ip,
                    'country_code' => $record->country->isoCode ?: 'SA',
                    'country' => $record->country->name ?: 'Saudi Arabia',
                    'city' => $record->city->name ?: '',
                    'isp' => '',
                    'is_vpn' => false,
                    'is_local' => false,
                ];
            }
        } catch (\Throwable $e) {
            Log::debug('MMDB lookup failed: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Query public GeoIP service as fallback
     */
    protected function lookupFromRemoteApi(string $ip): ?array
    {
        try {
            // First provider: ip-api.com
            $response = Http::timeout(2)
                ->get("http://ip-api.com/json/{$ip}?fields=status,message,country,countryCode,city,regionName,isp,proxy");

            if ($response->successful()) {
                $data = $response->json();
                if (($data['status'] ?? '') === 'success') {
                    return [
                        'ip' => $ip,
                        'country_code' => strtoupper($data['countryCode'] ?? 'SA'),
                        'country' => $data['country'] ?? '',
                        'city' => $data['city'] ?? '',
                        'isp' => $data['isp'] ?? '',
                        'is_vpn' => (bool) ($data['proxy'] ?? false),
                        'is_local' => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::debug('Primary GeoIP API failed: ' . $e->getMessage());
        }

        try {
            // Second provider: freeipapi.com
            $response = Http::timeout(2)
                ->get("https://freeipapi.com/api/json/{$ip}");

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['countryCode'])) {
                    return [
                        'ip' => $ip,
                        'country_code' => strtoupper($data['countryCode']),
                        'country' => $data['countryName'] ?? '',
                        'city' => $data['cityName'] ?? '',
                        'isp' => '',
                        'is_vpn' => (bool) ($data['isProxy'] ?? false),
                        'is_local' => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::debug('Secondary GeoIP API failed: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Check if a country code is permitted by gatekeeper policy
     */
    public function isCountryAllowed(?string $countryCode): bool
    {
        $code = strtoupper(trim((string) $countryCode));
        if (empty($code)) {
            return false;
        }

        // Check dynamic setting in cache/database if configured
        $allowed = Cache::get('allowed_country_codes');
        if ($allowed === null) {
            $allowed = config('geoip.allowed_countries', ['SA']);
        }

        // Empty list or wildcard '*' allows all countries
        if (empty($allowed) || in_array('*', $allowed, true)) {
            return true;
        }

        $normalizedAllowed = array_map(function ($item) {
            return strtoupper(trim((string) $item));
        }, (array) $allowed);

        return in_array($code, $normalizedAllowed, true);
    }

    /**
     * Check if an IP address is explicitly blocked
     */
    public function isIpBlocked(string $ip): bool
    {
        $blockedList = config('geoip.blocked_ips', []);
        if (!empty($blockedList) && in_array($ip, $blockedList, true)) {
            return true;
        }

        return (bool) Cache::get("blocked_ip:{$ip}", false);
    }

    /**
     * Check device gating (e.g. mobile-only restriction)
     */
    public function isDeviceAllowed(?string $userAgent = null): bool
    {
        $mobileOnly = (bool) config('geoip.mobile_only', false);
        if (!$mobileOnly) {
            return true;
        }

        $ua = $userAgent ?: request()?->userAgent() ?: '';
        return (bool) preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $ua);
    }

    /**
     * Get flag image URL from 2-letter country code
     */
    public function getFlagUrl(?string $countryCode): string
    {
        $code = strtoupper(trim((string) $countryCode));
        if (empty($code) || $code === 'XX') {
            return asset('assets/sa.svg');
        }

        return "https://flagsapi.com/{$code}/shiny/64.png";
    }
}
