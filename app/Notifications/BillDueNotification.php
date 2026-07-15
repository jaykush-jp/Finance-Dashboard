<?php

namespace App\Notifications;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillDueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Bill $bill)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Upcoming payment: '.$this->bill->name)
            ->line($this->bill->name.' of '.money($this->bill->amount).' is due on '.$this->bill->due_date->format('d M Y').'.')
            ->action('View bills', url('/bills'))
            ->line('Stay on top of your finances!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'     => 'bill_due',
            'bill_id'  => $this->bill->id,
            'title'    => 'Upcoming payment',
            'message'  => $this->bill->name.' — '.money($this->bill->amount).' due '.$this->bill->due_date->format('d M'),
            'icon'     => 'bi-receipt',
        ];
    }
}
