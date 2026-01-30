<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockTransaction;
use App\Models\StockBatch;
use App\Enums\StockTransactionTypeEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    protected $financeService;
    protected $whatsappService;

    public function __construct(FinanceService $financeService, WhatsAppService $whatsappService)
    {
        $this->financeService = $financeService;
        $this->whatsappService = $whatsappService;
    }
    /**
     * Create a new master item.
     */
    public function createItem(array $data): Item
    {
        return DB::transaction(function () use ($data) {
            $item = Item::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'unit' => $data['unit'],
                'minimum_stock' => $data['minimum_stock'] ?? 0,
                'purchase_price' => $data['purchase_price'] ?? 0,
            ]);

            // Initialize stock balance
            StockBalance::create([
                'item_id' => $item->id,
                'quantity' => 0,
            ]);

            return $item;
        });
    }

    /**
     * Update item details.
     */
    public function updateItem(Item $item, array $data): Item
    {
        $item->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? $item->description,
            'unit' => $data['unit'],
            'minimum_stock' => $data['minimum_stock'] ?? $item->minimum_stock,
            'purchase_price' => $data['purchase_price'] ?? $item->purchase_price,
        ]);

        return $item;
    }

    /**
     * Record a purchase (Stock In).
     */
    public function recordPurchase(Item $item, int $quantity, float $price, ?string $notes = null, $userId, $expiryDate = null): StockTransaction
    {
        return DB::transaction(function () use ($item, $quantity, $price, $notes, $userId, $expiryDate) {
            // Update item price if changed
            if ($price > 0 && $price != $item->purchase_price) {
                $item->update(['purchase_price' => $price]);
            }

            $balance = $item->stockBalance()->lockForUpdate()->first();

            if (!$balance) {
                $balance = $item->stockBalance()->create([
                    'quantity' => 0,
                    'item_id' => $item->id
                ]);
                
                if (!$balance) {
                     // Fallback/Retry or fetch again if create returns boolean (unlikely but safe)
                     $balance = $item->stockBalance()->lockForUpdate()->firstOrFail(); 
                }
            }

            $oldQuantity = $balance->quantity;
            $newQuantity = $oldQuantity + $quantity;

            // Update balance
            $balance->update([
                'quantity' => $newQuantity,
                'last_updated_by' => $userId,
            ]);

            // Create immutable log
            $transaction = StockTransaction::create([
                'item_id' => $item->id,
                'transaction_type' => StockTransactionTypeEnum::PURCHASE,
                'quantity' => $quantity,
                'balance_before' => $oldQuantity,
                'balance_after' => $newQuantity,
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            // Create Batch Tracking
            StockBatch::create([
                'item_id' => $item->id,
                'batch_number' => 'BATCH-' . date('Ymd') . '-' . rand(100, 999),
                'expiry_date' => $expiryDate,
                'initial_quantity' => $quantity,
                'current_quantity' => $quantity,
                'purchase_price' => $price,
            ]);

            // Automate Financial Record
            $this->financeService->recordPurchaseExpense($item, $quantity, $quantity * $price, $userId);

            // AUTOMATION: Check if this price change affects any parcel margins
            $this->financeService->checkAffectedParcels($item);

            return $transaction;
        });
    }

    /**
     * Check if stock is available for a list of items.
     * Throws an exception if any item is insufficient.
     */
    public function checkStockAvailability(array $items)
    {
        foreach ($items as $itemData) {
            $item = Item::findOrFail($itemData['item_id']);
            $quantity = $itemData['quantity'];
            $balance = $item->stockBalance?->quantity ?? 0;

            if ($balance < $quantity) {
                throw new \Exception("Stok tidak mencukupi untuk: {$item->name} (Butuh: {$quantity}, Tersedia: {$balance})");
            }
        }
    }

    /**
     * Deduct stock for production.
     */
    public function deductStockForProduction($productionOrderId, $items, $userId)
    {
        return DB::transaction(function () use ($productionOrderId, $items, $userId) {
            foreach ($items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                $quantity = $itemData['quantity'];

                $balance = $item->stockBalance()->lockForUpdate()->first();

                if (!$balance) {
                    $balance = $item->stockBalance()->create([
                        'quantity' => 0,
                        'item_id' => $item->id
                    ]);
                }

                $oldQuantity = $balance->quantity;
                $newQuantity = $oldQuantity - $quantity;

                if ($newQuantity < 0) {
                    throw new \Exception("Insufficient stock for item: {$item->name}");
                }

                // 1. Batch-Level Deduction (FEFO: First Expired First Out)
                $remainingToDeduct = $quantity;
                $batches = StockBatch::where('item_id', $item->id)
                    ->where('current_quantity', '>', 0)
                    ->orderByRaw('expiry_date IS NULL, expiry_date ASC') // Use batches with earlier expiry first, no-expiry batches last
                    ->orderBy('created_at', 'asc')
                    ->get();

                foreach ($batches as $batch) {
                    if ($remainingToDeduct <= 0) break;

                    $deductFromThisBatch = min($batch->current_quantity, $remainingToDeduct);
                    StockBatch::where('id', $batch->id)->decrement('current_quantity', $deductFromThisBatch);
                    
                    // Traceability: Record batch usage
                    DB::table('production_order_batches')->insert([
                        'production_order_id' => $productionOrderId,
                        'stock_batch_id' => $batch->id,
                        'quantity_used' => $deductFromThisBatch,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $remainingToDeduct -= $deductFromThisBatch;
                }

                // 2. Global Balance Update
                $balance->update([
                    'quantity' => $newQuantity,
                    'last_updated_by' => $userId,
                ]);

                StockTransaction::create([
                    'item_id' => $item->id,
                    'transaction_type' => StockTransactionTypeEnum::PRODUCTION_USE,
                    'quantity' => -$quantity, // Negative for outgoing
                    'balance_before' => $oldQuantity,
                    'balance_after' => $newQuantity,
                    'reference_type' => \App\Models\ProductionOrder::class,
                    'reference_id' => $productionOrderId,
                    'created_by' => $userId,
                ]);

                // AUTOMATION: Check for low stock and create Auto-PO draft
                $this->checkAndCreateAutoPO($item);
            }
        });
    }

    /**
     * Check if item needs restocking and create a draft PO.
     */
    protected function checkAndCreateAutoPO(Item $item)
    {
        $currentBalance = $item->stockBalance?->quantity ?? 0;
        
        if ($currentBalance <= $item->minimum_stock) {
            // Check if there is already a pending or draft PO for this item
            $existingPO = \App\Models\PurchaseOrder::where('item_id', $item->id)
                ->whereIn('status', ['draft', 'approved'])
                ->exists();

            if (!$existingPO) {
                // Suggest quantity: Double the minimum stock or at least 10 units
                $suggestedQuantity = max($item->minimum_stock * 2, 10);
                
                \App\Models\PurchaseOrder::create([
                    'item_id' => $item->id,
                    'quantity_suggested' => $suggestedQuantity,
                    'status' => 'draft',
                    'notes' => 'Otomatis: Stok di bawah batas minimum.',
                ]);

                // Send WA Notification
                $this->whatsappService->sendOwnerAlert(
                    "📦 *STOK MENIPIS (Auto-PO)*\n\n" .
                    "Barang: *{$item->name}*\n" .
                    "Stok Saat Ini: *{$currentBalance}* {$item->unit}\n" .
                    "Min. Stok: *{$item->minimum_stock}* {$item->unit}\n\n" .
                    "Sistem telah membuat draf pesanan otomatis sebanyak *{$suggestedQuantity}* {$item->unit}.\n" .
                    "Silakan cek menu *Pesanan Otomatis* di dashboard."
                );
            }
        }
    }

    /**
     * Get items that are below minimum stock.
     */
    public function getLowStockItems()
    {
        return Item::whereHas('stockBalance', function ($query) {
            $query->whereRaw('stock_balances.quantity <= items.minimum_stock');
        })->with('stockBalance')->get();
    }

    /**
     * Get pending production orders waiting for stock.
     */
    public function getPendingOrders(int $limit = 5)
    {
        return \App\Models\ProductionOrder::with(['parcel', 'requestedBy'])
            ->where('status', \App\Enums\ProductionStatusEnum::WAITING_STOCK)
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * Get batches that are expiring within the next specified days.
     */
    public function getExpiringBatches(int $days = 30)
    {
        return StockBatch::with('item')
            ->where('current_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays($days))
            ->orderBy('expiry_date', 'asc')
            ->get();
    }

    /**
     * Record a stock adjustment (Opname, Damaged, Found, etc.)
     */
    public function recordAdjustment(Item $item, int $quantity, string $notes, $userId): StockTransaction
    {
        return DB::transaction(function () use ($item, $quantity, $notes, $userId) {
            $balance = $item->stockBalance()->lockForUpdate()->first();

            if (!$balance) {
                $balance = $item->stockBalance()->create([
                    'quantity' => 0,
                    'item_id' => $item->id
                ]);
            }

            $oldQuantity = $balance->quantity;
            $newQuantity = $oldQuantity + $quantity;

            if ($newQuantity < 0) {
                throw new \Exception("Stok tidak boleh negatif setelah penyesuaian.");
            }

            // --- BATCH SYNCHRONIZATION ---
            if ($quantity > 0) {
                // Addition: Create a new adjustment batch
                StockBatch::create([
                    'item_id' => $item->id,
                    'batch_number' => 'ADJ-' . now()->format('YmdHis'),
                    'initial_quantity' => $quantity,
                    'current_quantity' => $quantity,
                    'purchase_price' => $item->purchase_price,
                    'notes' => 'Stock Adjustment: ' . $notes
                ]);
            } elseif ($quantity < 0) {
                // Deduction: Use FEFO to deduct from existing batches
                $remainingToDeduct = abs($quantity);
                $batches = StockBatch::where('item_id', $item->id)
                    ->where('current_quantity', '>', 0)
                    ->orderByRaw('expiry_date IS NULL, expiry_date ASC')
                    ->orderBy('created_at', 'asc')
                    ->lockForUpdate()
                    ->get();

                foreach ($batches as $batch) {
                    if ($remainingToDeduct <= 0) break;

                    $deductFromThisBatch = min($batch->current_quantity, $remainingToDeduct);
                    StockBatch::where('id', $batch->id)->decrement('current_quantity', $deductFromThisBatch);
                    $remainingToDeduct -= $deductFromThisBatch;
                }

                if ($remainingToDeduct > 0) {
                    throw new \Exception("Gagal menyesuaikan batch: Stok di batch tidak mencukupi meskipun saldo global ada.");
                }
            }

            // Update balance
            $balance->update([
                'quantity' => $newQuantity,
                'last_updated_by' => $userId,
            ]);

            // Create transaction log
            return StockTransaction::create([
                'item_id' => $item->id,
                'transaction_type' => StockTransactionTypeEnum::ADJUSTMENT,
                'quantity' => $quantity,
                'balance_before' => $oldQuantity,
                'balance_after' => $newQuantity,
                'notes' => $notes,
                'created_by' => $userId,
            ]);
        });
    }
}
