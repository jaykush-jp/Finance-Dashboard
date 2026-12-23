<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $service = DashboardService::for($request->user()->dataOwnerId());

        return view('dashboard.index', [
            'cards'           => $service->cards(),
            'health'          => $service->financialHealth(),
            'latest'          => $service->latestTransactions(),
            'upcoming'        => $service->upcomingPayments(),
            'goals'           => $service->goalsProgress(),
        ]);
    }

    /**
     * All chart datasets in one JSON payload (consumed by Chart.js via AJAX).
     */
    public function charts(Request $request): JsonResponse
    {
        $service = DashboardService::for($request->user()->dataOwnerId());

        return response()->json([
            'income_vs_expense' => $service->incomeVsExpense(),
            'expense_category'  => $service->expenseByCategory(),
            'bank_balance'      => $service->bankWiseBalance(),
            'savings_trend'     => $service->savingsTrend(),
        ]);
    }
}
