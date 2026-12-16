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
        return $this->peutGerer($user, $oeuvre);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Oeuvre $oeuvre): bool
    {
        return $this->peutGerer($user, $oeuvre);
    }

    // Admin : toutes les œuvres. Commissaire : les œuvres de ses salles modifiables,
    // ou celles qu'il a créées sans salle.
    private function peutGerer(User $user, Oeuvre $oeuvre): bool
    {
        if ($user->role === Role::ADMIN) {
            return true;
        }

        if ($user->role !== Role::COMMISSAIRE) {
            return false;
        }

        $salle = $oeuvre->salle;

        if (! $salle) {
            return (int) $oeuvre->user_id === (int) $user->id;
        }

        return (int) $salle->user_id === (int) $user->id && (bool) $salle->editable;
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

    public function expose(User $user, Oeuvre $oeuvre, Salle $salle): bool
    {
        // L'œuvre ne doit pas déjà être exposée dans une salle
        if (! is_null($oeuvre->salle_id)) {
            return false;
        }

        if ($user->role === Role::ADMIN) {
            return true;
        }

        // Adapte Role::COMMISSAIRE selon ta classe/enum App\Role
        return $user->role === Role::COMMISSAIRE
            && (int) $salle->user_id === (int) $user->id
            && (bool) $salle->editable;
    }

    public function removeFromSalle(User $user, Oeuvre $oeuvre): bool
    {
        $salle = $oeuvre->salle;

        if (! $salle) {
            return false;
        }

        if ($user->role === Role::ADMIN) {
            return true;
        }

        return $user->role === Role::COMMISSAIRE
            && (int) $salle->user_id === (int) $user->id
            && (bool) $salle->editable;
    }
}
