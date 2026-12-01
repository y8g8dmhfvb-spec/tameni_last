<?php

namespace App\Services;

use GeoIp2\Database\Reader;
use GeoIp2\Exception\AddressNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\IpUtils;

class GeoLocationService
{
    private const UNKNOWN_COUNTRY = '__unknown__';

    public function countryCodeForRequest(Request $request): ?string
    {
        $countryCode = $this->countryCode((string) $request->ip());
        if ($countryCode !== null) {
            return $countryCode;
        }

        $remoteAddress = $request->server->get('REMOTE_ADDR');
        $cloudflareProxies = config('geolocation.cloudflare_proxies', []);

        if (
            !$request->isFromTrustedProxy()
            || !is_string($remoteAddress)
            || !is_array($cloudflareProxies)
            || $cloudflareProxies === []
            || !IpUtils::checkIp($remoteAddress, $cloudflareProxies)
        ) {
            return null;
        }

        $headerCountry = strtoupper(trim((string) $request->header('CF-IPCountry')));

        return preg_match('/^[A-Z]{2}$/', $headerCountry) === 1
            && !in_array($headerCountry, ['XX', 'T1'], true)
                ? $headerCountry
                : null;
    }

    public function countryCode(string $ip): ?string
    {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        $cacheKey = 'customer-geo-country:' . hash('sha256', $ip);
        $cachedCountryCode = Cache::get($cacheKey);
        if (is_string($cachedCountryCode)) {
            return $cachedCountryCode === self::UNKNOWN_COUNTRY ? null : $cachedCountryCode;
        }

        $databasePath = config('geolocation.database_path');
        if (!is_string($databasePath) || !is_file($databasePath) || !is_readable($databasePath)) {
            if (Cache::add('customer-geo-database-warning', true, now()->addHour())) {
                Log::warning('Customer GeoIP database is missing or unreadable.');
            }

            Cache::put($cacheKey, self::UNKNOWN_COUNTRY, now()->addMinutes(1));
            return null;
        }

        $reader = null;

        try {
            $reader = new Reader($databasePath);
            $countryCode = $reader->country($ip)->country->isoCode;
        } catch (AddressNotFoundException) {
            $countryCode = null;
        } catch (\Exception $exception) {
            Log::warning('Customer GeoIP lookup failed.', [
                'exception' => get_class($exception),
            ]);
            $countryCode = null;
        } finally {
            $reader?->close();
        }

        if (!is_string($countryCode) || !preg_match('/^[A-Z]{2}$/', $countryCode)) {
            Cache::put($cacheKey, self::UNKNOWN_COUNTRY, now()->addHour());
            return null;
        }

        $countryCode = strtoupper($countryCode);
        Cache::put(
            $cacheKey,
            $countryCode,
            now()->addMinutes((int) config('geolocation.cache_minutes', 360))
        );

        return $countryCode;
    }
}
