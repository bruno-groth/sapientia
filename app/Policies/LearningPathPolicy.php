<?php

namespace App\Policies;

use App\Models\LearningPath;
use App\Models\User;

class LearningPathPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, LearningPath $learningPath): bool
    {
        return $user->tenant_id === $learningPath->tenant_id
            && ($user->id === $learningPath->user_id || $user->hasRole('admin'));
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'member']);
    }

    public function update(User $user, LearningPath $learningPath): bool
    {
        return $user->tenant_id === $learningPath->tenant_id
            && ($user->id === $learningPath->user_id || $user->hasRole('admin'));
    }

    public function delete(User $user, LearningPath $learningPath): bool
    {
        return $user->tenant_id === $learningPath->tenant_id
            && ($user->id === $learningPath->user_id || $user->hasRole('admin'));
    }
}
