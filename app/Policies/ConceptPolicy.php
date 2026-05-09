<?php

namespace App\Policies;

use App\Models\Concept;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ConceptPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Concept $concept): bool
    {
        return $user->tenant_id === $concept->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, Concept $concept): bool
    {
        return $user->tenant_id === $concept->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function delete(User $user, Concept $concept): bool
    {
        return $user->tenant_id === $concept->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function restore(User $user, Concept $concept): bool
    {
        return $user->tenant_id === $concept->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function forceDelete(User $user, Concept $concept): bool
    {
        return $user->hasRole('admin');
    }
}
