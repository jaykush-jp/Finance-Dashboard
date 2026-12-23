<?php

namespace App\Http\Controllers;

use App\Repositories\TransactionRepository;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __construct(protected TransactionRepository $repo)
    {
    }

    /**
     * Export the currently-filtered transactions to CSV (opens in Excel).
     */
    public function excel(Request $request): StreamedResponse
    {
        $userId  = $request->user()->dataOwnerId();
        $filters = $request->only(['type', 'category_id', 'bank_account_id', 'from', 'to', 'search', 'month']);
        $rows    = $this->repo->allFiltered($userId, $filters);

        $filename = 'transactions_'.now()->format('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so ₹ and other characters render correctly in Excel.
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($out, ['Date', 'Type', 'Description', 'Category', 'Account', 'Amount']);

            foreach ($rows as $t) {
                fputcsv($out, [
                    $t->occurred_on?->format('Y-m-d'),
                    ucfirst($t->type),
                    $t->description,
                    $t->category->name ?? 'Uncategorized',
                    $t->bankAccount->bank_name ?? '',
                    number_format((float) $t->amount, 2, '.', ''),
                ]);
            }

            fclose($out);
        }, 200, $headers);
    }

    /**
     * Export the currently-filtered transactions to PDF.
     */
    public function pdf(Request $request)
    {
        $userId  = $request->user()->dataOwnerId();
        $filters = $request->only(['type', 'category_id', 'bank_account_id', 'from', 'to', 'search', 'month']);
        $rows    = $this->repo->allFiltered($userId, $filters);

        $income  = $rows->where('type', 'income')->sum('amount');
        $expense = $rows->where('type', 'expense')->sum('amount');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.transactions', [
            'rows'    => $rows,
            'income'  => $income,
            'expense' => $expense,
            'user'    => $request->user(),
            'filters' => $filters,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('transactions_'.now()->format('Y-m-d_His').'.pdf');
    }
}
