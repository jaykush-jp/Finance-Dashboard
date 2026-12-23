<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'currency',
        'timezone',
        'theme',
        'phone',
        'owner_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Shared access (joint finances)                                      */
    /* ------------------------------------------------------------------ */

    /**
     * The id of the user who owns the shared financial data. A primary user
     * owns their own data; a linked member shares the owner's. Every data
     * query and write is scoped to this id so both users see one dataset.
     */
    public function dataOwnerId(): int
    {
        return $this->owner_id ?? $this->id;
    }

    /** This user is a data owner (not a linked member). */
    public function isPrimary(): bool
    {
        return $this->owner_id === null;
    }

    /** The primary user this member is linked to (null for a primary). */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(self::class, 'owner_id');
    }

    /** Members who share this (primary) user's data. */
    public function members(): HasMany
    {
        return $this->hasMany(self::class, 'owner_id');
    }

    /** Ids of everyone sharing this dataset (the owner + all its members). */
    public function householdUserIds(): array
    {
        $ownerId = $this->dataOwnerId();

        return static::query()
            ->where('id', $ownerId)
            ->orWhere('owner_id', $ownerId)
            ->pluck('id')
            ->all();
    }

    /* ------------------------------------------------------------------ */
    /* Relationships                                                       */
    /* ------------------------------------------------------------------ */

    public function bankAccounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(Transfer::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

    public function emis(): HasMany
    {
        return $this->hasMany(Emi::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    /* ------------------------------------------------------------------ */
    /* Accessors                                                           */
    /* ------------------------------------------------------------------ */

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/'.$this->avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=6366f1&color=fff';
    }
}
