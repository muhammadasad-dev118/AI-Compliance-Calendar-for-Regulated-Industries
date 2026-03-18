<?php

namespace App\Policies;

use App\Models\Alert;
use App\Models\System\User;
use Illuminate\Auth\Access\Response;

class AlertPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, \App\Models\Alert $alert): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, \App\Models\Alert $alert): bool
    {
        return $user->hasRole('admin') || $user->hasRole('super_admin');
    }

    public function delete(User $user, \App\Models\Alert $alert): bool
    {
        return $user->hasRole('admin') || $user->hasRole('super_admin');
    }

    public function restore(User $user, \App\Models\Alert $alert): bool
    {
        return $user->hasRole('admin') || $user->hasRole('super_admin');
    }

    public function forceDelete(User $user, \App\Models\Alert $alert): bool
    {
        return $user->hasRole('super_admin');
    }
}
