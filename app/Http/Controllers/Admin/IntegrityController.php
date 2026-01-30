<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionOrder;
use App\Models\Item;
use App\Models\Parcel;
use App\Models\User;
use App\Models\StockBalance;
use App\Models\StockBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IntegrityController extends Controller
{
    public function index()
    {
        // 1. Stuck Orders (No activity for > 3 days)
        $stuckOrders = ProductionOrder::where('status', '!=', 'completed')
            ->where('updated_at', '<', Carbon::now()->subDays(3))
            ->with(['parcel', 'requestedBy'])
            ->get();

        // 2. Hidden Records (Soft Deleted)
        $deletedData = [
            'users' => User::onlyTrashed()->get(),
            'items' => Item::onlyTrashed()->get(),
            'parcels' => Parcel::onlyTrashed()->get(),
            'orders' => ProductionOrder::onlyTrashed()->get(),
        ];

        // 3. Stock Variance Check
        $variances = [];
        $items = Item::all();
        foreach ($items as $item) {
            $batchSum = StockBatch::where('item_id', $item->id)->sum('current_quantity');
            $balance = StockBalance::where('item_id', $item->id)->first()->quantity ?? 0;
            
            if ($batchSum != $balance) {
                $variances[] = [
                    'item' => $item,
                    'batch_sum' => $batchSum,
                    'balance' => $balance,
                    'diff' => $batchSum - $balance
                ];
            }
        }

        return view('admin.integrity.index', compact('stuckOrders', 'deletedData', 'variances'));
    }

    public function syncStock(Request $request)
    {
        $itemId = $request->item_id;
        $batchSum = StockBatch::where('item_id', $itemId)->sum('current_quantity');
        
        StockBalance::updateOrCreate(
            ['item_id' => $itemId],
            ['quantity' => $batchSum]
        );

        return redirect()->back()->with('success', 'Stock balance synced successfully.');
    }

    public function restore(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        $modelMap = [
            'user' => User::class,
            'item' => Item::class,
            'parcel' => Parcel::class,
            'order' => ProductionOrder::class,
        ];

        if (isset($modelMap[$type])) {
            $modelMap[$type]::withTrashed()->find($id)->restore();
            return redirect()->back()->with('success', ucfirst($type) . ' restored successfully.');
        }

        return redirect()->back()->with('error', 'Invalid model type.');
    }

    public function forceDelete(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        $modelMap = [
            'user' => User::class,
            'item' => Item::class,
            'parcel' => Parcel::class,
            'order' => ProductionOrder::class,
        ];

        if (isset($modelMap[$type])) {
            $modelMap[$type]::withTrashed()->find($id)->forceDelete();
            return redirect()->back()->with('success', ucfirst($type) . ' permanently deleted.');
        }

        return redirect()->back()->with('error', 'Invalid model type.');
    }

    public function emptyTrash(Request $request)
    {
        $type = $request->type;

        $modelMap = [
            'user' => User::class,
            'item' => Item::class,
            'parcel' => Parcel::class,
            'order' => ProductionOrder::class,
        ];

        if (isset($modelMap[$type])) {
            $count = $modelMap[$type]::onlyTrashed()->count();
            $modelMap[$type]::onlyTrashed()->forceDelete();
            return redirect()->back()->with('success', ucfirst($type) . ' trash emptied (' . $count . ' records deleted).');
        }

        return redirect()->back()->with('error', 'Invalid model type.');
    }
}
