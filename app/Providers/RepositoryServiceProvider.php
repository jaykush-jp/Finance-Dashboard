<?php

namespace App\Providers;

use App\Repositories\BankAccountRepository;
use App\Repositories\TransactionRepository;
use App\Services\DashboardService;
use App\Services\TransactionService;
use App\Services\TransferService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $singletons = [
        TransactionService::class => TransactionService::class,
        TransferService::class    => TransferService::class,
    ];

    public function register(): void
    {
        $this->app->bind(BankAccountRepository::class, fn () => new BankAccountRepository(new \App\Models\BankAccount));
        $this->app->bind(TransactionRepository::class, fn () => new TransactionRepository(new \App\Models\Transaction));
    }

    public function boot(): void
    {
        //
    }
}
