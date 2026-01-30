<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Enums\StockTransactionTypeEnum;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display a listing of recent stock in transactions.
     */
    public function index()
    {
        $transactions = StockTransaction::where('transaction_type', StockTransactionTypeEnum::PURCHASE)
            ->with(['item', 'createdBy'])
            ->latest()
            ->paginate(15);

        return view('gudang.stock-in.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new stock in.
     */
    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('gudang.stock-in.create', compact('items'));
    }

    /**
     * Store a newly created stock in transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date', 'after:today'],
            'notes' => ['nullable', 'string'],
        ]);

        $item = Item::findOrFail($request->item_id);

        $this->inventoryService->recordPurchase(
            $item,
            $request->quantity,
            $request->purchase_price,
            $request->notes,
            \Illuminate\Support\Facades\Auth::id(),
            $request->expiry_date
        );

        return redirect()->route('gudang.stock-in.index')
            ->with('success', 'Stok masuk berhasil dicatat.');
    }
}
