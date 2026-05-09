<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Book $book): bool
    {
        return $user->tenant_id === $book->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'member']);
    }

    public function update(User $user, Book $book): bool
    {
        return $user->tenant_id === $book->tenant_id
            && $user->hasRole(['admin', 'member']);
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->tenant_id === $book->tenant_id
            && $user->hasRole(['admin', 'member']);
    }

    public function forceDelete(User $user, Book $book): bool
    {
        return $user->tenant_id === $book->tenant_id
            && $user->hasRole('admin');
    }
}
