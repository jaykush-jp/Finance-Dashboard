<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->dataOwnerId();
        $month  = now()->format('Y-m');
        [$start, $end] = month_range();

        $budgets = Budget::forUser($userId)->with('category')
            ->where('month', $month)->orWhereNull('month')->get();

        $spentByCategory = Transaction::forUser($userId)->expense()
            ->between($start, $end)
            ->select('category_id', DB::raw('SUM(amount) as spent'))
            ->groupBy('category_id')->pluck('spent', 'category_id');

        return view('budgets.index', [
            'budgets'    => $budgets,
            'spent'      => $spentByCategory,
            'categories' => Category::forUser($userId)->expense()->orderBy('name')->get(),
            'month'      => $month,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'     => ['nullable', 'exists:categories,id'],
            'name'            => ['nullable', 'string', 'max:120'],
            'amount'          => ['required', 'numeric', 'min:1'],
            'period'          => ['required', 'in:weekly,monthly,yearly'],
            'alert_threshold' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);
        $data['user_id'] = $request->user()->dataOwnerId();
        $data['month']   = now()->format('Y-m');

        $budget = Budget::create($data);

        return $request->expectsJson()
            ? response()->json(['message' => 'Budget created.', 'data' => $budget], 201)
            : back()->with('success', 'Budget created.');
    }

    public function destroy(Request $request, Budget $budget)
    {
        $this->authorize('delete', $budget);
        $budget->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Budget deleted.'])
            : back()->with('success', 'Budget deleted.');
    }
}
