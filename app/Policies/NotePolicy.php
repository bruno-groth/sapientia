<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Note $note): bool
    {
        return $user->tenant_id === $note->tenant_id
            && ($user->id === $note->user_id || $user->hasRole('admin'));
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'member']);
    }

    public function update(User $user, Note $note): bool
    {
        return $user->tenant_id === $note->tenant_id
            && ($user->id === $note->user_id || $user->hasRole('admin'));
    }

    public function delete(User $user, Note $note): bool
    {
        return $user->tenant_id === $note->tenant_id
            && ($user->id === $note->user_id || $user->hasRole('admin'));
    }
}
