<?php

namespace App\Policies;

use App\Models\System\User;
use App\Models\Truck;
use Illuminate\Auth\Access\Response;

class TruckPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Truck $truck): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Truck $truck): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function delete(User $user, Truck $truck): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function restore(User $user, Truck $truck): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function forceDelete(User $user, Truck $truck): bool
    {
        return $user->hasRole('Super Admin');
    }
}
