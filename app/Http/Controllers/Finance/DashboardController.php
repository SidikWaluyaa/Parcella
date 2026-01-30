<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Enums\TransactionTypeEnum;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Parcel;
use App\Models\MarginAlert;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Basic Summary
        $income = Transaction::where('type', TransactionTypeEnum::INCOME)->sum('amount');
        $expense = Transaction::where('type', TransactionTypeEnum::EXPENSE)->sum('amount');
        $profit = $income - $expense;

        // 2. Production COGS (Current Month)
        $productionCostTotal = Transaction::where('type', TransactionTypeEnum::EXPENSE)
            ->where('category', 'Production')
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        // 3. Inventory Value (Total Assets in Warehouse)
        $inventoryValue = DB::table('stock_balances')
            ->join('items', 'stock_balances.item_id', '=', 'items.id')
            ->select(DB::raw('SUM(stock_balances.quantity * items.purchase_price) as total_value'))
            ->value('total_value') ?? 0;

        // 4. Financial Status Trends (Last 30 Days)
        $startDate = now()->subDays(29)->startOfDay();
        $trends = Transaction::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(CASE WHEN type = "' . TransactionTypeEnum::INCOME->value . '" THEN amount ELSE 0 END) as total_income'),
                DB::raw('SUM(CASE WHEN type = "' . TransactionTypeEnum::EXPENSE->value . '" THEN amount ELSE 0 END) as total_expense')
            )
            ->where('transaction_date', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy(function($item) {
                return Carbon::parse($item->date)->toDateString();
            });

        $days = [];
        $incomeTrend = [];
        $expenseTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $carbonDate = Carbon::parse($date);
            $days[] = $carbonDate->format('d M');
            
            $dayData = $trends->get($date);
            $incomeTrend[] = $dayData ? (float)$dayData->total_income : 0;
            $expenseTrend[] = $dayData ? (float)$dayData->total_expense : 0;
        }

        // 5. Margin Alerts
        $marginAlerts = MarginAlert::with('parcel')
            ->where('status', 'active')
            ->latest()
            ->get();

        // 6. Latest Transactions
        $latestTransactions = Transaction::with(['reference', 'createdBy'])
            ->latest()
            ->take(10)
            ->get();

        // 7. Profitability by Parcel (Margin Analysis)
        $topParcels = Parcel::orderBy('selling_price', 'desc')
            ->take(5)
            ->get();

        return view('finance.dashboard', compact(
            'income', 'expense', 'profit', 
            'productionCostTotal', 'inventoryValue',
            'days', 'incomeTrend', 'expenseTrend',
            'marginAlerts', 'latestTransactions',
            'topParcels'
        ));
    }
}
