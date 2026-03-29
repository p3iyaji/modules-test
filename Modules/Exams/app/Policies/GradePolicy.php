<?php

namespace Modules\Exams\Policies;

use App\Enums\Role;
use App\Models\User;
use Modules\Exams\Models\Grade;

class GradePolicy
{
    /**
     * Determine if the user can access the grades module.
     */
    public function access(User $user): bool
    {
        return $user->role === Role::TEACHER || $user->role === Role::ADMIN;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Grade $grade): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Grade $grade): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Grade $grade): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Grade $grade): bool
    {
        return $this->access($user);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Grade $grade): bool
    {
        return $this->access($user);
    }
}
