<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class BankAccount extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const TYPE_SAVINGS     = 'savings';
    public const TYPE_CURRENT     = 'current';
    public const TYPE_SALARY      = 'salary';
    public const TYPE_WALLET      = 'wallet';
    public const TYPE_CASH        = 'cash';
    public const TYPE_CREDIT_CARD = 'credit_card';

    public const TYPES = [
        self::TYPE_SAVINGS     => 'Savings',
        self::TYPE_CURRENT     => 'Current',
        self::TYPE_SALARY      => 'Salary',
        self::TYPE_WALLET      => 'Wallet',
        self::TYPE_CASH        => 'Cash',
        self::TYPE_CREDIT_CARD => 'Credit Card',
    ];

    protected $fillable = [
        'user_id',
        'bank_name',
        'logo',
        'account_holder',
        'account_number',
        'ifsc',
        'branch',
        'upi_id',
        'opening_balance',
        'current_balance',
        'account_type',
        'is_cash',
        'status',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'current_balance' => 'decimal:2',
            'is_cash'         => 'boolean',
            'status'          => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['bank_name', 'current_balance', 'account_type', 'status'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $event) => "Bank account {$event}");
    }

    /* ------------------------------------------------------------------ */
    /* Relationships                                                       */
    /* ------------------------------------------------------------------ */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /* ------------------------------------------------------------------ */
    /* Scopes                                                              */
    /* ------------------------------------------------------------------ */

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeBanks(Builder $query): Builder
    {
        return $query->where('is_cash', false);
    }

    public function scopeCash(Builder $query): Builder
    {
        return $query->where('is_cash', true);
    }

    /* ------------------------------------------------------------------ */
    /* Accessors                                                           */
    /* ------------------------------------------------------------------ */

    public function getMaskedNumberAttribute(): string
    {
        return mask_account($this->account_number);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->account_type] ?? ucfirst((string) $this->account_type);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }
}
