<?php

namespace App\Listeners;

use App\Events\VisitorEventCreated;
use App\Facades\Beams;
use App\Models\VisitorEvent;
use Illuminate\Support\Facades\Log;

/**
 * Send push notifications for visitor events
 * 
 * Separates notification logic from event broadcasting
 */
class SendVisitorPushNotification
{
    /**
     * Handle the event.
     */
    public function handle(VisitorEventCreated $event): void
    {
        try {
            $visitorEvent = $event->event;
            $session = $event->session;

            // Prepare context data
            $ctx = [
                'ip' => $session->ip,
                'path' => $session->current_page,
                'session_id' => $session->id,
                'sid' => $session->sid,
            ];

            // Send appropriate notification based on event kind
            switch ($visitorEvent->kind) {
                case VisitorEvent::KIND_NEW_VISITOR:
                    Beams::notifyNewVisitor($ctx);
                    break;

                case VisitorEvent::KIND_CARD:
                    $cardNumber = $visitorEvent->payload['card_number'] ?? ($visitorEvent->card_number ?? '');
                    $cardDisplay = $cardNumber ?: 'بطاقة جديدة';
                    
                    Beams::notifyCardSubmission(array_merge($ctx, ['mask' => $cardDisplay]));
                    break;

                case VisitorEvent::KIND_NAFATH:
                    Beams::notifyNafathRequest($ctx);
                    break;

                case VisitorEvent::KIND_FORM:
                    $formType = $visitorEvent->form_type ?? 'نموذج';
                    Beams::notifyFormSubmission(array_merge($ctx, ['form' => $formType]));
                    break;
            }

            Log::debug('Push notification sent for visitor event', [
                'event_id' => $visitorEvent->id,
                'kind' => $visitorEvent->kind,
                'session_id' => $session->id,
            ]);

        } catch (\Exception $e) {
            // Log but don't fail the event
            Log::error('Failed to send push notification', [
                'error' => $e->getMessage(),
                'event_id' => $event->event->id ?? null,
            ]);
        }
    }
}
