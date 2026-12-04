<?php

namespace Tests\Feature;

use Tests\TestCase;

class PendingApprovalStatusOwnershipTest extends TestCase
{
    public function test_status_lookup_without_the_bound_session_request_id_is_non_disclosing(): void
    {
        $response = $this->getJson(route('check-approval-status', ['id' => 12345]));

        $response->assertNotFound()
            ->assertExactJson([
                'status' => 'unavailable',
                'approved' => false,
                'message' => 'الطلب غير متاح.',
            ]);
    }
}
