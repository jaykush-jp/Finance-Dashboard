<?php

namespace App\Notifications;

use App\Models\BankAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LowBalanceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public BankAccount $account, public float $threshold)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'    => 'low_balance',
            'title'   => 'Low balance alert',
            'message' => $this->account->bank_name.' balance is '.money($this->account->current_balance),
            'icon'    => 'bi-exclamation-triangle',
        ];
    }
}
