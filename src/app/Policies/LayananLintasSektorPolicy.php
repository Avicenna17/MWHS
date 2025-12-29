<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\LayananLintasSektor;
use App\Models\User;

class LayananLintasSektorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any LayananLintasSektor');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('view LayananLintasSektor');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create LayananLintasSektor');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('update LayananLintasSektor');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('delete LayananLintasSektor');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any LayananLintasSektor');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('restore LayananLintasSektor');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any LayananLintasSektor');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('replicate LayananLintasSektor');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder LayananLintasSektor');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LayananLintasSektor $layananlintassektor): bool
    {
        return $user->checkPermissionTo('force-delete LayananLintasSektor');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any LayananLintasSektor');
    }
}
