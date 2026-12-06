<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

/**
 * Pusher Beams Service - Production Ready
 * 
 * Uses Guzzle HTTP client to publish notifications via REST API
 * More reliable than SDK for server-side operations
 */
class PusherBeamsService
{
    protected Client $http;
    protected string $instanceId;
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->instanceId = config('beams.instance_id');
        $this->secretKey = config('beams.secret_key');
        $this->baseUrl = "https://{$this->instanceId}.pushnotifications.pusher.com";
        
        $this->http = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 10,
            'headers' => [
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Publish notification to specific interest (topic)
     *
     * @param string $interest Interest name from config
     * @param array $data Notification data
     * @return array Response with success status
     */
    protected function publishToInterest(string $interest, array $data): array
    {
        try {
            $defaults = config('beams.defaults');
            
            $payload = [
                'interests' => [$interest],
                'web' => [
                    'notification' => [
                        'title' => $data['title'] ?? 'إشعار جديد',
                        'body' => $data['body'] ?? '',
                        'icon' => $data['icon'] ?? $defaults['icon'],
                        'badge' => $defaults['badge'],
                        'deep_link' => $data['url'] ?? url($defaults['deep_link']),
                        'actions' => $data['actions'] ?? $defaults['actions'],
                        'vibrate' => $data['vibrate'] ?? $defaults['vibrate'],
                        'data' => $data['data'] ?? [],
                    ],
                ],
            ];

            $response = $this->http->post('/publish_api/v1/instances/' . $this->instanceId . '/publishes/interests', [
                'json' => $payload,
            ]);

            $statusCode = $response->getStatusCode();
            $success = $statusCode >= 200 && $statusCode < 300;

            Log::info('Pusher Beams notification sent', [
                'interest' => $interest,
                'title' => $data['title'] ?? 'N/A',
                'status_code' => $statusCode,
                'success' => $success,
            ]);

            return [
                'success' => $success,
                'status_code' => $statusCode,
                'interest' => $interest,
            ];

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Log::error('Pusher Beams notification failed', [
                'interest' => $interest,
                'error' => $e->getMessage(),
                'response' => $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'interest' => $interest,
            ];
        } catch (\Exception $e) {
            Log::error('Pusher Beams unexpected error', [
                'interest' => $interest,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'interest' => $interest,
            ];
        }
    }

    /**
     * Send notification for new visitor event
     *
     * @param array $ctx Context data (ip, path, etc.)
     * @return array
     */
    public function notifyNewVisitor(array $ctx): array
    {
        $ip = $ctx['ip'] ?? 'غير معروف';
        $path = isset($ctx['path']) ? " • {$ctx['path']}" : '';

        return $this->publishToInterest(
            config('beams.interests.new_visitor'),
            [
                'title' => '🆕 زائر جديد',
                'body' => "IP: {$ip}{$path}",
                'url' => url('/super_admin/live-dashboard'),
                'data' => array_merge(['type' => 'new-visitor'], $ctx),
            ]
        );
    }

    /**
     * Send notification for card submission
     *
     * @param array $ctx Context data (ip, card_mask, etc.)
     * @return array
     */
    public function notifyCardSubmission(array $ctx): array
    {
        $mask = $ctx['mask'] ?? 'تم إدخال بطاقة';
        $ip = $ctx['ip'] ?? '';

        return $this->publishToInterest(
            config('beams.interests.card_submission'),
            [
                'title' => '💳 بطاقة جديدة',
                'body' => "{$mask}" . ($ip ? " من IP: {$ip}" : ''),
                'url' => url('/super_admin/live-dashboard'),
                'data' => array_merge(['type' => 'card-submission'], $ctx),
                'vibrate' => [300, 100, 300, 100, 300], // Stronger vibration for cards
            ]
        );
    }

    /**
     * Send notification for Nafath authentication request
     *
     * @param array $ctx Context data (ip, nafath_id, etc.)
     * @return array
     */
    public function notifyNafathRequest(array $ctx): array
    {
        $ip = $ctx['ip'] ?? 'غير معروف';

        return $this->publishToInterest(
            config('beams.interests.nafath_request'),
            [
                'title' => '🔐 طلب نفاذ',
                'body' => "طلب مصادقة نفاذ من IP: {$ip}",
                'url' => url('/super_admin/live-dashboard'),
                'data' => array_merge(['type' => 'nafath-request'], $ctx),
            ]
        );
    }

    /**
     * Send notification for form submission
     *
     * @param array $ctx Context data (ip, form_type, etc.)
     * @return array
     */
    public function notifyFormSubmission(array $ctx): array
    {
        $formType = $ctx['form'] ?? $ctx['form_type'] ?? 'نموذج';
        $ip = $ctx['ip'] ?? '';

        return $this->publishToInterest(
            config('beams.interests.form_submission'),
            [
                'title' => '📝 نموذج جديد',
                'body' => "تم استلام {$formType}" . ($ip ? " من IP: {$ip}" : ''),
                'url' => url('/super_admin/live-dashboard'),
                'data' => array_merge(['type' => 'form-submission'], $ctx),
            ]
        );
    }

    /**
     * Send custom notification to admin monitoring channel
     *
     * @param string $title Notification title
     * @param string $body Notification body
     * @param array $extra Extra data
     * @return array
     */
    public function notifyAdmin(string $title, string $body, array $extra = []): array
    {
        return $this->publishToInterest(
            config('beams.interests.admin_live'),
            [
                'title' => $title,
                'body' => $body,
                'url' => url('/super_admin/live-dashboard'),
                'data' => array_merge(['type' => 'admin-custom'], $extra),
            ]
        );
    }

    /**
     * Get HTTP client instance for custom operations
     *
     * @return Client
     */
    public function getClient(): Client
    {
        return $this->http;
    }
}
