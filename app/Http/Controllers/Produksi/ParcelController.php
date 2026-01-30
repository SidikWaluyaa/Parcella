<?php

namespace App\Http\Controllers\Produksi;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Item;
use App\Services\ProductionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParcelController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    public function index()
    {
        $parcels = Parcel::withCount('parcelItems')->latest()->paginate(10);
        return view('produksi.parcels.index', compact('parcels'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('produksi.parcels.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => ['required', 'unique:parcels,code'],
            'name' => ['required', 'string', 'max:255'],
            'selling_price' => ['required', 'numeric'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Transform simplified array for service
        $items = [];
        foreach ($request->items as $itemData) {
            $items[] = [
                'id' => $itemData['id'],
                'quantity' => $itemData['quantity']
            ];
        }

        $this->productionService->createParcel($request->only(['code', 'name', 'selling_price', 'description']), $items);

        return redirect()->route('produksi.parcels.index')
            ->with('success', 'Parcel created successfully.');
    }

    public function show(Parcel $parcel)
    {
        $parcel->load('parcelItems.item');
        return view('produksi.parcels.show', compact('parcel'));
    }

    public function edit(Parcel $parcel)
    {
        $parcel->load('parcelItems');
        $items = Item::orderBy('name')->get();
        return view('produksi.parcels.edit', compact('parcel', 'items'));
    }

    public function update(Request $request, Parcel $parcel)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'selling_price' => ['required', 'numeric'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        // Transform simplified array for service
        $items = [];
        foreach ($request->items as $itemData) {
            $items[] = [
                'id' => $itemData['id'],
                'quantity' => $itemData['quantity']
            ];
        }

        $this->productionService->updateParcel($parcel, $request->only(['name', 'selling_price', 'description']), $items);

        return redirect()->route('produksi.parcels.index')
            ->with('success', 'Parcel updated successfully.');
    }
}
