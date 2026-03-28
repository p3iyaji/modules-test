<?php

namespace Modules\StudentAdmission\Policies;

use App\Models\User;
use App\Enums\Role;
use Modules\StudentAdmission\Models\Application;

class ApplicationPolicy
{
    public function access(User $user)
    {
        return $user->role === Role::ADMIN;
    }

    public function viewAny(User $user)
    {
        return $this->access($user);
    }

    public function view(User $user, Application $application)
    {
        return $this->access($user);
    }

    public function create(User $user)
    {
        return $this->access($user);
    }

    public function update(User $user, Application $application)
    {
        return $this->access($user);
    }

    public function delete(User $user, Application $application)
    {
        return $this->access($user);
    }

    public function restore(User $user, Application $application)
    {
        return $this->access($user);
    }

    public function forceDelete(User $user, Application $application)
    {
        return $this->access($user);
    }
}
