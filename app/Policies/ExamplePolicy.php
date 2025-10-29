<?php

namespace App\Policies;

use App\Models\User;

/**
 * Example Policy - This demonstrates how to use policies with Spatie permissions.
 * 
 * When creating policies for your modules, you can:
 * 1. Use Spatie permissions: $user->can('permission name')
 * 2. Use roles: $user->hasRole('admin')
 * 3. Combine both: $user->hasAnyRole(['admin']) || $user->can('permission name')
 * 
 * Example usage in controllers:
 * $this->authorize('view', $pharmaceutical);
 * 
 * Example usage in routes:
 * Route::get('/pharmaceuticals', [PharmaceuticalController::class, 'index'])
 *     ->middleware('can:read pharmaceuticals');
 */
class ExamplePolicy
{
    /**
     * Determine if the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Example: Check if user has the 'read pharmaceuticals' permission
        return $user->can('read pharmaceuticals') || $user->hasRole('admin');
    }

    /**
     * Determine if the user can view the model.
     */
    public function view(User $user, $model): bool
    {
        return $user->can('read pharmaceuticals') || $user->hasRole('admin');
    }

    /**
     * Determine if the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create pharmaceuticals') || $user->hasRole('admin');
    }

    /**
     * Determine if the user can update the model.
     */
    public function update(User $user, $model): bool
    {
        return $user->can('update pharmaceuticals') || $user->hasRole('admin');
    }

    /**
     * Determine if the user can delete the model.
     */
    public function delete(User $user, $model): bool
    {
        return $user->can('delete pharmaceuticals') || $user->hasRole('admin');
    }

    /**
     * Determine if the user can restore the model.
     */
    public function restore(User $user, $model): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine if the user can permanently delete the model.
     */
    public function forceDelete(User $user, $model): bool
    {
        return $user->hasRole('admin');
    }
}
