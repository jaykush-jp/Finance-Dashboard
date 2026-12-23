<?php

namespace App\Http\Controllers;

use App\Http\Requests\BankAccountRequest;
use App\Models\BankAccount;
use App\Repositories\BankAccountRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function __construct(protected BankAccountRepository $repo)
    {
    }

    public function index(Request $request): View
    {
        return view('banks.index', [
            'banks' => $this->repo->banksForUser($request->user()->dataOwnerId()),
        ]);
    }

    public function store(BankAccountRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->dataOwnerId();
        $data['current_balance'] = $data['opening_balance'];
        $data['is_cash'] = ($data['account_type'] === BankAccount::TYPE_CASH);
        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $bank = $this->repo->create($data);

        return $this->respond($request, $bank, 'Bank account created.');
    }

    public function show(Request $request, BankAccount $bank): JsonResponse
    {
        $this->authorize('view', $bank);

        return response()->json($bank);
    }

    public function update(BankAccountRequest $request, BankAccount $bank): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $bank);

        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        // Adjust current balance by the delta if the opening balance changes.
        if (array_key_exists('opening_balance', $data)) {
            $delta = (float) $data['opening_balance'] - (float) $bank->opening_balance;
            $data['current_balance'] = round((float) $bank->current_balance + $delta, 2);
        }

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $this->repo->update($bank, $data);

        return $this->respond($request, $bank->fresh(), 'Bank account updated.');
    }

    public function destroy(Request $request, BankAccount $bank): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $bank);

        $this->repo->delete($bank);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Bank account deleted.']);
        }

        return back()->with('success', 'Bank account deleted.');
    }

    protected function respond(Request $request, BankAccount $bank, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'data' => $bank], 201);
        }

        return redirect()->route('banks.index')->with('success', $message);
    }
}
