<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvestmentController extends Controller
{
    public function index(Request $request): View
    {
        $investments = Investment::forUser($request->user()->dataOwnerId())->latest()->get();

        return view('investments.index', [
            'investments' => $investments,
            'totals' => [
                'invested' => (float) $investments->sum('invested_amount'),
                'current'  => (float) $investments->sum('current_value'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:120'],
            'type'            => ['required', 'in:mutual_fund,stock,gold,fd,rd,crypto,ppf,nps,real_estate,other'],
            'invested_amount' => ['required', 'numeric', 'min:0'],
            'current_value'   => ['required', 'numeric', 'min:0'],
            'purchased_on'    => ['nullable', 'date'],
            'notes'           => ['nullable', 'string', 'max:500'],
        ]);
        $data['user_id'] = $request->user()->dataOwnerId();

        $investment = Investment::create($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Investment added.', 'data' => $investment], 201)
            : back()->with('success', 'Investment added.');
    }

    public function destroy(Request $request, Investment $investment)
    {
        abort_unless((int) $investment->user_id === (int) $request->user()->dataOwnerId(), 403);
        $investment->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Deleted.'])
            : back()->with('success', 'Deleted.');
    }
}
