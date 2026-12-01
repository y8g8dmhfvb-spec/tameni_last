<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\GeoLocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoCheckController extends Controller
{
    public function check(Request $request, GeoLocationService $geoLocation): JsonResponse
    {
        $request->session()->reflash();
        $returnUrl = $this->safeCustomerReturnUrl($request->query('to'));
        $countryCode = $geoLocation->countryCode((string) $request->ip());

        if ($countryCode === null) {
            $request->session()->forget('customer_availability');

            return response()->json([
                'status' => 'unavailable',
                'message' => 'تعذر التحقق من موقعك حاليًا. أعد المحاولة بعد التأكد من اتصالك.',
            ], JsonResponse::HTTP_SERVICE_UNAVAILABLE)->header('Cache-Control', 'no-store');
        }

        $isAvailable = $countryCode === 'SA';
        $request->session()->put('customer_availability', [
            'status' => $isAvailable ? 'available' : 'outside',
            'country_code' => $countryCode,
            'checked_at' => now()->timestamp,
        ]);

        if (!$isAvailable) {
            return response()->json([
                'status' => 'outside',
                'message' => 'خدمة التأمين متاحة داخل المملكة العربية السعودية فقط.',
            ], JsonResponse::HTTP_FORBIDDEN)->header('Cache-Control', 'no-store');
        }

        return response()->json([
            'status' => 'available',
            'redirectUrl' => $returnUrl,
        ])->header('Cache-Control', 'no-store');
    }

    private function safeCustomerReturnUrl(mixed $returnUrl): string
    {
        if (!is_string($returnUrl) || strlen($returnUrl) > 2048) {
            return route('welcome', [], false);
        }

        $decodedUrl = $returnUrl;
        for ($i = 0; $i < 8; $i++) {
            $decoded = rawurldecode($decodedUrl);
            if ($decoded === $decodedUrl) {
                break;
            }
            $decodedUrl = $decoded;
        }

        $parts = parse_url($returnUrl);
        $path = is_array($parts) ? ($parts['path'] ?? '') : '';
        $isAdministrativeOrCheckPath = preg_match(
            '#^/(?:admin|panel|super_admin|api|geo-check)(?:/|$)#i',
            $path
        ) === 1;
        $hasExternalAuthority = $parts === false
            || isset($parts['scheme'])
            || isset($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass']);
        $isSafePath = str_starts_with($returnUrl, '/')
            && str_starts_with($decodedUrl, '/')
            && !str_starts_with($decodedUrl, '//')
            && !str_contains($decodedUrl, '\\')
            && !preg_match('/[\x00-\x20\x7f]/', $decodedUrl)
            && !$hasExternalAuthority
            && !$isAdministrativeOrCheckPath;

        return $isSafePath ? $returnUrl : route('welcome', [], false);
    }
}
