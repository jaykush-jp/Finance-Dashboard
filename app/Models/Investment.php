<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Investment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'type',            // mutual_fund, stock, gold, fd, rd, crypto, ppf, nps, real_estate
        'invested_amount',
        'current_value',
        'purchased_on',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'invested_amount' => 'decimal:2',
            'current_value'   => 'decimal:2',
            'purchased_on'    => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function getProfitLossAttribute(): float
    {
        return (float) $this->current_value - (float) $this->invested_amount;
    }

    public function getReturnPercentAttribute(): float
    {
        return percent($this->profit_loss, (float) $this->invested_amount, 1000);
    }
}
