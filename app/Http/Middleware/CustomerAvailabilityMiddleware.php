<?php

namespace App\Http\Middleware;

use App\Services\GeoLocationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerAvailabilityMiddleware
{
    public function __construct(private GeoLocationService $geoLocation)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isAdministrativeRequest($request)) {
            return $next($request);
        }

        $availability = $request->session()->get('customer_availability');
        $checkedAt = is_array($availability) ? ($availability['checked_at'] ?? null) : null;
        $isFresh = is_numeric($checkedAt)
            && (int) $checkedAt >= now()->subMinutes(
                (int) config('geolocation.session_minutes', 30)
            )->timestamp;

        if ($isFresh && ($availability['status'] ?? null) === 'available') {
            return $next($request);
        }

        if ($isFresh && ($availability['status'] ?? null) === 'outside') {
            return $this->availabilityView(
                $request,
                'outside',
                Response::HTTP_FORBIDDEN,
                $request->isMethodSafe() ? null : route('welcome', [], false)
            );
        }

        if (!$request->isMethodSafe()) {
            $countryCode = $this->geoLocation->countryCodeForRequest($request);

            if ($countryCode === 'SA') {
                $request->session()->put('customer_availability', [
                    'status' => 'available',
                    'country_code' => $countryCode,
                    'checked_at' => now()->timestamp,
                ]);

                return $next($request);
            }

            if ($countryCode !== null) {
                $request->session()->put('customer_availability', [
                    'status' => 'outside',
                    'country_code' => $countryCode,
                    'checked_at' => now()->timestamp,
                ]);

                return $this->availabilityView(
                    $request,
                    'outside',
                    Response::HTTP_FORBIDDEN,
                    route('welcome', [], false)
                );
            }

            return $this->availabilityView(
                $request,
                'unavailable',
                Response::HTTP_SERVICE_UNAVAILABLE,
                route('welcome', [], false)
            );
        }

        return $this->availabilityView($request, 'checking', Response::HTTP_OK);
    }

    private function isAdministrativeRequest(Request $request): bool
    {
        $path = $request->getPathInfo();

        $bypassPath = preg_match(
            '#^/(?:insuranceType|insurancetype|insuranceTypeRequest)(?:/|$)#',
            $path
        ) === 1;

        return $bypassPath
            || preg_match('#^/(?:admin|panel|super_admin)(?:/|$)#i', $path) === 1
            || $request->is('api/*')
            || str_starts_with((string) $request->route()?->getName(), 'super_admin.');
    }

    private function availabilityView(
        Request $request,
        string $state,
        int $status,
        ?string $returnUrl = null
    ): Response
    {
        $request->session()->reflash();

        return response()->view('pages.service-unavailable', [
            'state' => $state,
            'checkUrl' => route('geo.check'),
            'returnUrl' => $returnUrl ?? $request->getRequestUri(),
        ], $status)->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
