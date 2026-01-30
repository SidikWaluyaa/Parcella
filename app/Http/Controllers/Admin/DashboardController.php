<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

use App\Models\ProductionOrder;
use App\Models\Transaction;
use App\Models\ActivityLog;
use App\Models\StockBalance;
use App\Models\User;
use App\Enums\TransactionTypeEnum;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Financial Analytics (Revenue vs Expense last 6 months)
        $months = [];
        $revenueTrend = [];
        $expenseTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            
            $revenueTrend[] = Transaction::where('type', TransactionTypeEnum::INCOME)
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('amount');

            $expenseTrend[] = Transaction::where('type', TransactionTypeEnum::EXPENSE)
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->sum('amount');
        }

        // 2. Operational KPIs
        $totalProduction = ProductionOrder::whereMonth('created_at', now()->month)->sum('quantity');
        $qcPassRate = ProductionOrder::where('status', 'completed')
            ->whereMonth('completed_at', now()->month)
            ->count();
        $totalOrders = ProductionOrder::whereMonth('created_at', now()->month)->count();
        $qcRate = $totalOrders > 0 ? ($qcPassRate / $totalOrders) * 100 : 0;

        // 3. User & System Activity
        $activeUsers = User::where('is_active', true)->count();
        $recentActivities = ActivityLog::with('user')->latest()->take(10)->get();

        // 4. Stock Distribution by Category
        $stockDistribution = DB::table('stock_balances')
            ->join('items', 'stock_balances.item_id', '=', 'items.id')
            ->select('items.category', DB::raw('SUM(stock_balances.quantity * items.purchase_price) as total_value'))
            ->groupBy('items.category')
            ->get();

        return view('admin.dashboard', compact(
            'months', 'revenueTrend', 'expenseTrend',
            'totalProduction', 'qcRate', 'activeUsers',
            'recentActivities', 'stockDistribution'
        ));
    }
}
