<?php

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    /**
     * Display a listing of all stock transactions.
     */
    public function index(Request $request)
    {
        $query = StockTransaction::with(['item', 'createdBy'])
            ->latest();

        if ($request->has('type') && $request->type != '') {
            $query->where('transaction_type', $request->type);
        }

        if ($request->has('item_id') && $request->item_id != '') {
            $query->where('item_id', $request->item_id);
        }

        $transactions = $query->paginate(20);

        return view('gudang.stock-history.index', compact('transactions'));
    }
}
