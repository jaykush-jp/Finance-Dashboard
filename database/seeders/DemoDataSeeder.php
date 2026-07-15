<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Emi;
use App\Models\Goal;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\User;
use App\Services\SeedUserDefaults;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@finance.test'],
            [
                'name'              => 'Demo User',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'currency'          => 'INR',
                'timezone'          => 'Asia/Kolkata',
            ]
        );

        if (! $user->hasRole('user')) {
            $user->assignRole('user');
        }

        // Seed default categories + cash wallet if not already present.
        if ($user->categories()->count() === 0) {
            app(SeedUserDefaults::class)->handle($user);
        }

        // A couple of bank accounts.
        $hdfc = $user->bankAccounts()->firstOrCreate(
            ['bank_name' => 'HDFC Bank'],
            [
                'account_holder'  => 'Demo User',
                'account_number'  => '50100123456789',
                'ifsc'            => 'HDFC0001234',
                'opening_balance' => 125000,
                'current_balance' => 125000,
                'account_type'    => 'savings',
                'color'           => '#3b82f6',
                'status'          => true,
            ]
        );

        $icici = $user->bankAccounts()->firstOrCreate(
            ['bank_name' => 'ICICI Salary'],
            [
                'account_holder'  => 'Demo User',
                'account_number'  => '00112345678',
                'ifsc'            => 'ICIC0000112',
                'opening_balance' => 48000,
                'current_balance' => 48000,
                'account_type'    => 'salary',
                'color'           => '#f97316',
                'status'          => true,
            ]
        );

        $service = app(TransactionService::class);

        $incomeCats  = Category::forUser($user->id)->income()->pluck('id', 'name');
        $expenseCats = Category::forUser($user->id)->expense()->pluck('id', 'name');

        // Only generate transactions once.
        if (Transaction::forUser($user->id)->count() === 0) {
            // Six months of salary + varied expenses.
            for ($m = 5; $m >= 0; $m--) {
                $date = now()->copy()->subMonths($m);

                $service->create([
                    'user_id'         => $user->id,
                    'bank_account_id' => $icici->id,
                    'category_id'     => $incomeCats['Salary'] ?? null,
                    'type'            => 'income',
                    'amount'          => 85000,
                    'description'     => 'Monthly salary',
                    'occurred_on'     => $date->copy()->startOfMonth()->addDays(1)->format('Y-m-d'),
                    'source'          => 'manual',
                ]);

                $expenses = [
                    ['Rent', 22000], ['Food', rand(6000, 9000)], ['Electricity', rand(1200, 2600)],
                    ['Internet', 999], ['Shopping', rand(2000, 7000)], ['Travel', rand(1500, 4000)],
                    ['Entertainment', rand(500, 2500)], ['Medical', rand(0, 3000)],
                ];

                foreach ($expenses as [$cat, $amt]) {
                    if ($amt <= 0) {
                        continue;
                    }
                    $service->create([
                        'user_id'         => $user->id,
                        'bank_account_id' => $hdfc->id,
                        'category_id'     => $expenseCats[$cat] ?? null,
                        'type'            => 'expense',
                        'amount'          => $amt,
                        'description'     => $cat.' expense',
                        'occurred_on'     => $date->copy()->startOfMonth()->addDays(rand(3, 26))->format('Y-m-d'),
                        'source'          => 'manual',
                    ]);
                }
            }
        }

        // Budgets.
        foreach (['Food' => 10000, 'Shopping' => 6000, 'Travel' => 5000, 'Entertainment' => 3000] as $cat => $amt) {
            if (isset($expenseCats[$cat])) {
                Budget::firstOrCreate(
                    ['user_id' => $user->id, 'category_id' => $expenseCats[$cat], 'month' => now()->format('Y-m')],
                    ['amount' => $amt, 'period' => 'monthly', 'alert_threshold' => 80]
                );
            }
        }

        // Goals.
        Goal::firstOrCreate(['user_id' => $user->id, 'title' => 'Emergency Fund'], ['target_amount' => 300000, 'saved_amount' => 180000, 'deadline' => now()->addMonths(8)->format('Y-m-d'), 'color' => '#10b981', 'icon' => 'bi-shield-check']);
        Goal::firstOrCreate(['user_id' => $user->id, 'title' => 'Goa Vacation'], ['target_amount' => 80000, 'saved_amount' => 35000, 'deadline' => now()->addMonths(4)->format('Y-m-d'), 'color' => '#ec4899', 'icon' => 'bi-airplane']);

        // EMI.
        Emi::firstOrCreate(['user_id' => $user->id, 'loan_name' => 'Home Loan'], ['principal' => 3500000, 'interest_rate' => 8.4, 'emi_amount' => 28500, 'total_months' => 240, 'paid_months' => 36, 'next_due_date' => now()->addDays(12)->format('Y-m-d'), 'status' => 'active', 'bank_account_id' => $hdfc->id]);

        // Bills & subscriptions.
        Bill::firstOrCreate(['user_id' => $user->id, 'name' => 'Electricity Bill'], ['type' => 'bill', 'category' => 'Utilities', 'amount' => 2200, 'due_date' => now()->addDays(6)->format('Y-m-d'), 'frequency' => 'monthly', 'reminder_days' => 3]);
        Bill::firstOrCreate(['user_id' => $user->id, 'name' => 'Netflix'], ['type' => 'subscription', 'category' => 'Entertainment', 'amount' => 649, 'due_date' => now()->addDays(9)->format('Y-m-d'), 'frequency' => 'monthly', 'reminder_days' => 2]);

        // Investments.
        Investment::firstOrCreate(['user_id' => $user->id, 'name' => 'Nifty 50 Index Fund'], ['type' => 'mutual_fund', 'invested_amount' => 150000, 'current_value' => 182500, 'purchased_on' => now()->subYear()->format('Y-m-d')]);
        Investment::firstOrCreate(['user_id' => $user->id, 'name' => 'Digital Gold'], ['type' => 'gold', 'invested_amount' => 50000, 'current_value' => 58200, 'purchased_on' => now()->subMonths(8)->format('Y-m-d')]);

        $this->command->info('Demo user ready → demo@finance.test / password');
    }
}
