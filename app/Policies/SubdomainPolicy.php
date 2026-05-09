<?php

namespace App\Policies;

use App\Models\Subdomain;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubdomainPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Subdomain $subdomain): bool
    {
        return $user->tenant_id === $subdomain->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, Subdomain $subdomain): bool
    {
        return $user->tenant_id === $subdomain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function delete(User $user, Subdomain $subdomain): bool
    {
        return $user->tenant_id === $subdomain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function restore(User $user, Subdomain $subdomain): bool
    {
        return $user->tenant_id === $subdomain->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function forceDelete(User $user, Subdomain $subdomain): bool
    {
        return $user->hasRole('admin');
    }
}
