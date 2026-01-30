<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Enums\TransactionTypeEnum;
use App\Enums\ExpenseTypeEnum;
use App\Enums\IncomeTypeEnum;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    public function index()
    {
        $transactions = Transaction::latest()->paginate(15);
        return view('finance.transactions.index', compact('transactions'));
    }

    public function createIncome()
    {
        return view('finance.transactions.create-income');
    }

    public function storeIncome(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'income_type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
            'customer' => ['nullable', 'string'],
        ]);

        // Manually handling creation here or extend Service
        // Let's extend Service or use logic here since it's simple
        // Using Service is cleaner.
        
        // I need to update FinanceService to handle Income explicitly if not present,
        // but I see I only made recordExpense. Let's do it here or update service.
        // For speed, I'll do it inline or add a recordIncome to service.
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $trx = Transaction::create([
                'transaction_number' => 'TRX-INC-' . time(),
                'transaction_date' => $validated['date'],
                'type' => TransactionTypeEnum::INCOME,
                'category' => 'Income',
                'amount' => $validated['amount'],
                'description' => $validated['description'],
                'created_by' => Auth::id(),
            ]);

            $trx->income()->create([
                'income_type' => IncomeTypeEnum::from($validated['income_type']),
                'customer' => $validated['customer'] ?? null,
            ]);
        });

        return redirect()->route('finance.transactions.index')->with('success', 'Income recorded.');
    }

    public function createExpense()
    {
        return view('finance.transactions.create-expense');
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_type' => ['required', 'string'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
            'vendor' => ['nullable', 'string'],
        ]);

        $this->financeService->recordExpense([
            'amount' => $validated['amount'],
            'expense_type' => ExpenseTypeEnum::from($validated['expense_type']),
            'description' => $validated['description'],
            'category' => 'Operational', // Simplified
            'date' => $validated['date'],
            'vendor' => $validated['vendor'] ?? null,
        ], Auth::id());

        return redirect()->route('finance.transactions.index')->with('success', 'Expense recorded.');
    }
    
    public function show(Transaction $transaction)
    {
        return view('finance.transactions.show', compact('transaction'));
    }

    public function destroy(Transaction $transaction)
    {
        try {
            $transaction->delete();
            return back()->with('success', 'Transaksi berhasil dihapus.');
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
            $count = Transaction::whereIn('id', $request->ids)->delete();
            return back()->with('success', $count . ' transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
