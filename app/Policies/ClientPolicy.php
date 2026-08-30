<?php

namespace App\Policies;

use App\Models\Profile;
use App\Models\User;

class ClientPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermission(['client_read', 'client_all']);
    }

    // /**
    //  * Determine whether the user can view the model.
    //  */
    public function view(User $user): bool
    {
        return $user->hasPermission(['client_read', 'client_all']);
    }

    // /**
    //  * Determine whether the user can create models.
    //  */
    public function create(User $user): bool
    {
        return $user->hasPermission(['client_create', 'client_all']);
    }

    // /**
    //  * Determine whether the user can update the model.
    //  */
    public function update(User $user): bool
    {
        return $user->hasPermission(['client_update', 'client_all']);
    }

    // /**
    //  * Determine whether the user can delete the model.
    //  */
    public function delete(User $user): bool
    {
        return $user->hasPermission(['client_delete', 'client_all']);
    }
    // public function delete(User $user, Profile $profile): bool
    // {
    //     return $user->hasPermission(['client_delete', 'client_all']);
    // }

    // /**
    //  * Determine whether the user can restore the model.
    //  */
    public function restore(User $user, Profile $profile): bool
    {
        return false;
    }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    public function forceDelete(User $user, Profile $profile): bool
    {
        return false;
    }
}
