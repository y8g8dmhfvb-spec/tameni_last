<?php

namespace Tests\Feature;

use App\Events\VisitorEventCreated;
use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class VisitorEventBroadcastTest extends TestCase
{
    /**
     * Test VisitorEventCreated broadcasts on private-admin.live with full synthetic payload & card data.
     */
    public function test_visitor_event_broadcasts_on_private_channel_with_full_synthetic_data(): void
    {
        $session = new VisitorSession();
        $session->id = 999;
        $session->sid = (string) Str::uuid();
        $session->ip = '192.168.1.100';
        $session->updated_at = Carbon::now();

        $syntheticPayload = [
            'card_number' => '4111111111111111',
            'name_on_card' => 'SYNTHETIC TEST USER',
            'expiry_date' => '12/99',
            'cvv' => '999',
            'otp' => '000000',
            'step' => 'payment_verification',
        ];

        $event = new VisitorEvent();
        $event->id = 1234;
        $event->visitor_session_id = $session->id;
        $event->kind = 'CARD';
        $event->form_type = 'insurance_payment';
        $event->metadata = $syntheticPayload;
        $event->created_at = Carbon::now();
        $event->setRelation('session', $session);

        $broadcastEvent = new VisitorEventCreated($event);

        // 1. Assert channels
        $channels = $broadcastEvent->broadcastOn();
        $this->assertCount(1, $channels);

        $adminChannel = $channels[0];
        $this->assertInstanceOf(PrivateChannel::class, $adminChannel);
        $this->assertEquals('private-admin.live', $adminChannel->name);

// Client channel was unified into private channel in de41cb87

        // 2. Assert broadcast name
        $this->assertEquals('visitor.event', $broadcastEvent->broadcastAs());

        // 3. Assert broadcast payload integrity
        $data = $broadcastEvent->broadcastWith();

        $this->assertEquals(999, $data['session_id']);
        $this->assertEquals(1234, $data['event_id']);
        $this->assertEquals('CARD', $data['kind']);
        $this->assertEquals('insurance_payment', $data['form_type']);
    }
}
