<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Stock Value (Asset)
        $items = \App\Models\Item::with('stockBalance')->get();
        $totalStockValue = $items->sum(function($item) {
             return ($item->stockBalance?->quantity ?? 0) * $item->purchase_price;
        });

        // 2. Financials (This Month)
        $startOfMonth = now()->startOfMonth();
        $transactions = \App\Models\Transaction::where('transaction_date', '>=', $startOfMonth)->get();
        
        $monthlyIncome = $transactions->where('type', \App\Enums\TransactionTypeEnum::INCOME)->sum('amount');
        $monthlyExpense = $transactions->where('type', \App\Enums\TransactionTypeEnum::EXPENSE)->sum('amount');
        $netProfit = $monthlyIncome - $monthlyExpense;

        // 3. Production Stats
        $activeProductions = \App\Models\ProductionOrder::whereIn('status', [
            \App\Enums\ProductionStatusEnum::ASSIGNED,
            \App\Enums\ProductionStatusEnum::WAITING_STOCK,
            \App\Enums\ProductionStatusEnum::IN_PROGRESS,
        ])->count();

        $marginAlerts = \App\Models\MarginAlert::with('parcel')
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('owner.dashboard', compact(
            'totalStockValue',
            'monthlyIncome',
            'monthlyExpense',
            'netProfit',
            'activeProductions',
            'marginAlerts'
        ));
    }
}

