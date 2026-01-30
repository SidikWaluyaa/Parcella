<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Gudang\DashboardController as GudangDashboard;
use App\Http\Controllers\Produksi\DashboardController as ProduksiDashboard;
use App\Http\Controllers\Finance\DashboardController as FinanceDashboard;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\IntegrityController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Fallback dashboard redirector
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    if ($user->hasRole('admin')) return redirect()->route('admin.dashboard');
    if ($user->hasRole('gudang')) return redirect()->route('gudang.dashboard');
    if ($user->hasRole('produksi')) return redirect()->route('produksi.dashboard');
    if ($user->hasRole('finance')) return redirect()->route('finance.dashboard');
    if ($user->hasRole('owner')) return redirect()->route('owner.dashboard');
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        
        // User Management
        Route::patch('/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

        // System Settings
        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

        // Data Integrity
        Route::get('/integrity', [IntegrityController::class, 'index'])->name('integrity.index');
        Route::post('/integrity/sync-stock', [IntegrityController::class, 'syncStock'])->name('integrity.sync-stock');
        Route::post('/integrity/restore', [IntegrityController::class, 'restore'])->name('integrity.restore');
        Route::post('/integrity/force-delete', [IntegrityController::class, 'forceDelete'])->name('integrity.force-delete');
        Route::post('/integrity/empty-trash', [IntegrityController::class, 'emptyTrash'])->name('integrity.empty-trash');
    });

    // Gudang Routes
    Route::middleware(['role:gudang'])->prefix('gudang')->name('gudang.')->group(function () {
        Route::get('/dashboard', [GudangDashboard::class, 'index'])->name('dashboard');
        
        // Master Barang
        Route::resource('items', \App\Http\Controllers\Gudang\ItemController::class);
        
        // Stock In (Purchase)
        Route::get('/stock-in', [\App\Http\Controllers\Gudang\StockInController::class, 'index'])->name('stock-in.index');
        Route::get('/stock-in/create', [\App\Http\Controllers\Gudang\StockInController::class, 'create'])->name('stock-in.create');
        Route::post('/stock-in', [\App\Http\Controllers\Gudang\StockInController::class, 'store'])->name('stock-in.store');

        // Stock Adjustment
        Route::get('/stock-adjustment/create', [\App\Http\Controllers\Gudang\StockAdjustmentController::class, 'create'])->name('stock-adjustment.create');
        Route::post('/stock-adjustment', [\App\Http\Controllers\Gudang\StockAdjustmentController::class, 'store'])->name('stock-adjustment.store');

        // Stock History (All Transactions)
        Route::get('/stock-history', [\App\Http\Controllers\Gudang\StockHistoryController::class, 'index'])->name('stock-history.index');

        // Production Order Approvals
        Route::get('/orders/pending', [\App\Http\Controllers\Gudang\OrderController::class, 'pending'])->name('orders.pending');
        Route::post('/orders/{order}/approve', [\App\Http\Controllers\Gudang\OrderController::class, 'approve'])->name('orders.approve');

        // Automated Procurement (Auto-PO)
        Route::get('/auto-purchase', [\App\Http\Controllers\Gudang\AutoPurchaseController::class, 'index'])->name('auto-purchase.index');
        Route::post('/auto-purchase/{purchaseOrder}/approve', [\App\Http\Controllers\Gudang\AutoPurchaseController::class, 'approve'])->name('auto-purchase.approve');
        Route::delete('/auto-purchase/{purchaseOrder}', [\App\Http\Controllers\Gudang\AutoPurchaseController::class, 'destroy'])->name('auto-purchase.destroy');
    });

    // Produksi Routes
    Route::middleware(['role:produksi'])->prefix('produksi')->name('produksi.')->group(function () {
        Route::get('/dashboard', [ProduksiDashboard::class, 'index'])->name('dashboard');
        
        // Master Parcel
        Route::resource('parcels', \App\Http\Controllers\Produksi\ParcelController::class);
        
        // Orders
        // Kanban Board
        Route::get('orders/kanban', [\App\Http\Controllers\Produksi\OrderController::class, 'kanban'])->name('orders.kanban');
        Route::post('orders/{order}/update-status-kanban', [\App\Http\Controllers\Produksi\OrderController::class, 'updateStatusKanban'])->name('orders.update-status-kanban');

        Route::delete('orders/bulk-destroy', [\App\Http\Controllers\Produksi\OrderController::class, 'bulkDestroy'])->name('orders.bulk-destroy');
        Route::resource('orders', \App\Http\Controllers\Produksi\OrderController::class);
        
        // Workflow Actions
        Route::get('orders/{order}/assign', [\App\Http\Controllers\Produksi\AssignmentController::class, 'create'])->name('orders.assign');
        Route::post('orders/{order}/assign', [\App\Http\Controllers\Produksi\AssignmentController::class, 'store'])->name('orders.assign.store');
        
        Route::post('orders/{order}/request-stock', [\App\Http\Controllers\Produksi\OrderController::class, 'requestStock'])->name('orders.request-stock');
        Route::post('orders/{order}/start', [\App\Http\Controllers\Produksi\OrderController::class, 'start'])->name('orders.start');
        Route::post('orders/{order}/finish', [\App\Http\Controllers\Produksi\OrderController::class, 'finish'])->name('orders.finish');
        Route::post('orders/{order}/pass-qc', [\App\Http\Controllers\Produksi\OrderController::class, 'passQC'])->name('orders.pass-qc');
        Route::post('orders/{order}/fail-qc', [\App\Http\Controllers\Produksi\OrderController::class, 'failQC'])->name('orders.fail-qc');
    });

    // Finance Routes
    Route::middleware(['role:finance'])->prefix('finance')->name('finance.')->group(function () {
        Route::get('/dashboard', [FinanceDashboard::class, 'index'])->name('dashboard');
        
        // Reports
        Route::get('/reports', [\App\Http\Controllers\Finance\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-pdf', [\App\Http\Controllers\Finance\ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        
        // Transactions
        Route::get('/transactions/create-income', [\App\Http\Controllers\Finance\TransactionController::class, 'createIncome'])->name('transactions.create-income');
        Route::post('/transactions/store-income', [\App\Http\Controllers\Finance\TransactionController::class, 'storeIncome'])->name('transactions.store-income');
        Route::get('/transactions/create-expense', [\App\Http\Controllers\Finance\TransactionController::class, 'createExpense'])->name('transactions.create-expense');
        Route::post('/transactions/store-expense', [\App\Http\Controllers\Finance\TransactionController::class, 'storeExpense'])->name('transactions.store-expense');
        Route::get('/transactions', [\App\Http\Controllers\Finance\TransactionController::class, 'index'])->name('transactions.index');
        Route::delete('/transactions/bulk-destroy', [\App\Http\Controllers\Finance\TransactionController::class, 'bulkDestroy'])->name('transactions.bulk-destroy');
        Route::delete('/transactions/{transaction}', [\App\Http\Controllers\Finance\TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::get('/transactions/{transaction}', [\App\Http\Controllers\Finance\TransactionController::class, 'show'])->name('transactions.show');

        // Sales Management (Automated Income)
        Route::get('/sales', [\App\Http\Controllers\Finance\SalesController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [\App\Http\Controllers\Finance\SalesController::class, 'create'])->name('sales.create');
        Route::post('/sales', [\App\Http\Controllers\Finance\SalesController::class, 'store'])->name('sales.store');
        Route::delete('/sales/bulk-destroy', [\App\Http\Controllers\Finance\SalesController::class, 'bulkDestroy'])->name('sales.bulk-destroy');
        Route::delete('/sales/{transaction}', [\App\Http\Controllers\Finance\SalesController::class, 'destroy'])->name('sales.destroy');
    });

    // Owner Routes
    Route::middleware(['role:owner'])->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');
        // Reports
    });
});

require __DIR__.'/auth.php';
