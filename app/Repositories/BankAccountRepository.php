<?php

namespace App\Repositories;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Collection;

class BankAccountRepository extends BaseRepository
{
    public function __construct(BankAccount $model)
    {
        parent::__construct($model);
    }

    public function banksForUser(int $userId): Collection
    {
        return BankAccount::forUser($userId)->banks()->orderBy('bank_name')->get();
    }

    public function cashForUser(int $userId): ?BankAccount
    {
        return BankAccount::forUser($userId)->cash()->first();
    }

    public function activeSelectList(int $userId): Collection
    {
        return BankAccount::forUser($userId)->active()->orderBy('bank_name')->get(['id', 'bank_name', 'current_balance', 'is_cash']);
    }
}
