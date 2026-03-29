<?php

namespace Modules\StudentAdmission\Policies;

use App\Enums\Role;
use App\Models\User;

class StudentPolicy
{

    public function access(User $user)
    {
        return $user->role === Role::TEACHER || $user->role === Role::ADMIN;
    }

    public function viewAny(User $user)
    {
        return $this->access($user);
    }

    public function view(User $user)
    {
        return $this->access($user);
    }

    public function create(User $user)
    {
        return $this->access($user);
    }

    public function update(User $user)
    {
        return $this->access($user);
    }

    public function delete(User $user)
    {
        return $this->access($user);
    }

    public function restore(User $user)
    {
        return $this->access($user);
    }

    public function forceDelete(User $user)
    {
        return $this->access($user);
    }
}
