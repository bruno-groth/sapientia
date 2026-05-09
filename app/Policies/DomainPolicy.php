<?php

namespace App\Policies;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DomainPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Domain $domain): bool
    {
        return $user->tenant_id === $domain->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, Domain $domain): bool
    {
        return $user->tenant_id === $domain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function delete(User $user, Domain $domain): bool
    {
        return $user->tenant_id === $domain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function restore(User $user, Domain $domain): bool
    {
        return $user->tenant_id === $domain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function forceDelete(User $user, Domain $domain): bool
    {
        return $user->hasRole('admin');
    }
}
