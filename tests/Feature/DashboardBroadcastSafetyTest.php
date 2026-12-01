<?php

namespace Tests\Feature;

use App\Events\DashboardUpdated;
use App\Events\NewInsuranceRequestCreated;
use App\Events\VisitorEventCreated;
use App\Models\InsuranceRequest;
use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Broadcasting\PrivateChannel;
use Tests\TestCase;

class DashboardBroadcastSafetyTest extends TestCase
{
    public function test_dashboard_updates_use_a_private_channel_and_filter_sensitive_fields(): void
    {
        $event = new DashboardUpdated('form_submission', [
            'payment_id' => 17,
            'status' => 'pending',
            'card_number' => '4111111111111111',
            'cvv' => '123',
            'otp' => '123456',
            'password' => 'secret',
        ]);

        $channels = $event->broadcastOn();
        $payload = $event->broadcastWith();

        $this->assertInstanceOf(PrivateChannel::class, $channels[0]);
        $this->assertSame('private-dashboard', $channels[0]->name);
        $this->assertSame([
            'payment_id' => 17,
            'status' => 'pending',
        ], $payload['data']);
    }

    public function test_new_insurance_requests_use_the_same_private_dashboard_channel(): void
    {
        $insuranceRequest = new InsuranceRequest();
        $insuranceRequest->setAttribute('id', 11);
        $insuranceRequest->setAttribute('created_at', now());

        $event = new NewInsuranceRequestCreated($insuranceRequest);
        $channels = $event->broadcastOn();
        $payload = $event->broadcastWith();

        $this->assertCount(1, $channels);
        $this->assertInstanceOf(PrivateChannel::class, $channels[0]);
        $this->assertSame('private-dashboard', $channels[0]->name);
        $this->assertSame(11, $payload['id']);
        $this->assertArrayNotHasKey('card_number', $payload);
    }

    public function test_visitor_events_do_not_broadcast_form_payload_or_client_channels(): void
    {
        $session = new VisitorSession();
        $session->setAttribute('id', 21);
        $session->setAttribute('updated_at', now());

        $visitorEvent = new VisitorEvent();
        $visitorEvent->setAttribute('id', 34);
        $visitorEvent->setAttribute('kind', 'CARD');
        $visitorEvent->setAttribute('form_type', 'payment');
        $visitorEvent->setAttribute('created_at', now());
        $visitorEvent->setAttribute('payload', [
            'card_number' => '4111111111111111',
            'cvv' => '123',
            'otp' => '123456',
        ]);
        $visitorEvent->setRelation('session', $session);

        $event = new VisitorEventCreated($visitorEvent);
        $channels = $event->broadcastOn();
        $payload = $event->broadcastWith();

        $this->assertCount(1, $channels);
        $this->assertInstanceOf(PrivateChannel::class, $channels[0]);
        $this->assertSame('private-admin.live', $channels[0]->name);
        $this->assertArrayNotHasKey('payload', $payload);
        $this->assertArrayNotHasKey('cards', $payload);
        $this->assertArrayNotHasKey('cvv', $payload);
        $this->assertSame(21, $payload['session_id']);
    }
}
