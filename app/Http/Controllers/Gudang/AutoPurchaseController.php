<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutoPurchaseController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('item')
            ->where('status', 'draft')
            ->latest()
            ->paginate(10);

        return view('gudang.auto-purchase.index', compact('purchaseOrders'));
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        try {
            if ($purchaseOrder->status !== 'draft') {
                throw new \Exception("Hanya draf yang bisa disetujui.");
            }

            // 1. Record the purchase in inventory
            $this->inventoryService->recordPurchase(
                $purchaseOrder->item,
                (int) $purchaseOrder->quantity_suggested,
                (float) $purchaseOrder->item->purchase_price,
                $purchaseOrder->notes . " (Approved Auto-PO)",
                Auth::id()
            );

            // 2. Update PO status
            $purchaseOrder->update([
                'status' => 'completed',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
            ]);

            return back()->with('success', "Auto-PO berhasil disetujui. Stok {$purchaseOrder->item->name} telah bertambah.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->update(['status' => 'cancelled']);
        return back()->with('success', 'Draf PO berhasil dibatalkan.');
    }
}
