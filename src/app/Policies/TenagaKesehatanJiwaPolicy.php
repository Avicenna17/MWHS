<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TenagaKesehatanJiwa;
use App\Models\User;

class TenagaKesehatanJiwaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('view TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('update TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('delete TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('restore TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('replicate TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TenagaKesehatanJiwa $tenagakesehatanjiwa): bool
    {
        return $user->checkPermissionTo('force-delete TenagaKesehatanJiwa');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any TenagaKesehatanJiwa');
    }
}
