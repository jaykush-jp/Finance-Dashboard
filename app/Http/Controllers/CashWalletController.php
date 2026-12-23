<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Transaction;
use App\Repositories\BankAccountRepository;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashWalletController extends Controller
{
    public function __construct(
        protected BankAccountRepository $bankRepo,
        protected TransactionService $service,
    ) {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();
        $cash   = $this->bankRepo->cashForUser($userId);

        // Auto-create a cash wallet if the user somehow doesn't have one.
        if (! $cash) {
            $cash = BankAccount::create([
                'user_id'         => $userId,
                'bank_name'       => 'Cash Wallet',
                'account_holder'  => $request->user()->name,
                'opening_balance' => 0,
                'current_balance' => 0,
                'account_type'    => BankAccount::TYPE_CASH,
                'is_cash'         => true,
                'status'          => true,
                'color'           => '#10b981',
            ]);
        }

        $history = Transaction::forUser($userId)->where('bank_account_id', $cash->id)
            ->with('category')->latest('occurred_on')->latest('id')->paginate(15);

        return view('cash.index', [
            'cash'       => $cash,
            'history'    => $history,
            'banks'      => $this->bankRepo->banksForUser($userId),
            'categories' => Category::forUser($userId)->orderBy('name')->get(),
        ]);
    }

    /**
     * Add or withdraw physical cash. Creates a cash income/expense so the
     * balance stays in sync through the same auto-balancing engine.
     */
    public function addCash(Request $request)
    {
        $data = $request->validate([
            'direction'   => ['required', 'in:add,withdraw'],
            'amount'      => ['required', 'numeric', 'min:0.01'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'occurred_on' => ['required', 'date'],
        ]);

        $userId = $request->user()->dataOwnerId();
        $cash   = $this->bankRepo->cashForUser($userId);

        abort_unless($cash, 404, 'Cash wallet not found.');

        $this->service->create([
            'user_id'         => $userId,
            'bank_account_id' => $cash->id,
            'category_id'     => $data['category_id'] ?? null,
            'type'            => $data['direction'] === 'add' ? 'income' : 'expense',
            'amount'          => $data['amount'],
            'description'     => $data['description'] ?? ($data['direction'] === 'add' ? 'Cash added' : 'Cash withdrawn'),
            'occurred_on'     => $data['occurred_on'],
            'source'          => 'cash',
        ]);

        $message = $data['direction'] === 'add' ? 'Cash added to wallet.' : 'Cash withdrawn from wallet.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'balance' => $cash->fresh()->current_balance], 201);
        }

        return back()->with('success', $message);
    }
}
