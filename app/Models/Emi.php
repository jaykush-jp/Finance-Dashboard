<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Emi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'emis';

    protected $fillable = [
        'user_id',
        'bank_account_id',
        'loan_name',
        'principal',
        'interest_rate',
        'emi_amount',
        'total_months',
        'paid_months',
        'next_due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'principal'     => 'decimal:2',
            'interest_rate' => 'decimal:2',
            'emi_amount'    => 'decimal:2',
            'next_due_date' => 'date',
            'total_months'  => 'integer',
            'paid_months'   => 'integer',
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

    public function getRemainingMonthsAttribute(): int
    {
        return max($this->total_months - $this->paid_months, 0);
    }

    public function getRemainingAmountAttribute(): float
    {
        return $this->remaining_months * (float) $this->emi_amount;
    }

    public function getProgressAttribute(): float
    {
        return percent($this->paid_months, $this->total_months);
    }
}
