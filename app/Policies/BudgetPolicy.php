<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;

class BudgetPolicy
{
    public function view(User $user, Budget $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }

    public function update(User $user, Budget $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }

    public function delete(User $user, Budget $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }
}
