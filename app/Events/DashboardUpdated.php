<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DashboardUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private const SAFE_DATA_KEYS = [
        'session_id',
        'ip',
        'user_agent',
        'current_page',
        'route_name',
        'user_id',
        'form_type',
        'payment_id',
        'insurance_request_id',
        'total_amount',
        'payment_method',
        'status',
        'totalRequests',
        'totalPayments',
        'activeVisitors',
        'id',
        'amount',
        'insurance_type',
        'customer_name',
        'route',
        'userAgent',
        'sessionId',
    ];

    public string $eventType;
    public array $data;
    public string $timestamp;
    public string $message;

    /**
     * Create a new event instance.
     * 
     * Event Types:
     * - visitor_online: زائر جديد متصل
     * - visitor_offline: زائر غادر الموقع
     * - new_registration: تسجيل جديد
     * - new_insurance_request: طلب تأمين جديد
     * - form_submission: إرسال نموذج
     * - page_view: زيارة صفحة
     * - statistics_update: تحديث الإحصائيات
     */
    public function __construct(
        string $eventType,
        array $data,
        string $message = ''
    ) {
        $this->eventType = $eventType;
        $this->data = array_intersect_key($data, array_flip(self::SAFE_DATA_KEYS));
        $this->timestamp = now()->format('Y-m-d H:i:s');
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'dashboard.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'eventType' => $this->eventType,
            'data' => $this->data,
            'timestamp' => $this->timestamp,
            'message' => $this->message,
        ];
    }
}
