<?php

namespace App\Policies;

use App\Models\Oeuvre;
use App\Models\User;
use App\Role;
use Illuminate\Auth\Access\Response;

class OeuvrePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Oeuvre $oeuvre): bool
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
    public function update(User $user, Oeuvre $oeuvre): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        $salle = $oeuvre->salle;

        if (! $salle) {
            return false;
        }

        return $user->role === Role::COMMISSAIRE
            && (int) $salle->user_id === (int) $user->id
            && (bool) $salle->editable;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Oeuvre $oeuvre): bool
    {
    if ($user->role === Role::ADMIN) {
        return true;
    }

    $salle = $oeuvre->salle;

    if (! $salle) {
        return false;
    }

    // Adapte Role::COMMISSAIRE selon le nom exact de ta case dans App\Role
    return $user->role === Role::COMMISSAIRE
        && (int) $salle->user_id === (int) $user->id
        && (bool) $salle->editable;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Oeuvre $oeuvre): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Oeuvre $oeuvre): bool
    {
        return false;
    }
}
