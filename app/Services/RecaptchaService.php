<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RecaptchaService
{
    /**
     * Verify Google reCAPTCHA v3 token against Google API
     *
     * @param string|null $token
     * @param string|null $ip
     * @param string|null $expectedAction
     * @return bool
     */
    public function verify(?string $token, ?string $ip = null, ?string $expectedAction = null): bool
    {
        $secret = config('services.recaptcha.secret_key');

        // Allow pass-through if secret key is not configured (e.g. local dev / testing)
        if (empty($secret)) {
            return true;
        }

        if (empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(3)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            if (!$response->successful()) {
                Log::warning('reCAPTCHA siteverify request failed: HTTP ' . $response->status());
                return false;
            }

            $data = $response->json();
            $minScore = (float) config('services.recaptcha.min_score', 0.5);

            $isValid = ($data['success'] ?? false) === true
                && (($data['score'] ?? 0.0) >= $minScore);

            if ($isValid && $expectedAction !== null && isset($data['action'])) {
                return $data['action'] === $expectedAction;
            }

            return $isValid;
        } catch (Throwable $e) {
            Log::error('reCAPTCHA verification exception: ' . $e->getMessage());
            return false;
        }
    }
}
