<?php

namespace App\Policies;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TopicPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Topic $topic): bool
    {
        return $user->tenant_id === $topic->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, Topic $topic): bool
    {
        return $user->tenant_id === $topic->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function delete(User $user, Topic $topic): bool
    {
        return $user->tenant_id === $topic->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function restore(User $user, Topic $topic): bool
    {
        return $user->tenant_id === $topic->tenant_id
            && $user->hasAnyRole(['admin', 'member']);
    }

    public function forceDelete(User $user, Topic $topic): bool
    {
        return $user->hasRole('admin');
    }
}
