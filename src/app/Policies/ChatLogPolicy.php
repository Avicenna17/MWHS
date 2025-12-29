<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ChatLog;
use App\Models\User;

class ChatLogPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ChatLog');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('view ChatLog');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ChatLog');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('update ChatLog');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('delete ChatLog');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ChatLog');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('restore ChatLog');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ChatLog');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('replicate ChatLog');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ChatLog');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ChatLog $chatlog): bool
    {
        return $user->checkPermissionTo('force-delete ChatLog');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ChatLog');
    }
}
