<?php

namespace App\Http\Controllers\Produksi;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Enums\ProductionStatusEnum;
use App\Models\ProductionLog;
use App\Models\Parcel;
use App\Models\ProductionWaste;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Fetch all counts in one query
        $statusDistribution = ProductionOrder::groupBy('status')
            ->select('status', DB::raw('count(*) as count'))
            ->get()
            ->mapWithKeys(fn($item) => [$item->status->value => $item->count]);

        $stats = [
            'total_active' => ($statusDistribution[ProductionStatusEnum::ASSIGNED->value] ?? 0) + 
                             ($statusDistribution[ProductionStatusEnum::WAITING_STOCK->value] ?? 0) + 
                             ($statusDistribution[ProductionStatusEnum::IN_PROGRESS->value] ?? 0) + 
                             ($statusDistribution[ProductionStatusEnum::UNDER_QC->value] ?? 0),
            'in_progress' => $statusDistribution[ProductionStatusEnum::IN_PROGRESS->value] ?? 0,
            'waiting_stock' => $statusDistribution[ProductionStatusEnum::WAITING_STOCK->value] ?? 0,
            'under_qc' => $statusDistribution[ProductionStatusEnum::UNDER_QC->value] ?? 0,
        ];

        // 2. Active Orders for Table
        $activeOrders = ProductionOrder::with(['parcel', 'assignments'])
            ->whereIn('status', [
                ProductionStatusEnum::ASSIGNED,
                ProductionStatusEnum::WAITING_STOCK,
                ProductionStatusEnum::IN_PROGRESS,
                ProductionStatusEnum::UNDER_QC
            ])
            ->latest()
            ->get();

        // 4. Recent Activity Logs
        $recentActivities = ProductionLog::with(['productionOrder', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // 5. Waste Rate (Current Month)
        $monthlyWaste = ProductionWaste::whereMonth('created_at', now()->month)
            ->sum('quantity');
        
        $monthlyProduction = ProductionOrder::whereMonth('completed_at', now()->month)
            ->sum('quantity');

        $wasteRate = $monthlyProduction > 0 ? ($monthlyWaste / ($monthlyProduction + $monthlyWaste)) * 100 : 0;

        // 6. Top Produced Parcels
        $topParcels = Parcel::withCount(['productionOrders' => function($query) {
                $query->where('status', ProductionStatusEnum::COMPLETED);
            }])
            ->orderBy('production_orders_count', 'desc')
            ->take(5)
            ->get();

        return view('produksi.dashboard', compact(
            'activeOrders', 
            'stats', 
            'statusDistribution', 
            'recentActivities',
            'wasteRate',
            'topParcels'
        ));
    }
}
