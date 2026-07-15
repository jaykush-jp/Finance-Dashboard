<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Handles creating, updating and deleting income/expense transactions while
 * keeping the associated bank/cash account balance perfectly in sync.
 *
 * All balance mutations happen inside a database transaction with a row lock
 * on the affected account so concurrent writes cannot corrupt the balance.
 */
class TransactionService
{
    /**
     * Create a transaction and adjust the account balance atomically.
     *
     * @param  array<string,mixed>  $data
     */
    public function create(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $account = BankAccount::whereKey($data['bank_account_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->guardOwnership($account, (int) $data['user_id']);

            $transaction = Transaction::create($data);

            $this->applyBalance($account, $transaction->type, (float) $transaction->amount);

            return $transaction->fresh(['bankAccount', 'category']);
        });
    }

    /**
     * Update a transaction, reversing the old effect and applying the new one.
     * Correctly handles switching the account and/or type.
     *
     * @param  array<string,mixed>  $data
     */
    public function update(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $oldAccount = BankAccount::whereKey($transaction->bank_account_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Reverse the original effect on the original account.
            $this->reverseBalance($oldAccount, $transaction->type, (float) $transaction->amount);

            $newAccountId = (int) ($data['bank_account_id'] ?? $transaction->bank_account_id);

            $newAccount = $newAccountId === (int) $oldAccount->id
                ? $oldAccount
                : BankAccount::whereKey($newAccountId)->lockForUpdate()->firstOrFail();

            $this->guardOwnership($newAccount, (int) $transaction->user_id);

            $transaction->update($data);

            // Apply the new effect on the (possibly different) account.
            $this->applyBalance($newAccount, $transaction->type, (float) $transaction->amount);

            return $transaction->fresh(['bankAccount', 'category']);
        });
    }

    /**
     * Delete a transaction and reverse its balance effect.
     */
    public function delete(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $account = BankAccount::whereKey($transaction->bank_account_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->reverseBalance($account, $transaction->type, (float) $transaction->amount);

            $transaction->delete();
        });
    }

    /* ------------------------------------------------------------------ */
    /* Internal balance mechanics                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Apply a transaction's effect: income adds, expense subtracts.
     */
    protected function applyBalance(BankAccount $account, string $type, float $amount): void
    {
        $delta = $type === Transaction::TYPE_INCOME ? $amount : -$amount;
        $this->mutate($account, $delta);
    }

    /**
     * Reverse a transaction's effect (the inverse of applyBalance).
     */
    protected function reverseBalance(BankAccount $account, string $type, float $amount): void
    {
        $delta = $type === Transaction::TYPE_INCOME ? -$amount : $amount;
        $this->mutate($account, $delta);
    }

    protected function mutate(BankAccount $account, float $delta): void
    {
        $account->current_balance = round((float) $account->current_balance + $delta, 2);
        $account->save();
    }

    protected function guardOwnership(BankAccount $account, int $userId): void
    {
        if ((int) $account->user_id !== $userId) {
            throw new RuntimeException('Account does not belong to the acting user.');
        }
    }
}
