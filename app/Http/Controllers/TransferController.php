<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransferRequest;
use App\Models\Transfer;
use App\Repositories\BankAccountRepository;
use App\Services\TransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function __construct(
        protected TransferService $service,
        protected BankAccountRepository $bankRepo,
    ) {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();

        return view('transfers.index', [
            'transfers' => Transfer::forUser($userId)->with(['fromAccount', 'toAccount'])->latest('occurred_on')->paginate(15),
            'banks'     => $this->bankRepo->activeSelectList($userId),
        ]);
    }

    public function store(TransferRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->dataOwnerId();

        $transfer = $this->service->create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transfer completed.', 'data' => $transfer], 201);
        }

        return back()->with('success', 'Transfer completed.');
    }

    public function destroy(Request $request, Transfer $transfer): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $transfer);

        $this->service->delete($transfer);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transfer reversed and deleted.']);
        }

        return back()->with('success', 'Transfer reversed and deleted.');
    }
}
