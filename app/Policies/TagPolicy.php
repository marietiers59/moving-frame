<?php

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;
use App\Role;

/**
 * Règles d'accès aux tags (#23) : seul l'administrateur gère les tags.
 */
class TagPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === Role::ADMIN;
    }

    public function create(User $user): bool
    {
        return $user->role === Role::ADMIN;
    }

    public function update(User $user, Tag $tag): bool
    {
        return $user->role === Role::ADMIN;
    }

    public function delete(User $user, Tag $tag): bool
    {
        return $user->role === Role::ADMIN;
    }
}
