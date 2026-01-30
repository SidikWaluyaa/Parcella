<?php

namespace App\Http\Controllers\Produksi;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Models\Parcel;
use App\Enums\ProductionStatusEnum;
use App\Services\ProductionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    public function index(Request $request)
    {
        $query = ProductionOrder::with(['parcel', 'assignments', 'requestedBy'])
            ->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);
            
        return view('produksi.orders.index', compact('orders'));
    }

    public function kanban()
    {
        $orders = ProductionOrder::with(['parcel', 'assignments.user'])
            ->where(function ($query) {
                $query->where('status', '!=', ProductionStatusEnum::COMPLETED)
                      ->orWhere('completed_at', '>=', now()->subDays(7));
            })
            ->orderBy('priority', 'desc') // Priority first
            ->get()
            ->groupBy('status.value');
            
        return view('produksi.kanban', compact('orders'));
    }

    public function create()
    {
        $parcels = Parcel::where('is_active', true)->get();
        return view('produksi.orders.create', compact('parcels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'parcel_id' => ['required', 'exists:parcels,id'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'min:1'],
            'priority' => ['required', 'string'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $order = $this->productionService->createOrder($validated, Auth::id());

        return redirect()->route('produksi.orders.show', $order)
            ->with('success', 'Order draft created. Please assign PIC.');
    }

    public function show(ProductionOrder $order)
    {
        $order->load(['parcel.parcelItems.item', 'assignments.user', 'logs.user', 'wastes.item']);
        return view('produksi.orders.show', compact('order'));
    }

    public function destroy(ProductionOrder $order)
    {
        try {
            $order->delete();
            return back()->with('success', 'Order deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:production_orders,id'
        ]);

        try {
            $orders = ProductionOrder::whereIn('id', $request->ids)->get();
            $count = 0;
            
            foreach ($orders as $order) {
                /** @var ProductionOrder $order */
                if (!in_array($order->status, [ProductionStatusEnum::DRAFT, ProductionStatusEnum::CANCELLED])) {
                    continue; // Skip or throw exception based on strictness. Skipping for safety.
                }
                $order->delete();
                $count++;
            }
            
            if ($count == 0) {
                return back()->with('error', 'Tidak ada order yang bisa dihapus. Hanya status DRAFT atau CANCELLED yang boleh dihapus.');
            }

            return back()->with('success', $count . ' orders deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete orders: ' . $e->getMessage());
        }
    }

    // Status Transitions

    public function requestStock(ProductionOrder $order)
    {
        if ($order->assignments->isEmpty()) {
            return back()->with('error', 'Must assign PIC first.');
        }

        $this->productionService->requestStock($order, Auth::id());
        return back()->with('success', 'Stock requested to Warehouse.');
    }

    public function start(ProductionOrder $order)
    {
        try {
            $this->productionService->startProduction($order, Auth::id());
            return back()->with('success', 'Production started.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function finish(ProductionOrder $order)
    {
        try {
            $this->productionService->finishProduction($order, Auth::id());
            return back()->with('success', 'Production finished. Moved to Quality Control.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function passQC(Request $request, ProductionOrder $order)
    {
        try {
            // Process waste if any
            $waste = [];
            if ($request->has('waste')) {
                foreach ($request->waste as $itemId => $qty) {
                    if ($qty > 0) {
                        $waste[] = ['id' => $itemId, 'quantity' => $qty, 'reason' => $request->waste_reason[$itemId] ?? null];
                    }
                }
            }

            $this->productionService->passQC($order, Auth::id(), $waste, $request->qc_notes);
            return redirect()->route('produksi.orders.index')->with('success', 'Production order fully COMPLETED after QC.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function failQC(Request $request, ProductionOrder $order)
    {
        $request->validate(['fail_reason' => 'required|string']);
        
        try {
            $this->productionService->failQC($order, Auth::id(), $request->fail_reason);
            return redirect()->route('produksi.orders.show', $order)->with('warning', 'QC Failed. Order returned to In Progress.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateStatusKanban(Request $request, ProductionOrder $order)
    {
        try {
            $newStatus = ProductionStatusEnum::from($request->status);
            
            // Logic based on target status
            switch($newStatus) {
                case ProductionStatusEnum::WAITING_STOCK:
                    $this->productionService->requestStock($order, Auth::id());
                    break;
                case ProductionStatusEnum::IN_PROGRESS:
                    // Only support moving from WAITING_STOCK to IN_PROGRESS here
                    // If it's a fail QC, it should be done via failQC method
                    if ($order->status == ProductionStatusEnum::WAITING_STOCK) {
                        $this->productionService->startProduction($order, Auth::id());
                    } else {
                        throw new \Exception("Gunakan tombol 'Gagal QC' untuk retur dari QC.");
                    }
                    break;
                case ProductionStatusEnum::UNDER_QC:
                    $this->productionService->finishProduction($order, Auth::id());
                    break;
                default:
                    throw new \Exception("Gunakan halaman detail untuk status ini.");
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
