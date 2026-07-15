<?php

namespace App\Providers;

use App\Models\BankAccount;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Policies\BankAccountPolicy;
use App\Policies\BudgetPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\TransferPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(BankAccount::class, BankAccountPolicy::class);
        Gate::policy(Transaction::class, TransactionPolicy::class);
        Gate::policy(Transfer::class, TransferPolicy::class);
        Gate::policy(Budget::class, BudgetPolicy::class);

        Gate::before(fn ($user) => $user->hasRole('admin') ? true : null);
    }
}
