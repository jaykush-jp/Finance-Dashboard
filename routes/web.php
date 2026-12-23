<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CashWalletController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmiController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SharedAccessController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
})->name('welcome');

/* -------------------------------------------------------------------------- */
/* Guest routes                                                               */
/* -------------------------------------------------------------------------- */
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

/* -------------------------------------------------------------------------- */
/* Authenticated routes                                                       */
/* -------------------------------------------------------------------------- */
Route::middleware('auth')->group(function () {
    // Email verification
    Route::get('verify-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')->name('verification.send');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/charts', [DashboardController::class, 'charts'])->name('dashboard.charts');

    // Banks
    Route::resource('banks', BankAccountController::class)->except(['create', 'edit']);

    // Cash wallet
    Route::get('cash', [CashWalletController::class, 'index'])->name('cash.index');
    Route::post('cash/add', [CashWalletController::class, 'addCash'])->name('cash.add');

    // Exports (respect current filters via query string)
    Route::get('export/transactions/excel', [ExportController::class, 'excel'])->name('export.excel');
    Route::get('export/transactions/pdf', [ExportController::class, 'pdf'])->name('export.pdf');

    // Transactions (income/expense share the controller, filtered by ?type=)
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('income', [TransactionController::class, 'index'])->defaults('type', 'income')->name('income.index');
    Route::get('expense', [TransactionController::class, 'index'])->defaults('type', 'expense')->name('expense.index');
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::put('transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // Transfers
    Route::get('transfers', [TransferController::class, 'index'])->name('transfers.index');
    Route::post('transfers', [TransferController::class, 'store'])->name('transfers.store');
    Route::delete('transfers/{transfer}', [TransferController::class, 'destroy'])->name('transfers.destroy');

    // Budgets
    Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('budgets', [BudgetController::class, 'store'])->name('budgets.store');
    Route::delete('budgets/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Goals
    Route::get('goals', [GoalController::class, 'index'])->name('goals.index');
    Route::post('goals', [GoalController::class, 'store'])->name('goals.store');
    Route::put('goals/{goal}', [GoalController::class, 'update'])->name('goals.update');
    Route::delete('goals/{goal}', [GoalController::class, 'destroy'])->name('goals.destroy');

    // EMIs
    Route::get('emi', [EmiController::class, 'index'])->name('emi.index');
    Route::post('emi', [EmiController::class, 'store'])->name('emi.store');
    Route::delete('emi/{emi}', [EmiController::class, 'destroy'])->name('emi.destroy');

    // Bills & subscriptions
    Route::get('bills', [BillController::class, 'index'])->name('bills.index');
    Route::post('bills', [BillController::class, 'store'])->name('bills.store');
    Route::patch('bills/{bill}/paid', [BillController::class, 'markPaid'])->name('bills.paid');
    Route::delete('bills/{bill}', [BillController::class, 'destroy'])->name('bills.destroy');

    // Investments
    Route::get('investments', [InvestmentController::class, 'index'])->name('investments.index');
    Route::post('investments', [InvestmentController::class, 'store'])->name('investments.store');
    Route::delete('investments/{investment}', [InvestmentController::class, 'destroy'])->name('investments.destroy');

    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Settings
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('settings/activity', [SettingsController::class, 'activity'])->name('settings.activity');

    // Shared access (joint finances) — primary account manages members
    Route::get('shared-access', [SharedAccessController::class, 'index'])->name('shared-access.index');
    Route::post('shared-access', [SharedAccessController::class, 'store'])->name('shared-access.store');
    Route::delete('shared-access/{member}', [SharedAccessController::class, 'destroy'])->name('shared-access.destroy');
});
