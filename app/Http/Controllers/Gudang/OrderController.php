<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Enums\ProductionStatusEnum;
use App\Services\ProductionService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    /**
     * Display a listing of pending stock requests.
     */
    public function pending()
    {
        $orders = ProductionOrder::with(['parcel', 'requestedBy'])
            ->where('status', ProductionStatusEnum::WAITING_STOCK)
            ->latest()
            ->paginate(10);

        return view('gudang.orders.pending', compact('orders'));
    }

    /**
     * Approve stock request and start production.
     */
    public function approve(ProductionOrder $order)
    {
        try {
            $this->productionService->startProduction($order, \Illuminate\Support\Facades\Auth::id());
            
            return redirect()->route('gudang.dashboard')
                ->with('success', "Stok untuk pesanan {$order->order_number} telah disetujui dan dikeluarkan.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
