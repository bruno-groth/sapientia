<?php

namespace App\Policies;

use App\Models\StudySession;
use App\Models\User;

class StudySessionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, StudySession $session): bool
    {
        return $user->tenant_id === $session->tenant_id
            && ($user->id === $session->user_id || $user->hasRole('admin'));
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'member']);
    }

    public function update(User $user, StudySession $session): bool
    {
        return $user->tenant_id === $session->tenant_id
            && ($user->id === $session->user_id || $user->hasRole('admin'));
    }

    public function delete(User $user, StudySession $session): bool
    {
        return $user->tenant_id === $session->tenant_id
            && ($user->id === $session->user_id || $user->hasRole('admin'));
    }
}
