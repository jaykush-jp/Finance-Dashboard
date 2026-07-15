<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Moves funds between two accounts (bank<->bank, bank<->cash, wallet<->bank).
 * Debits the source and credits the destination atomically. An optional fee is
 * charged to the source account.
 */
class TransferService
{
    /**
     * @param  array<string,mixed>  $data
     */
    public function create(array $data): Transfer
    {
        return DB::transaction(function () use ($data) {
            [$from, $to] = $this->lockPair((int) $data['from_account_id'], (int) $data['to_account_id']);

            $amount = (float) $data['amount'];
            $fee    = (float) ($data['fee'] ?? 0);

            $this->debit($from, $amount + $fee);
            $this->credit($to, $amount);

            return Transfer::create($data)->fresh(['fromAccount', 'toAccount']);
        });
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function update(Transfer $transfer, array $data): Transfer
    {
        return DB::transaction(function () use ($transfer, $data) {
            // Reverse the original transfer first.
            [$oldFrom, $oldTo] = $this->lockPair((int) $transfer->from_account_id, (int) $transfer->to_account_id);
            $this->credit($oldFrom, (float) $transfer->amount + (float) $transfer->fee);
            $this->debit($oldTo, (float) $transfer->amount);

            $transfer->update($data);

            // Apply the updated transfer.
            [$from, $to] = $this->lockPair((int) $transfer->from_account_id, (int) $transfer->to_account_id);
            $this->debit($from, (float) $transfer->amount + (float) $transfer->fee);
            $this->credit($to, (float) $transfer->amount);

            return $transfer->fresh(['fromAccount', 'toAccount']);
        });
    }

    public function delete(Transfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            [$from, $to] = $this->lockPair((int) $transfer->from_account_id, (int) $transfer->to_account_id);
            $this->credit($from, (float) $transfer->amount + (float) $transfer->fee);
            $this->debit($to, (float) $transfer->amount);

            $transfer->delete();
        });
    }

    /* ------------------------------------------------------------------ */

    /**
     * Lock both accounts in a deterministic order (by id) to avoid deadlocks.
     *
     * @return array{0:BankAccount,1:BankAccount}
     */
    protected function lockPair(int $fromId, int $toId): array
    {
        if ($fromId === $toId) {
            throw new InvalidArgumentException('Source and destination accounts must differ.');
        }

        $ids = [$fromId, $toId];
        sort($ids);

        $accounts = BankAccount::whereIn('id', $ids)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        return [$accounts[$fromId], $accounts[$toId]];
    }

    protected function debit(BankAccount $account, float $amount): void
    {
        $account->current_balance = round((float) $account->current_balance - $amount, 2);
        $account->save();
    }

    protected function credit(BankAccount $account, float $amount): void
    {
        $account->current_balance = round((float) $account->current_balance + $amount, 2);
        $account->save();
    }
}
