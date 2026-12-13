<?php

namespace App\Services;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GeoIP & Client Resolution Service
 *
 * Provides real IP extraction, fast GeoIP resolution with local MMDB & cache,
 * and country/device gatekeeping logic with graceful fallback on failure.
 */
class GeoIpService
{
    /**
     * In-memory request-level cache
     */
    protected array $runtimeCache = [];

    /**
     * Extract the real client IP.
     *
     * CF-Connecting-IP is trusted only when the direct peer (REMOTE_ADDR) is a
     * Cloudflare edge listed in geoip.cloudflare_proxies. X-Forwarded-For is
     * honoured only through Laravel's TrustProxies (TRUSTED_PROXIES), so a
     * visitor cannot spoof their IP by sending these headers directly.
     */
    public function resolveIp(?Request $request = null): string
    {
        $req = $request ?: request();

        if ($this->isFromCloudflare($req)) {
            $cfIp = trim((string) $req->header('CF-Connecting-IP'));
            if ($cfIp !== '' && filter_var($cfIp, FILTER_VALIDATE_IP)) {
                return $cfIp;
            }
        }

        $ip = $req->ip();

        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
    }

    /**
     * Whether the direct peer of this request is a trusted Cloudflare edge.
     */
    public function isFromCloudflare(?Request $request = null): bool
    {
        $req = $request ?: request();
        $peer = (string) $req->server('REMOTE_ADDR', '');
        $ranges = array_values(array_filter((array) config('geoip.cloudflare_proxies', [])));

        return $peer !== '' && $ranges !== [] && IpUtils::checkIp($peer, $ranges);
    }

    /**
     * Check if IP is local or private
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
     * Lookup geolocation details for an IP address
     *
     * @param string $ip
     * @param Request|null $request
     * @return array{
     *   ip: string,
     *   country_code: string,
     *   country: string,
     *   city: string,
     *   isp: ?string,
     *   is_local: bool,
     *   lookup_failed: bool
     * }
     */
    public function lookup(string $ip, ?Request $request = null): array
    {
        // Check runtime cache
        if (isset($this->runtimeCache[$ip])) {
            return $this->runtimeCache[$ip];
        }

        // 1. Handle localhost / private IPs gracefully (default to SA)
        if ($this->isLocalIp($ip)) {
            $result = [
                'ip' => $ip,
                'country_code' => 'SA',
                'country' => 'المملكة العربية السعودية',
                'city' => 'الرياض',
                'isp' => 'Local Network',
                'is_local' => true,
                'lookup_failed' => false,
            ];
            $this->runtimeCache[$ip] = $result;
            return $result;
        }

        // 2. Fast Cloudflare CF-IPCountry header check if available
        $req = $request ?: request();
        $cfCountry = $this->isFromCloudflare($req)
            ? strtoupper(trim((string) $req->header('CF-IPCountry')))
            : '';
        if (!empty($cfCountry) && strlen($cfCountry) === 2 && $cfCountry !== 'XX') {
            $result = [
                'ip' => $ip,
                'country_code' => $cfCountry,
                'country' => $this->getCountryNameByCode($cfCountry),
                'city' => '',
                'isp' => null,
                'is_local' => false,
                'lookup_failed' => false,
            ];
            $this->runtimeCache[$ip] = $result;
            return $result;
        }

        // 3. Persistent Cache Check (e.g. 24 hours)
        $cacheKey = 'geoip_' . md5($ip);
        $ttl = now()->addMinutes((int) config('geoip.cache_ttl_minutes', 1440));

        $result = Cache::remember($cacheKey, $ttl, function () use ($ip) {
            // A. Try Local MaxMind MMDB if file exists and extension/reader loaded
            $mmdbResult = $this->lookupMaxMind($ip);
            if ($mmdbResult !== null) {
                return $mmdbResult;
            }

            // B. Fallback to lightweight remote API with strict timeout
            $remoteResult = $this->lookupRemoteApi($ip);
            if ($remoteResult !== null) {
                return $remoteResult;
            }

            // C. Graceful fallback on lookup failure: record unknown location
            Log::info("GeoIP lookup unavailable or failed for IP: {$ip}. Proceeding with unknown location without blocking.");
            return [
                'ip' => $ip,
                'country_code' => config('geoip.default_country_on_failure', 'XX'),
                'country' => config('geoip.default_country_name_on_failure', 'غير معروف'),
                'city' => '',
                'isp' => null,
                'is_local' => false,
                'lookup_failed' => true,
            ];
        });

        $this->runtimeCache[$ip] = $result;
        return $result;
    }

