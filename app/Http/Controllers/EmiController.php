<?php

namespace App\Http\Controllers;

use App\Models\Emi;
use App\Repositories\BankAccountRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmiController extends Controller
{
    public function __construct(protected BankAccountRepository $bankRepo)
    {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();

        return view('emi.index', [
            'emis'  => Emi::forUser($userId)->with('bankAccount')->latest()->get(),
            'banks' => $this->bankRepo->activeSelectList($userId),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_account_id' => ['nullable', 'exists:bank_accounts,id'],
            'loan_name'       => ['required', 'string', 'max:120'],
            'principal'       => ['required', 'numeric', 'min:1'],
            'interest_rate'   => ['nullable', 'numeric', 'min:0'],
            'emi_amount'      => ['required', 'numeric', 'min:1'],
            'total_months'    => ['required', 'integer', 'min:1'],
            'paid_months'     => ['nullable', 'integer', 'min:0'],
            'next_due_date'   => ['nullable', 'date'],
        ]);
        $data['user_id'] = $request->user()->dataOwnerId();

        $emi = Emi::create($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'EMI added.', 'data' => $emi], 201)
            : back()->with('success', 'EMI added.');
    }

    public function destroy(Request $request, Emi $emi)
    {
        abort_unless((int) $emi->user_id === (int) $request->user()->dataOwnerId(), 403);
        $emi->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'EMI deleted.'])
            : back()->with('success', 'EMI deleted.');
    }
}
