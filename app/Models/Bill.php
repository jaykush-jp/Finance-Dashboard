<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_BILL         = 'bill';
    public const TYPE_SUBSCRIPTION = 'subscription';

    protected $fillable = [
        'user_id',
        'bank_account_id',
        'name',
        'type',            // bill | subscription
        'category',        // electricity, netflix, etc.
        'amount',
        'due_date',
        'frequency',       // monthly, yearly, weekly
        'reminder_days',
        'is_paid',
        'auto_pay',
        'icon',
    ];

    protected function casts(): array
    {
        return [
            'amount'        => 'decimal:2',
            'due_date'      => 'date',
            'reminder_days' => 'integer',
            'is_paid'       => 'boolean',
            'auto_pay'      => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSubscriptions(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_SUBSCRIPTION);
    }

    public function scopeBills(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BILL);
    }
}
