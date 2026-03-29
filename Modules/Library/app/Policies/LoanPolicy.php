<?php

namespace Modules\Library\Policies;

use Modules\Library\Models\Loan;
use App\Models\User;
use App\Enums\Role;

class LoanPolicy
{
    public function access(User $user)
    {
        return $user->role === Role::ADMIN || $user->role === Role::LIBRARIAN;
    }

    public function viewAny(User $user)
    {
        return $this->access($user);
    }

    public function view(User $user, Loan $loan)
    {
        return $this->access($user);
    }

    public function create(User $user)
    {
        return $this->access($user);
    }

    public function update(User $user, Loan $loan)
    {
        return $this->access($user);
    }

    public function delete(User $user, Loan $loan)
    {
        return $this->access($user);
    }

    public function restore(User $user, Loan $loan)
    {
        return $this->access($user);
    }

    public function forceDelete(User $user, Loan $loan)
    {
        return $this->access($user);
    }
}
