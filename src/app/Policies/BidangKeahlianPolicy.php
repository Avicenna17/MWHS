<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\BidangKeahlian;
use App\Models\User;

class BidangKeahlianPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any BidangKeahlian');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('view BidangKeahlian');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create BidangKeahlian');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('update BidangKeahlian');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('delete BidangKeahlian');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any BidangKeahlian');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('restore BidangKeahlian');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any BidangKeahlian');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('replicate BidangKeahlian');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder BidangKeahlian');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BidangKeahlian $bidangkeahlian): bool
    {
        return $user->checkPermissionTo('force-delete BidangKeahlian');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any BidangKeahlian');
    }
}
