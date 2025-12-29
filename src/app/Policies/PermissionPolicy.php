<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Permission;

class PermissionPolicy
{
    /**
     * View list permission
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * View detail permission
     */
    public function view(User $user, Permission $permission): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * Create permission
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * Update permission
     */
    public function update(User $user, Permission $permission): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * Delete permission
     */
    public function delete(User $user, Permission $permission): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * Restore permission
     */
    public function restore(User $user, Permission $permission): bool
    {
        return $user->hasRole('Master Admin');
    }

    /**
     * Force delete permission
     */
    public function forceDelete(User $user, Permission $permission): bool
    {
        return $user->hasRole('Master Admin');
    }
}
