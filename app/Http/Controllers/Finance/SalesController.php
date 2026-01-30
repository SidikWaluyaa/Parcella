<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    /**
     * Display a listing of sales (Income transactions).
     */
    public function index(): View
    {
        $sales = Transaction::where('category', 'Sales')
            ->latest()
            ->paginate(15);

        return view('finance.sales.index', compact('sales'));
    }

    /**
     * Show the form for recording a sale.
     */
    public function create(): View
    {
        $parcels = Parcel::where('is_active', true)->where('stock', '>', 0)->get();
        return view('finance.sales.create', compact('parcels'));
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parcel_id' => 'required|exists:parcels,id',
            'quantity' => 'required|integer|min:1',
            'sale_price' => 'required|numeric|min:0',
        ]);

        $parcel = Parcel::findOrFail($validated['parcel_id']);

        if ($parcel->stock < $validated['quantity']) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia: {$parcel->stock}");
        }

        try {
            DB::transaction(function () use ($parcel, $validated) {
                // 1. Deduct Parcel Stock
                $parcel->decrement('stock', $validated['quantity']);

                // 2. Automate Financial Record (Income)
                $totalPrice = $validated['sale_price'] * $validated['quantity'];
                $this->financeService->recordSaleIncome($parcel, $validated['quantity'], $totalPrice, \Illuminate\Support\Facades\Auth::id());
            });

            return redirect()->route('finance.sales.index')->with('success', 'Penjualan berhasil dicatat dan stok telah diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function destroy(Transaction $transaction)
    {
        try {
            $transaction->delete(); // Soft delete if model has it, or force delete
            return back()->with('success', 'Catatan penjualan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:transactions,id'
        ]);

        try {
            Transaction::whereIn('id', $request->ids)->delete();
            return back()->with('success', count($request->ids) . ' catatan penjualan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
