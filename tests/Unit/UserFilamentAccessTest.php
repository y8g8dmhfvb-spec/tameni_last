<?php

namespace Tests\Unit;

use App\Models\User;
use Filament\Panel;
use Mockery;
use Tests\TestCase;

class UserFilamentAccessTest extends TestCase
{
    public function test_only_active_users_with_admin_role_or_dashboard_permission_can_access_the_panel(): void
    {
        $panel = Mockery::mock(Panel::class);

        $superAdmin = $this->user(status: 1, isSuperAdmin: true, canAccessDashboard: false);
        $dashboardUser = $this->user(status: 1, isSuperAdmin: false, canAccessDashboard: true);
        $inactiveSuperAdmin = $this->user(status: 0, isSuperAdmin: true, canAccessDashboard: false);
        $unauthorizedUser = $this->user(status: 1, isSuperAdmin: false, canAccessDashboard: false);

        $this->assertTrue($superAdmin->canAccessPanel($panel));
        $this->assertTrue($dashboardUser->canAccessPanel($panel));
        $this->assertFalse($inactiveSuperAdmin->canAccessPanel($panel));
        $this->assertFalse($unauthorizedUser->canAccessPanel($panel));
    }

    private function user(int $status, bool $isSuperAdmin, bool $canAccessDashboard): User
    {
        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('hasRole')
            ->with('super_admin')
            ->andReturn($isSuperAdmin);
        $user->shouldReceive('can')
            ->with('access-dashboard')
            ->andReturn($canAccessDashboard);
        $user->setAttribute('status', $status);

        return $user;
    }
}
