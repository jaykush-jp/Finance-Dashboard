<?php

namespace App\Policies;

use App\Models\BankAccount;
use App\Models\User;

class BankAccountPolicy
{
    public function view(User $user, BankAccount $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function update(User $user, BankAccount $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function delete(User $user, BankAccount $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }
}
