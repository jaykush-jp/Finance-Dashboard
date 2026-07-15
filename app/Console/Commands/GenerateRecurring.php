<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Console\Command;

class GenerateRecurring extends Command
{
    protected $signature = 'app:generate-recurring';

    protected $description = 'Create this month\'s copies of transactions marked as recurring.';

    public function handle(TransactionService $service): int
    {
        $monthStart = now()->startOfMonth();
        $count = 0;

        // Find recurring templates from previous months that haven't been
        // copied into the current month yet.
        Transaction::where('is_recurring', true)
            ->whereDate('occurred_on', '<', $monthStart)
            ->chunkById(200, function ($templates) use ($service, $monthStart, &$count) {
                foreach ($templates as $tpl) {
                    $targetDate = $monthStart->copy()->addDays(min((int) $tpl->occurred_on->format('d') - 1, 27));

                    // Skip if a recurring copy already exists this month.
                    $exists = Transaction::where('user_id', $tpl->user_id)
                        ->where('bank_account_id', $tpl->bank_account_id)
                        ->where('amount', $tpl->amount)
                        ->where('description', $tpl->description)
                        ->whereYear('occurred_on', $monthStart->year)
                        ->whereMonth('occurred_on', $monthStart->month)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $service->create([
                        'user_id'         => $tpl->user_id,
                        'bank_account_id' => $tpl->bank_account_id,
                        'category_id'     => $tpl->category_id,
                        'type'            => $tpl->type,
                        'amount'          => $tpl->amount,
                        'description'     => $tpl->description,
                        'occurred_on'     => $targetDate->format('Y-m-d'),
                        'priority'        => $tpl->priority,
                        'is_recurring'    => false, // the copy is a normal entry
                        'source'          => 'recurring',
                    ]);
                    $count++;
                }
            });

        $this->info("Generated {$count} recurring transaction(s) for ".$monthStart->format('F Y').'.');

        return self::SUCCESS;
    }
}
