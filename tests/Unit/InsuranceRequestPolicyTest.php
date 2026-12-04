<?php

namespace Tests\Unit;

use App\Models\InsuranceRequest;
use App\Models\User;
use App\Policies\InsuranceRequestPolicy;
use Mockery;
use Tests\TestCase;

class InsuranceRequestPolicyTest extends TestCase
{
    public function test_dashboard_viewers_can_read_but_not_mutate_insurance_requests(): void
    {
        $user = $this->user(status: 1, isSuperAdmin: false, canViewDashboard: true, canManageClients: false);
        $policy = new InsuranceRequestPolicy();

        $this->assertTrue($policy->viewAny($user));
        $this->assertTrue($policy->view($user, new InsuranceRequest()));
        $this->assertFalse($policy->create($user));
        $this->assertFalse($policy->update($user, new InsuranceRequest()));
        $this->assertFalse($policy->deleteAny($user));
    }

    public function test_active_super_admin_and_client_managers_can_manage_requests(): void
    {
        $superAdmin = $this->user(status: 1, isSuperAdmin: true, canViewDashboard: false, canManageClients: false);
        $clientManager = $this->user(status: 1, isSuperAdmin: false, canViewDashboard: true, canManageClients: true);
        $policy = new InsuranceRequestPolicy();

        $this->assertTrue($policy->update($superAdmin, new InsuranceRequest()));
        $this->assertTrue($policy->update($clientManager, new InsuranceRequest()));
        $this->assertTrue($policy->restoreAny($clientManager));
        $this->assertTrue($policy->forceDeleteAny($superAdmin));
    }

    public function test_inactive_users_cannot_view_or_manage_requests(): void
    {
        $user = $this->user(status: 0, isSuperAdmin: true, canViewDashboard: true, canManageClients: true);
        $policy = new InsuranceRequestPolicy();

        $this->assertFalse($policy->viewAny($user));
        $this->assertFalse($policy->create($user));
        $this->assertFalse($policy->update($user, new InsuranceRequest()));
    }

    private function user(
        int $status,
        bool $isSuperAdmin,
        bool $canViewDashboard,
        bool $canManageClients,
    ): User {
        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('hasRole')->with('super_admin')->andReturn($isSuperAdmin);
        $user->shouldReceive('can')->with('access-dashboard')->andReturn($canViewDashboard);
        $user->shouldReceive('can')->with('manage-clients')->andReturn($canManageClients);
        $user->setAttribute('status', $status);

        return $user;
    }
}
