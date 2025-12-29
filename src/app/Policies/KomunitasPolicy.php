<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Komunitas;
use App\Models\User;

class KomunitasPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Komunitas');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('view Komunitas');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Komunitas');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('update Komunitas');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('delete Komunitas');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Komunitas');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('restore Komunitas');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Komunitas');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('replicate Komunitas');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Komunitas');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Komunitas $komunitas): bool
    {
        return $user->checkPermissionTo('force-delete Komunitas');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Komunitas');
    }
}
