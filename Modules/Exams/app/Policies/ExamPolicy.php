<?php

namespace Modules\Exams\Policies;

use App\Enums\Role;
use App\Models\User;

class ExamPolicy
{
    public function access($user)
    {
        return $user->role === Role::TEACHER || $user->role === Role::ADMIN;
    }

    public function viewAny(User $user)
    {
        return $this->access($user);
    }

    public function view(User $user, $exam)
    {
        return $this->access($user);
    }

    public function create(User $user)
    {
        return $this->access($user);
    }

    public function update(User $user, $exam)
    {
        return $this->access($user);
    }

    public function delete(User $user, $exam)
    {
        return $this->access($user);
    }

    public function restore(User $user, $exam)
    {
        return $this->access($user);
    }

    public function forceDelete(User $user, $exam)
    {
        return $this->access($user);
    }
}
