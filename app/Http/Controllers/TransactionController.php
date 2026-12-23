<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Repositories\BankAccountRepository;
use App\Repositories\TransactionRepository;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $service,
        protected TransactionRepository $repo,
        protected BankAccountRepository $bankRepo,
    ) {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();
        $type   = $request->query('type'); // income | expense | null

        $filters = $request->only(['type', 'category_id', 'bank_account_id', 'from', 'to', 'search']);

        return view($type === 'income' ? 'income.index' : ($type === 'expense' ? 'expense.index' : 'transactions.index'), [
            'transactions' => $this->repo->paginateForUser($userId, $filters),
            'banks'        => $this->bankRepo->activeSelectList($userId),
            'categories'   => Category::forUser($userId)->orderBy('name')->get(),
            'type'         => $type,
            'filters'      => $filters,
        ]);
    }

    public function store(TransactionRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->dataOwnerId();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $transaction = $this->service->create($data);

        return $this->respond($request, $transaction, 'Transaction saved and balance updated.');
    }

    public function update(TransactionRequest $request, Transaction $transaction): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $transaction);

        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $transaction = $this->service->update($transaction, $data);

        return $this->respond($request, $transaction, 'Transaction updated and balance re-synced.');
    }

    public function destroy(Request $request, Transaction $transaction): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $this->service->delete($transaction);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transaction deleted and balance reverted.']);
        }

        return back()->with('success', 'Transaction deleted and balance reverted.');
    }

    protected function respond(Request $request, Transaction $transaction, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'data'    => $transaction,
                'balance' => $transaction->bankAccount?->current_balance,
            ], 201);
        }

        return back()->with('success', $message);
    }
}
