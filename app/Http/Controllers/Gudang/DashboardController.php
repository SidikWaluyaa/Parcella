<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(): View
    {
        $lowStockItems = $this->inventoryService->getLowStockItems();
        $pendingOrders = $this->inventoryService->getPendingOrders();
        $expiringBatches = $this->inventoryService->getExpiringBatches();
        
        return view('gudang.dashboard', compact('lowStockItems', 'pendingOrders', 'expiringBatches'));
    }
}
