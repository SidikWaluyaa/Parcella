<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('gudang.stock-adjustment.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'notes' => ['required', 'string', 'max:255'],
        ]);

        $item = Item::findOrFail($request->item_id);

        try {
            $this->inventoryService->recordAdjustment(
                $item,
                $request->quantity,
                $request->notes,
                \Illuminate\Support\Facades\Auth::id()
            );

            return redirect()->route('gudang.items.index')
                ->with('success', 'Penyesuaian stok berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->withErrors(['quantity' => $e->getMessage()])->withInput();
        }
    }
}
