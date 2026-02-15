<?php

namespace App\Policies;

use App\Models\Contribution;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContributionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any contributions.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view-contributions');
    }

    /**
     * Determine whether the user can view the contribution.
     */
    public function view(User $user, Contribution $contribution): bool
    {
        return $user->can('view-contributions');
    }

    /**
     * Determine whether the user can create contributions.
     */
    public function create(User $user): bool
    {
        return $user->can('create-contributions');
    }

    /**
     * Determine whether the user can update the contribution.
     */
    public function update(User $user, Contribution $contribution): bool
    {
        return $user->can('edit-contributions');
    }

    /**
     * Determine whether the user can delete the contribution.
     */
    public function delete(User $user, Contribution $contribution): bool
    {
        return $user->can('delete-contributions');
    }

    /**
     * Determine whether the user can restore the contribution.
     */
    public function restore(User $user, Contribution $contribution): bool
    {
        return $user->can('delete-contributions');
    }

    /**
     * Determine whether the user can permanently delete the contribution.
     */
    public function forceDelete(User $user, Contribution $contribution): bool
    {
        return $user->can('delete-contributions');
    }
}