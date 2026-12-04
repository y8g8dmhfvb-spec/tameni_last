<?php

namespace App\Policies;

use App\Models\InsuranceRequest;
use App\Models\User;

class InsuranceRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->hasDashboardAccess($user);
    }

    public function view(User $user, InsuranceRequest $insuranceRequest): bool
    {
        return $this->hasDashboardAccess($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageRequests($user);
    }

    public function update(User $user, InsuranceRequest $insuranceRequest): bool
    {
        return $this->canManageRequests($user);
    }

    public function delete(User $user, InsuranceRequest $insuranceRequest): bool
    {
        return $this->canManageRequests($user);
    }

    public function deleteAny(User $user): bool
    {
        return $this->canManageRequests($user);
    }

    public function restore(User $user, InsuranceRequest $insuranceRequest): bool
    {
        return $this->canManageRequests($user);
    }

    public function restoreAny(User $user): bool
    {
        return $this->canManageRequests($user);
    }

    public function forceDelete(User $user, InsuranceRequest $insuranceRequest): bool
    {
        return $this->canManageRequests($user);
    }

    public function forceDeleteAny(User $user): bool
    {
        return $this->canManageRequests($user);
    }

    private function hasDashboardAccess(User $user): bool
    {
        return (int) $user->status === 1
            && ($user->hasRole('super_admin') || $user->can('access-dashboard'));
    }

    private function canManageRequests(User $user): bool
    {
        return (int) $user->status === 1
            && ($user->hasRole('super_admin') || $user->can('manage-clients'));
    }
}
