<?php

namespace App\Policies;

use App\Models\Transfer;
use App\Models\User;

class TransferPolicy
{
    public function view(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }

    public function update(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }

    public function delete(User $user, Transfer $model): bool
    {
        return (int) $model->user_id === (int) $user->dataOwnerId();
    }
}
