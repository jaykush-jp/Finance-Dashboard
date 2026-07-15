<?php

namespace App\Policies;

use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function view(User $user, Transaction $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function update(User $user, Transaction $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function delete(User $user, Transaction $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }
}