    /**
     * Local MaxMind MMDB reader lookup
     */
    protected function lookupMaxMind(string $ip): ?array
    {
        $dbPath = config('geoip.maxmind_db_path');

        if (!file_exists($dbPath)) {
            return null;
        }

        try {
            if (class_exists(\GeoIp2\Database\Reader::class)) {
                $reader = new \GeoIp2\Database\Reader($dbPath);
                $record = $reader->city($ip);

                return [
                    'ip' => $ip,
                    'country_code' => strtoupper($record->country->isoCode ?? 'XX'),
                    'country' => $record->country->names['ar'] ?? $record->country->name ?? 'غير معروف',
                    'city' => $record->city->names['ar'] ?? $record->city->name ?? '',
                    'isp' => null,
                    'is_local' => false,
                    'lookup_failed' => false,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning("MaxMind MMDB lookup error for {$ip}: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Remote GeoIP API lookup fallback
     */
    protected function lookupRemoteApi(string $ip): ?array
    {
        try {
            $url = str_replace('{ip}', urlencode($ip), config('geoip.remote_api_url'));
            $timeout = (float) config('geoip.remote_api_timeout', 1.5);

            $response = Http::timeout($timeout)->get($url);
            if ($response->successful()) {
                $data = $response->json();
                $code = strtoupper((string) ($data['country_code'] ?? $data['country'] ?? 'XX'));

                if (!empty($code) && strlen($code) === 2 && $code !== 'XX') {
                    return [
                        'ip' => $ip,
                        'country_code' => $code,
                        'country' => $data['country_name'] ?? $this->getCountryNameByCode($code),
                        'city' => $data['city'] ?? '',
                        'isp' => $data['org'] ?? null,
                        'is_local' => false,
                        'lookup_failed' => false,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Keep going to graceful fallback
            Log::debug("Remote GeoIP API timeout or error for {$ip}: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Check if a country code is permitted by gatekeeper
     *
     * @param string|null $countryCode ISO 2-letter country code
     * @param bool $lookupFailed Whether the lookup failed
     * @return bool
     */
    public function isCountryAllowed(?string $countryCode, bool $lookupFailed = false): bool
    {
        $code = strtoupper(trim((string) $countryCode));

        // When lookup fails, or country is unknown (XX), check allow_on_lookup_failure
        if ($lookupFailed || empty($code) || $code === 'XX') {
            if (config('geoip.allow_on_lookup_failure', true)) {
                // Avoid blocking visitor due to service failure alone!
                return true;
            }
        }

        // Check dynamic allowed list from settings table or config
        $allowed = Cache::remember('geoip_allowed_countries', 300, function () {
            if ($this->settingsSupportsKeyValue()) {
                $setting = \App\Models\Setting::where('key', 'allowed_country_codes')->first();
                if ($setting && !empty($setting->value)) {
                    $val = is_array($setting->value) ? $setting->value : json_decode($setting->value, true);
                    if (is_array($val) && count($val) > 0) {
                        return array_map('strtoupper', array_map('trim', $val));
                    }
                }
            }
            return config('geoip.allowed_countries', []);
        });

        // Empty array means all countries are allowed
        if (empty($allowed)) {
            return true;
        }

        return in_array($code, $allowed, true);
    }

    /**
     * جدول settings الحالي لا يحتوي على عمودي key/value (هو جدول إعدادات الموقع العامة)،
     * لذلك لا نقرأ منه إلا إذا كانت الأعمدة موجودة فعلاً، ونرجع لإعدادات config/geoip.php غير ذلك.
     */
    protected function settingsSupportsKeyValue(): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasTable('settings')
                && \Illuminate\Support\Facades\Schema::hasColumns('settings', ['key', 'value']);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Check if IP address is explicitly blocked
     */
    public function isIpBlocked(string $ip): bool
    {
        $blocked = Cache::remember('geoip_blocked_ips', 300, function () {
            if ($this->settingsSupportsKeyValue()) {
                $setting = \App\Models\Setting::where('key', 'blocked_ips')->first();
                if ($setting && !empty($setting->value)) {
                    $val = is_array($setting->value) ? $setting->value : json_decode($setting->value, true);
                    if (is_array($val) && count($val) > 0) {
                        return array_map('trim', $val);
                    }
                }
            }
            return config('geoip.blocked_ips', []);
        });

        return in_array($ip, $blocked, true);
    }

    /**
     * Check if user agent is allowed (mobile-only rule)
     */
    public function isDeviceAllowed(?string $userAgent): bool
    {
        $isMobileOnly = config('geoip.mobile_only', false);
        if (!$isMobileOnly) {
            return true;
        }

        if (empty($userAgent)) {
            return false;
        }

        return (bool) preg_match('/Mobile|Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i', $userAgent);
    }

    /**
     * Helper to get country name in Arabic by code
     */
    public function getCountryNameByCode(string $code): string
    {
        $names = [
            'SA' => 'المملكة العربية السعودية',
            'JO' => 'المملكة الأردنية الهاشمية',
            'AE' => 'الإمارات العربية المتحدة',
            'KW' => 'دولة الكويت',
            'BH' => 'مملكة البحرين',
            'OM' => 'سلطنة عمان',
            'QA' => 'دولة قطر',
            'EG' => 'جمهورية مصر العربية',
            'IQ' => 'العراق',
            'SY' => 'سوريا',
            'LB' => 'لبنان',
            'YE' => 'اليمن',
            'US' => 'الولايات المتحدة الأمريكية',
            'GB' => 'المملكة المتحدة',
            'TR' => 'تركيا',
            'DE' => 'ألمانيا',
            'FR' => 'فرنسا',
        ];

        return $names[$code] ?? "الدولة ({$code})";
    }

    /**
     * Country flag URL generator
     */
    public function getFlagUrl(?string $countryCode): string
    {
        $code = strtoupper((string) $countryCode);
        if (empty($code) || $code === 'XX') {
            return asset('assets/sa.svg');
        }

        return "https://flagsapi.com/{$code}/shiny/64.png";
    }
}
