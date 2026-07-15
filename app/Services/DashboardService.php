<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Bill;
use App\Models\Emi;
use App\Models\Goal;
use App\Models\Investment;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Builds every metric, card value and chart dataset shown on the dashboard.
 * All queries are scoped to a single user and kept index-friendly.
 */
class DashboardService
{
    public function __construct(protected int $userId)
    {
    }

    public static function for(int $userId): self
    {
        return new self($userId);
    }

    /* ------------------------------------------------------------------ */
    /* Top cards                                                           */
    /* ------------------------------------------------------------------ */

    /**
     * @return array<string,float|int>
     */
    public function cards(): array
    {
        [$monthStart, $monthEnd] = month_range();

        $bankBalance = (float) BankAccount::forUser($this->userId)->banks()->active()->sum('current_balance');
        $cashBalance = (float) BankAccount::forUser($this->userId)->cash()->sum('current_balance');

        $monthlyIncome  = $this->sum(Transaction::TYPE_INCOME, $monthStart, $monthEnd);
        $monthlyExpense = $this->sum(Transaction::TYPE_EXPENSE, $monthStart, $monthEnd);

        $today     = now()->startOfDay();
        $weekStart = now()->startOfWeek();

        return [
            'total_balance'    => $bankBalance + $cashBalance,
            'cash_balance'     => $cashBalance,
            'bank_balance'     => $bankBalance,
            'monthly_income'   => $monthlyIncome,
            'monthly_expense'  => $monthlyExpense,
            'savings'          => max($monthlyIncome - $monthlyExpense, 0),
            'investments'      => (float) Investment::forUser($this->userId)->sum('current_value'),
            'pending_bills'    => (float) Bill::forUser($this->userId)->where('is_paid', false)->sum('amount'),
            'upcoming_emi'     => (float) Emi::forUser($this->userId)->where('status', 'active')->sum('emi_amount'),
            'credit_card_due'  => (float) BankAccount::forUser($this->userId)
                                        ->where('account_type', BankAccount::TYPE_CREDIT_CARD)
                                        ->sum(DB::raw('ABS(LEAST(current_balance, 0))')),
            'today_expense'    => $this->sum(Transaction::TYPE_EXPENSE, $today, now()->endOfDay()),
            'week_expense'     => $this->sum(Transaction::TYPE_EXPENSE, $weekStart, now()->endOfWeek()),
            'month_expense'    => $monthlyExpense,
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Charts                                                              */
    /* ------------------------------------------------------------------ */

    /**
     * Monthly income vs expense for the trailing 12 months.
     *
     * @return array{labels:array<int,string>,income:array<int,float>,expense:array<int,float>}
     */
    public function incomeVsExpense(int $months = 12): array
    {
        $labels = $income = $expense = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->copy()->subMonths($i);
            [$start, $end] = month_range($month);

            $labels[]  = $month->format('M Y');
            $income[]  = $this->sum(Transaction::TYPE_INCOME, $start, $end);
            $expense[] = $this->sum(Transaction::TYPE_EXPENSE, $start, $end);
        }

        return compact('labels', 'income', 'expense');
    }

    /**
     * Expense breakdown by category for the current month.
     *
     * @return array{labels:array<int,string>,data:array<int,float>,colors:array<int,string>}
     */
    public function expenseByCategory(): array
    {
        [$start, $end] = month_range();

        $rows = Transaction::forUser($this->userId)
            ->expense()
            ->between($start, $end)
            ->with('category')
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => $r->category?->name ?? 'Uncategorized')->all(),
            'data'   => $rows->map(fn ($r) => (float) $r->total)->all(),
            'colors' => $rows->map(fn ($r) => $r->category?->color ?? '#94a3b8')->all(),
        ];
    }

    /**
     * Balance held in each bank account.
     *
     * @return array{labels:array<int,string>,data:array<int,float>,colors:array<int,string>}
     */
    public function bankWiseBalance(): array
    {
        $accounts = BankAccount::forUser($this->userId)->active()->get();

        return [
            'labels' => $accounts->pluck('bank_name')->all(),
            'data'   => $accounts->map(fn ($a) => (float) $a->current_balance)->all(),
            'colors' => $accounts->pluck('color')->all(),
        ];
    }

    /**
     * Cumulative savings (income - expense) trend over trailing months.
     *
     * @return array{labels:array<int,string>,data:array<int,float>}
     */
    public function savingsTrend(int $months = 12): array
    {
        $data = $this->incomeVsExpense($months);
        $running = 0;
        $trend = [];

        foreach ($data['labels'] as $i => $label) {
            $running += $data['income'][$i] - $data['expense'][$i];
            $trend[] = round($running, 2);
        }

        return ['labels' => $data['labels'], 'data' => $trend];
    }

    /* ------------------------------------------------------------------ */
    /* Lists & progress                                                    */
    /* ------------------------------------------------------------------ */

    public function latestTransactions(int $limit = 8): Collection
    {
        return Transaction::forUser($this->userId)
            ->with(['bankAccount', 'category'])
            ->latest('occurred_on')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    public function upcomingPayments(int $days = 30): Collection
    {
        $until = now()->copy()->addDays($days);

        return Bill::forUser($this->userId)
            ->where('is_paid', false)
            ->whereBetween('due_date', [now()->startOfDay(), $until])
            ->orderBy('due_date')
            ->get();
    }

    public function goalsProgress(): Collection
    {
        return Goal::forUser($this->userId)
            ->where('is_completed', false)
            ->orderBy('deadline')
            ->limit(5)
            ->get();
    }

    /**
     * @return array<string,mixed>
     */
    public function financialHealth(): array
    {
        [$start, $end] = month_range();
        $income  = $this->sum(Transaction::TYPE_INCOME, $start, $end);
        $expense = $this->sum(Transaction::TYPE_EXPENSE, $start, $end);

        $savingsRate  = percent(max($income - $expense, 0), max($income, 1));
        $expenseRatio = percent($expense, max($income, 1));

        $totalBalance = (float) BankAccount::forUser($this->userId)->active()->sum('current_balance');
        $emergencyMonths = $expense > 0 ? round($totalBalance / $expense, 1) : 6;

        $debt = (float) Emi::forUser($this->userId)->where('status', 'active')->sum(DB::raw('emi_amount * (total_months - paid_months)'));
        $debtRatio = percent($debt, max($totalBalance + $debt, 1));

        $score = financial_health_score([
            'savings_rate'     => $savingsRate,
            'expense_ratio'    => $expenseRatio,
            'emergency_months' => $emergencyMonths,
            'debt_ratio'       => $debtRatio,
        ]);

        return [
            'score'            => $score,
            'savings_rate'     => $savingsRate,
            'expense_ratio'    => $expenseRatio,
            'emergency_months' => $emergencyMonths,
        ];
    }

    /* ------------------------------------------------------------------ */

    protected function sum(string $type, Carbon $start, Carbon $end): float
    {
        return (float) Transaction::forUser($this->userId)
            ->where('type', $type)
            ->between($start, $end)
            ->sum('amount');
    }
}
