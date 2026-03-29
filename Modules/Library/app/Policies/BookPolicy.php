<?php

namespace Modules\Library\Policies;

use Modules\Library\Models\Book;
use App\Models\User;
use App\Enums\Role;

class BookPolicy
{
    public function access(User $user): bool
    {
        return $user->role === Role::ADMIN || $user->role === Role::LIBRARIAN;
    }

    public function viewAny(User $user): bool
    {
        return $this->access($user);
    }

    public function view(User $user, Book $book): bool
    {
        return $this->access($user);
    }

    public function create(User $user): bool
    {
        return $this->access($user);
    }

    public function update(User $user, Book $book): bool
    {
        return $this->access($user);
    }

    public function delete(User $user, Book $book): bool
    {
        return $this->access($user);
    }

    public function restore(User $user, Book $book): bool
    {
        return $this->access($user);
    }

    public function forceDelete(User $user, Book $book): bool
    {
        return $this->access($user);
    }
}
