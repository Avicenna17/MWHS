<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UnitFasilitas;
use App\Models\User;

class UnitFasilitasPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UnitFasilitas');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('view UnitFasilitas');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UnitFasilitas');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('update UnitFasilitas');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('delete UnitFasilitas');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UnitFasilitas');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('restore UnitFasilitas');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UnitFasilitas');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('replicate UnitFasilitas');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UnitFasilitas');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UnitFasilitas $unitfasilitas): bool
    {
        return $user->checkPermissionTo('force-delete UnitFasilitas');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UnitFasilitas');
    }
}
