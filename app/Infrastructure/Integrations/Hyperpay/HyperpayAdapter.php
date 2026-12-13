<?php

namespace App\Infrastructure\Integrations\Hyperpay;

use App\Domains\Payment\DTO\PaymentRequestDTO;
use App\Domains\Payment\DTO\PaymentResponseDTO;
use App\Infrastructure\Integrations\Contracts\PaymentGatewayContract;
use App\Shared\Exceptions\IntegrationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Hyperpay Payment Gateway Adapter
 *
 * Implements PaymentGatewayContract for Hyperpay/Mada integration.
 * Isolates domain from external API changes.
 */
final class HyperpayAdapter implements PaymentGatewayContract
{
    private string $baseUrl;
    private string $entityId;
    private string $accessToken;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.hyperpay.url');
        $this->entityId = (string) config('services.hyperpay.entity_id');
        $this->accessToken = (string) config('services.hyperpay.access_token');
    }

    public function initiate(PaymentRequestDTO $request): PaymentResponseDTO
    {
        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => "Bearer {$this->accessToken}"])
                ->timeout(30)
                ->post("{$this->baseUrl}/v1/checkouts", [
                    'entityId' => $this->entityId,
                    'amount' => number_format($request->amount, 2, '.', ''),
                    'currency' => $request->currency,
                    'paymentType' => 'DB',
                    'merchantTransactionId' => "TXN_{$request->clientId}_" . time(),
                ]);

            if (!$response->successful()) {
                throw new IntegrationException(
                    message: 'Hyperpay payment initiation failed',
                    code: $response->status(),
                    serviceName: 'Hyperpay',
                    context: ['response' => $response->body()]
                );
            }

            $data = $response->json();

            if (isset($data['id'])) {
                return PaymentResponseDTO::success(
                    transactionId: $data['id'],
                    referenceId: $data['id'],
                    status: 'pending',
                    redirectUrl: $this->buildPaymentPageUrl($data['id']),
                    rawResponse: $data
                );
            }

            return PaymentResponseDTO::failure(
                errorMessage: $data['result']['description'] ?? 'Unknown error',
                rawResponse: $data
            );
        } catch (IntegrationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Hyperpay initiation exception', [
                'error' => $e->getMessage(),
                'request' => $request->toArray(),
            ]);

            throw new IntegrationException(
                message: 'Payment service unavailable',
                serviceName: 'Hyperpay',
                context: ['error' => $e->getMessage()]
            );
        }
    }

    public function verify(string $transactionId): PaymentResponseDTO
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
            ])->timeout(30)
                ->get("{$this->baseUrl}/v1/checkouts/{$transactionId}/payment");

            if (!$response->successful()) {
                return PaymentResponseDTO::failure('Payment verification failed');
            }

            $data = $response->json();
            $resultCode = $data['result']['code'] ?? null;

            // Success codes: /^(000\.000\.|000\.100\.1|000\.[36])/
            $isSuccess = preg_match('/^(000\.000\.|000\.100\.1|000\.[36])/', $resultCode);

            if ($isSuccess) {
                return PaymentResponseDTO::success(
                    transactionId: $data['id'],
                    referenceId: $data['id'],
                    status: 'completed',
                    rawResponse: $data
                );
            }

            return PaymentResponseDTO::failure(
                errorMessage: $data['result']['description'] ?? 'Payment failed',
                rawResponse: $data
            );
        } catch (\Exception $e) {
            Log::error('Hyperpay verification exception', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return PaymentResponseDTO::failure('Payment verification failed');
        }
    }

    public function refund(string $transactionId, float $amount): PaymentResponseDTO
    {
        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => "Bearer {$this->accessToken}"])
                ->timeout(30)
                ->post("{$this->baseUrl}/v1/payments/{$transactionId}", [
                    'entityId' => $this->entityId,
                    'amount' => number_format($amount, 2, '.', ''),
                    'currency' => 'SAR',
                    'paymentType' => 'RF',
                ]);

            if (!$response->successful()) {
                return PaymentResponseDTO::failure('Refund failed');
            }

            $data = $response->json();

            return PaymentResponseDTO::success(
                transactionId: $data['id'],
                referenceId: $data['id'],
                status: 'refunded',
                rawResponse: $data
            );
        } catch (\Exception $e) {
            Log::error('Hyperpay refund exception', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return PaymentResponseDTO::failure('Refund processing failed');
        }
    }

    public function getTransactionStatus(string $transactionId): string
    {
        $response = $this->verify($transactionId);
        return $response->status ?? 'unknown';
    }

    private function buildPaymentPageUrl(string $checkoutId): string
    {
        $paymentPageBase = config('services.hyperpay.payment_page_url', '/payment');

        return url("{$paymentPageBase}?checkout_id={$checkoutId}");
    }
}
