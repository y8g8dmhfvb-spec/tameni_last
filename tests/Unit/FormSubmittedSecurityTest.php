<?php

namespace Tests\Unit;

use App\Events\FormSubmitted;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Tests\TestCase;

class FormSubmittedSecurityTest extends TestCase
{
    public function test_form_submission_event_is_not_broadcast_to_public_channels(): void
    {
        $this->assertFalse(is_subclass_of(FormSubmitted::class, ShouldBroadcast::class));
        $this->assertFalse(method_exists(FormSubmitted::class, 'broadcastOn'));
    }
}
