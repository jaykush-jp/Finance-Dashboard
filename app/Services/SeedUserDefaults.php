<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\User;

/**
 * Bootstraps a newly registered user with sensible defaults: an income and
 * expense category set, plus a Cash wallet so transactions work immediately.
 */
class SeedUserDefaults
{
    /** @var array<int,string> */
    protected array $incomeCategories = [
        'Salary', 'Freelancing', 'Business', 'Interest', 'Refund',
        'Bonus', 'Cashback', 'Commission', 'Rental', 'Other',
    ];

    /** @var array<int,string> */
    protected array $expenseCategories = [
        'Food', 'Travel', 'Petrol', 'Electricity', 'Water Bill', 'Internet',
        'Mobile Recharge', 'Shopping', 'Medical', 'Medicine', 'Education',
        'Rent', 'EMI', 'Loan', 'Insurance', 'Entertainment', 'Investment',
        'Family', 'Personal', 'Office', 'Business', 'Other',
    ];

    protected array $palette = [
        '#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', '#f97316', '#f59e0b',
        '#10b981', '#14b8a6', '#06b6d4', '#3b82f6', '#a855f7', '#84cc16',
    ];

    public function handle(User $user): void
    {
        $order = 0;
        foreach ($this->incomeCategories as $name) {
            Category::create([
                'user_id'    => $user->id,
                'name'       => $name,
                'type'       => Category::TYPE_INCOME,
                'color'      => $this->palette[$order % count($this->palette)],
                'is_system'  => true,
                'sort_order' => $order++,
            ]);
        }

        $order = 0;
        foreach ($this->expenseCategories as $name) {
            Category::create([
                'user_id'    => $user->id,
                'name'       => $name,
                'type'       => Category::TYPE_EXPENSE,
                'color'      => $this->palette[$order % count($this->palette)],
                'is_system'  => true,
                'sort_order' => $order++,
            ]);
        }

        BankAccount::create([
            'user_id'         => $user->id,
            'bank_name'       => 'Cash Wallet',
            'account_holder'  => $user->name,
            'opening_balance' => 0,
            'current_balance' => 0,
            'account_type'    => BankAccount::TYPE_CASH,
            'is_cash'         => true,
            'status'          => true,
            'color'           => '#10b981',
        ]);
    }
}
