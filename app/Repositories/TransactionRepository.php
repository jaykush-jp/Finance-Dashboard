<?php

namespace App\Repositories;

use App\Models\Transaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TransactionRepository extends BaseRepository
{
    public function __construct(Transaction $model)
    {
        parent::__construct($model);
    }

    /**
     * Build a filtered query (shared by pagination and export).
     *
     * @param  array<string,mixed>  $filters
     */
    public function filteredQuery(int $userId, array $filters = []): Builder
    {
        $query = Transaction::forUser($userId)->with(['bankAccount', 'category']);

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['bank_account_id'])) {
            $query->where('bank_account_id', $filters['bank_account_id']);
        }

        // Month filter (format Y-m) takes precedence and sets the whole range.
        if (! empty($filters['month'])) {
            try {
                $start = \Illuminate\Support\Carbon::createFromFormat('Y-m', $filters['month'])->startOfMonth();
                $end   = $start->copy()->endOfMonth();
                $query->whereBetween('occurred_on', [$start->toDateString(), $end->toDateString()]);
            } catch (\Throwable $e) {
                // ignore malformed month
            }
        } else {
            if (! empty($filters['from'])) {
                $query->whereDate('occurred_on', '>=', $filters['from']);
            }
            if (! empty($filters['to'])) {
                $query->whereDate('occurred_on', '<=', $filters['to']);
            }
        }

        if (! empty($filters['search'])) {
            $query->where('description', 'like', '%'.$filters['search'].'%');
        }

        return $query->latest('occurred_on')->latest('id');
    }

    /**
     * @param  array<string,mixed>  $filters
     */
    public function paginateForUser(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->filteredQuery($userId, $filters)->paginate($perPage)->withQueryString();
    }

    /**
     * @param  array<string,mixed>  $filters
     */
    public function allFiltered(int $userId, array $filters = []): Collection
    {
        return $this->filteredQuery($userId, $filters)->get();
    }
}
