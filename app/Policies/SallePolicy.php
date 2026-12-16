<?php

namespace App\Policies;

use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Auth\Access\Response;

class SallePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === Role::ADMIN || $user->role === Role::COMMISSAIRE;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Salle $salle): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === Role::ADMIN || $user->role === Role::COMMISSAIRE;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN || ($user->role === Role::COMMISSAIRE && $salle->editable && $salle->user_id === $user->id);

    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN || ($user->role === Role::COMMISSAIRE && $salle->user_id === $user->id);
    }

    // Choisir la salle d'entrée (#12) : réservé à l'admin et aux commissaires (#48)
    public function entree(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN || $user->role === Role::COMMISSAIRE;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Salle $salle): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Salle $salle): bool
    {
        return false;
    }

    public function verrouiller(User $user, Salle $salle): bool
    {
        return $user->role === Role::ADMIN;
    }
}
