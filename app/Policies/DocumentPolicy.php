<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\System\User;
use Illuminate\Auth\Access\Response;

class DocumentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, \App\Models\Document $document): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, \App\Models\Document $document): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function delete(User $user, \App\Models\Document $document): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function restore(User $user, \App\Models\Document $document): bool
    {
        return $user->hasRole('Company Admin') || $user->hasRole('Super Admin');
    }

    public function forceDelete(User $user, \App\Models\Document $document): bool
    {
        return $user->hasRole('Super Admin');
    }
}
