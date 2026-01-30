<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Enums\TransactionTypeEnum;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $transactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])->get();

        $totalIncome = $transactions->where('type', TransactionTypeEnum::INCOME)->sum('amount');
        $totalExpense = $transactions->where('type', TransactionTypeEnum::EXPENSE)->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        // Group by day for chart if needed, or by category
        $expenseByCategory = $transactions->where('type', TransactionTypeEnum::EXPENSE)
            ->groupBy('category')
            ->map(function ($row) {
                return $row->sum('amount');
            });

        return view('finance.reports.index', compact(
            'startDate', 
            'endDate', 
            'totalIncome', 
            'totalExpense', 
            'netProfit', 
            'expenseByCategory',
            'transactions'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfMonth();

        $transactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])->orderBy('transaction_date')->get();

        $totalIncome = $transactions->where('type', TransactionTypeEnum::INCOME)->sum('amount');
        $totalExpense = $transactions->where('type', TransactionTypeEnum::EXPENSE)->sum('amount');
        $netProfit = $totalIncome - $totalExpense;

        $expenseByCategory = $transactions->where('type', TransactionTypeEnum::EXPENSE)
            ->groupBy('category')
            ->map(function ($row) {
                return $row->sum('amount');
            });

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('finance.reports.pdf', compact(
            'startDate', 
            'endDate', 
            'totalIncome', 
            'totalExpense', 
            'netProfit', 
            'expenseByCategory',
            'transactions'
        ));

        return $pdf->download('Laporan-Keuangan-' . $startDate->format('Y-m-d') . '.pdf');
    }
}
