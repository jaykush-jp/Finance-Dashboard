<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Transaction extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const TYPE_INCOME  = 'income';
    public const TYPE_EXPENSE = 'expense';

    public const PRIORITY_LOW    = 'low';
    public const PRIORITY_NORMAL = 'normal';
    public const PRIORITY_HIGH   = 'high';

    protected $fillable = [
        'user_id',
        'bank_account_id',
        'category_id',
        'type',
        'amount',
        'description',
        'occurred_on',
        'attachment',
        'tags',
        'priority',
        'is_recurring',
        'is_important',
        'recurring_frequency',
        'source',            // e.g. transfer, manual
        'reference_type',    // polymorphic-ish source marker (transfer/emi/bill)
        'reference_id',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'occurred_on'  => 'date',
            'tags'         => 'array',
            'is_recurring' => 'boolean',
            'is_important' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['type', 'amount', 'category_id', 'bank_account_id', 'description'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $event) => "Transaction {$event}");
    }

    /* ------------------------------------------------------------------ */
    /* Relationships                                                       */
    /* ------------------------------------------------------------------ */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* ------------------------------------------------------------------ */
    /* Scopes                                                              */
    /* ------------------------------------------------------------------ */

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeIncome(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_INCOME);
    }

    public function scopeExpense(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_EXPENSE);
    }

    public function scopeBetween(Builder $query, $start, $end): Builder
    {
        return $query->whereBetween('occurred_on', [$start, $end]);
    }

    /* ------------------------------------------------------------------ */
    /* Accessors                                                           */
    /* ------------------------------------------------------------------ */

    public function getSignedAmountAttribute(): float
    {
        return $this->type === self::TYPE_EXPENSE
            ? -1 * (float) $this->amount
            : (float) $this->amount;
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment ? asset('storage/'.$this->attachment) : null;
    }
}
