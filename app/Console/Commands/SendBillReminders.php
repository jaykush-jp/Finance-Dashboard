<?php

namespace App\Console\Commands;

use App\Models\Bill;
use App\Notifications\BillDueNotification;
use Illuminate\Console\Command;

class SendBillReminders extends Command
{
    protected $signature = 'app:send-bill-reminders';

    protected $description = 'Notify users about bills/subscriptions due within their reminder window.';

    public function handle(): int
    {
        $count = 0;

        Bill::with('user')
            ->where('is_paid', false)
            ->whereNotNull('due_date')
            ->chunkById(200, function ($bills) use (&$count) {
                foreach ($bills as $bill) {
                    $remindOn = $bill->due_date->copy()->subDays($bill->reminder_days);
                    if (now()->betweenIncluded($remindOn, $bill->due_date) && $bill->user) {
                        $bill->user->notify(new BillDueNotification($bill));
                        $count++;
                    }
                }
            });

        $this->info("Dispatched {$count} bill reminder(s).");

        return self::SUCCESS;
    }
}
