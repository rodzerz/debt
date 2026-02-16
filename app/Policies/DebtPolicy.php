<?php

namespace App\Policies;

use App\Models\Debt;
use App\Models\User;

class DebtPolicy
{
    /**
     * Determine whether the user can view any debts (index).
     */
    public function viewAny(User $user): bool
    {
        // user can list debts, controller already scopes to user's debts
        return true;
    }

    /**
     * Determine whether the user can view the debt.
     */
    public function view(User $user, Debt $debt): bool
    {
        return $user->id === $debt->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Debt $debt): bool
    {
        return $user->id === $debt->user_id;
    }

    public function delete(User $user, Debt $debt): bool
    {
        return $user->id === $debt->user_id;
    }
}
