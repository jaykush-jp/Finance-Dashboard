<?php

namespace App\Policies;

use App\Models\Transfer;
use App\Models\User;

class TransferPolicy
{
    public function view(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function update(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }

    public function delete(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->id;
    }
}
