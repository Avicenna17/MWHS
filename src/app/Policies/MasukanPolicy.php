<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Masukan;
use App\Models\User;

class MasukanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Masukan');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('view Masukan');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Masukan');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('update Masukan');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('delete Masukan');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Masukan');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('restore Masukan');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Masukan');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('replicate Masukan');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Masukan');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Masukan $masukan): bool
    {
        return $user->checkPermissionTo('force-delete Masukan');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Masukan');
    }
}
