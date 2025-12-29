<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\HeroSlide;
use App\Models\User;

class HeroSlidePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any HeroSlide');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('view HeroSlide');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create HeroSlide');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('update HeroSlide');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('delete HeroSlide');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any HeroSlide');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('restore HeroSlide');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any HeroSlide');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('replicate HeroSlide');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder HeroSlide');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, HeroSlide $heroslide): bool
    {
        return $user->checkPermissionTo('force-delete HeroSlide');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any HeroSlide');
    }
}
