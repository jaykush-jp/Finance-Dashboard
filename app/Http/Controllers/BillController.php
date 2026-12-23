<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Repositories\BankAccountRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillController extends Controller
{
    public function __construct(protected BankAccountRepository $bankRepo)
    {
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();
        $type   = $request->query('type', 'bill');

        return view('bills.index', [
            'bills' => Bill::forUser($userId)->where('type', $type)->orderBy('due_date')->get(),
            'banks' => $this->bankRepo->activeSelectList($userId),
            'type'  => $type,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_account_id' => ['nullable', 'exists:bank_accounts,id'],
            'name'            => ['required', 'string', 'max:120'],
            'type'            => ['required', 'in:bill,subscription'],
            'category'        => ['nullable', 'string', 'max:60'],
            'amount'          => ['required', 'numeric', 'min:0.01'],
            'due_date'        => ['required', 'date'],
            'frequency'       => ['required', 'in:weekly,monthly,quarterly,yearly,once'],
            'reminder_days'   => ['nullable', 'integer', 'min:0', 'max:60'],
            'auto_pay'        => ['nullable', 'boolean'],
        ]);
        $data['user_id'] = $request->user()->dataOwnerId();

        $bill = Bill::create($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Saved.', 'data' => $bill], 201)
            : back()->with('success', 'Saved.');
    }

    public function markPaid(Request $request, Bill $bill)
    {
        abort_unless((int) $bill->user_id === (int) $request->user()->dataOwnerId(), 403);
        $bill->update(['is_paid' => true]);

        return $request->expectsJson()
            ? response()->json(['message' => 'Marked as paid.'])
            : back()->with('success', 'Marked as paid.');
    }

    public function destroy(Request $request, Bill $bill)
    {
        abort_unless((int) $bill->user_id === (int) $request->user()->dataOwnerId(), 403);
        $bill->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Deleted.'])
            : back()->with('success', 'Deleted.');
    }
}
