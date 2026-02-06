<?php

namespace App\Policies;

use App\Models\Suggestion;
use App\Models\User;

class SuggestionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Suggestion $suggestion): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Suggestion $suggestion): bool
    {
        
        return $user->id === $suggestion->user_id;
    }
    /**
     * Determine whether the user can update the model.
     */
    public function edit(User $user, Suggestion $suggestion): bool
    {
        
        return $user->id === $suggestion->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Suggestion $suggestion): bool
    {
        return $user->id === $suggestion->user_id;
    }

    public function deleteAny(User $user): bool
    {
        // If you return true here, they can bulk-delete ANY record,
        // even ones they didn't create.
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Suggestion $suggestion): bool
    {
        return $user->id === $suggestion->user_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Suggestion $suggestion): bool
    {
        return $user->id === $suggestion->user_id;
    }
}
