<?php

use Illuminate\Support\Carbon;

if (! function_exists('money')) {
    /**
     * Format an amount as a currency string using the app currency symbol.
     */
    function money(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $amount = (float) ($amount ?? 0);
        $formatted = number_format($amount, 2);

        if (! $withSymbol) {
            return $formatted;
        }

        return config('app.currency_symbol', '₹').$formatted;
    }
}

if (! function_exists('money_short')) {
    /**
     * Compact money formatting (e.g. ₹1.2L, ₹3.4Cr) for dashboard cards.
     */
    function money_short(float|int|string|null $amount): string
    {
        $amount = (float) ($amount ?? 0);
        $symbol = config('app.currency_symbol', '₹');
        $abs = abs($amount);
        $sign = $amount < 0 ? '-' : '';

        return match (true) {
            $abs >= 1_00_00_000 => $sign.$symbol.round($abs / 1_00_00_000, 2).'Cr',
            $abs >= 1_00_000    => $sign.$symbol.round($abs / 1_00_000, 2).'L',
            $abs >= 1_000       => $sign.$symbol.round($abs / 1_000, 1).'K',
            default             => $sign.$symbol.number_format($abs, 2),
        };
    }
}

if (! function_exists('mask_account')) {
    /**
     * Mask an account number, keeping only the last 4 digits visible.
     */
    function mask_account(?string $number): string
    {
        if (blank($number)) {
            return '';
        }

        $number = preg_replace('/\s+/', '', $number);
        $last4 = substr($number, -4);

        return str_repeat('•', max(strlen($number) - 4, 0)).$last4;
    }
}

if (! function_exists('percent')) {
    /**
     * Safe percentage helper. Returns a value clamped between 0 and $cap.
     */
    function percent(float|int $part, float|int $whole, float $cap = 100): float
    {
        if ($whole == 0) {
            return 0;
        }

        return min(round(($part / $whole) * 100, 1), $cap);
    }
}

if (! function_exists('financial_health_score')) {
    /**
     * Compute a 0-100 financial health score from key ratios.
     *
     * @param  array{savings_rate?:float,expense_ratio?:float,emergency_months?:float,debt_ratio?:float}  $metrics
     */
    function financial_health_score(array $metrics): int
    {
        $savingsRate     = (float) ($metrics['savings_rate'] ?? 0);      // 0-100
        $expenseRatio    = (float) ($metrics['expense_ratio'] ?? 100);   // 0-100 (lower better)
        $emergencyMonths = (float) ($metrics['emergency_months'] ?? 0);  // months of expenses saved
        $debtRatio       = (float) ($metrics['debt_ratio'] ?? 0);        // 0-100 (lower better)

        $savingsScore   = min($savingsRate / 30 * 30, 30);          // up to 30 pts
        $expenseScore   = max(0, 25 - ($expenseRatio / 100 * 25));  // up to 25 pts
        $emergencyScore = min($emergencyMonths / 6 * 25, 25);       // up to 25 pts
        $debtScore      = max(0, 20 - ($debtRatio / 100 * 20));     // up to 20 pts

        return (int) round($savingsScore + $expenseScore + $emergencyScore + $debtScore);
    }
}

if (! function_exists('month_range')) {
    /**
     * Return [start, end] Carbon instances for the current (or given) month.
     *
     * @return array{0:Carbon,1:Carbon}
     */
    function month_range(?Carbon $date = null): array
    {
        $date ??= now();

        return [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()];
    }
}
