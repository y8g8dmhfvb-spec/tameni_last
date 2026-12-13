<?php

namespace App\Infrastructure\Integrations\Nafeth;

use App\Infrastructure\Integrations\Contracts\IdentityVerificationContract;
use App\Shared\Exceptions\IntegrationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Nafeth Identity Verification Adapter
 *
 * Implements IdentityVerificationContract for Nafeth (National Access Federation).
 * Isolates domain from Nafeth API changes.
 */
final class NafethAdapter implements IdentityVerificationContract
{
    private string $baseUrl;
    private string $apiKey;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.nafeth.url');
        $this->apiKey = (string) config('services.nafeth.api_key');
        $this->timeout = (int) config('services.nafeth.timeout', 30);
    }

    public function authenticate(string $nationalId, string $birthDate): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->timeout($this->timeout)
              ->post("{$this->baseUrl}/api/v1/authenticate", [
                  'national_id' => $nationalId,
                  'birth_date' => $birthDate,
              ]);

            if (!$response->successful()) {
                throw new IntegrationException(
                    message: 'Nafeth authentication failed',
                    code: $response->status(),
                    serviceName: 'Nafeth',
                    context: [
                        'national_id' => $nationalId,
                        'response' => $response->body(),
                    ]
                );
            }

            $data = $response->json();

            return [
                'transaction_id' => $data['transaction_id'] ?? null,
                'status' => $data['status'] ?? 'pending',
                'message' => $data['message'] ?? '',
            ];

        } catch (IntegrationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Nafeth authentication exception', [
                'national_id' => $nationalId,
                'error' => $e->getMessage(),
            ]);

            throw new IntegrationException(
                message: 'Identity verification service unavailable',
                serviceName: 'Nafeth',
                context: ['error' => $e->getMessage()]
            );
        }
    }

    public function sendOTP(string $transactionId, string $mobile): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])->timeout($this->timeout)
              ->post("{$this->baseUrl}/api/v1/send-otp", [
                  'transaction_id' => $transactionId,
                  'mobile' => $mobile,
              ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Nafeth send OTP exception', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function verifyOTP(string $transactionId, string $code): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])->timeout($this->timeout)
              ->post("{$this->baseUrl}/api/v1/verify-otp", [
                  'transaction_id' => $transactionId,
                  'otp_code' => $code,
              ]);

            if (!$response->successful()) {
                return false;
            }

            $data = $response->json();
            return ($data['verified'] ?? false) === true;

        } catch (\Exception $e) {
            Log::error('Nafeth verify OTP exception', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function getUserInfo(string $transactionId): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
            ])->timeout($this->timeout)
              ->get("{$this->baseUrl}/api/v1/user-info/{$transactionId}");

            if (!$response->successful()) {
                return [];
            }

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Nafeth get user info exception', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}
