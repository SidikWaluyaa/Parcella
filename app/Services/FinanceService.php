<?php

namespace App\Services;

use App\Models\ProductionOrder;
use App\Models\Transaction;
use App\Models\ProductionCost;
use App\Models\Item;
use App\Models\Parcel;
use App\Enums\TransactionTypeEnum;
use App\Enums\ExpenseTypeEnum;
use App\Enums\IncomeTypeEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FinanceService
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }
    /**
     * Calculate and record production cost upon completion.
     */
    public function calculateProductionCost(ProductionOrder $order, $userId = null)
    {
        DB::transaction(function () use ($order, $userId) {
            $totalCost = 0;
            $items = $order->parcel->parcelItems;

            foreach ($items as $parcelItem) {
                // Get current average cost or purchase price from Item
                // For simplicity using current purchase_price, ideally FIFO/LIFO
                $unitCost = $parcelItem->item->purchase_price;
                $quantity = $parcelItem->quantity * $order->quantity;
                $lineTotal = $unitCost * $quantity;

                ProductionCost::create([
                    'production_order_id' => $order->id,
                    'item_id' => $parcelItem->item_id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'total_cost' => $lineTotal,
                ]);

                $totalCost += $lineTotal;
            }

            // Record as Expense Transaction (Internal)
            // or just updated Estimated Cost. 
            // In this system, we record it as a "Production Expense" linked to the order.
            
            $transaction = Transaction::create([
                'transaction_number' => 'TRX-PROD-' . $order->order_number,
                'transaction_date' => now(),
                'type' => TransactionTypeEnum::EXPENSE,
                'category' => 'Production',
                'amount' => $totalCost,
                'description' => "Production Cost for Order #{$order->order_number}",
                'reference_type' => ProductionOrder::class,
                'reference_id' => $order->id,
                'created_by' => $userId ?? Auth::id() ?? 1, // Fallback to auth or system
            ]);
            
            $transaction->expense()->create([
                'expense_type' => ExpenseTypeEnum::PRODUCTION,
            ]);
        });
    }

    /**
     * Record generic expense.
     */
    public function recordExpense(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $trx = Transaction::create([
                'transaction_number' => 'TRX-EXP-' . time() . '-' . rand(100, 999),
                'transaction_date' => $data['date'],
                'type' => TransactionTypeEnum::EXPENSE,
                'category' => $data['category'], // e.g., Operational
                'amount' => $data['amount'],
                'description' => $data['description'],
                'created_by' => $userId,
            ]);

            $trx->expense()->create([
                'expense_type' => $data['expense_type'], // Enum
                'vendor' => $data['vendor'] ?? null,
            ]);

            return $trx;
        });
    }

    /**
     * Automated recording when stock is purchased.
     */
    public function recordPurchaseExpense(Item $item, int $quantity, float $totalPrice, $userId)
    {
        return DB::transaction(function () use ($item, $quantity, $totalPrice, $userId) {
            $trx = Transaction::create([
                'transaction_number' => 'TRX-PUR-' . date('Ymd') . '-' . rand(1000, 9999),
                'transaction_date' => now(),
                'type' => TransactionTypeEnum::EXPENSE,
                'category' => 'Stock Purchase',
                'amount' => $totalPrice,
                'description' => "Otomatis: Pembelian {$quantity} {$item->unit} {$item->name}",
                'reference_type' => Item::class,
                'reference_id' => $item->id,
                'created_by' => $userId,
            ]);

            $trx->expense()->create([
                'expense_type' => ExpenseTypeEnum::PURCHASE,
            ]);

            return $trx;
        });
    }

    /**
     * Automated recording when a sale occurs.
     */
    public function recordSaleIncome(Parcel $parcel, int $quantity, float $totalPrice, $userId)
    {
        return DB::transaction(function () use ($parcel, $quantity, $totalPrice, $userId) {
            $trx = Transaction::create([
                'transaction_number' => 'TRX-SAL-' . date('Ymd') . '-' . rand(1000, 9999),
                'transaction_date' => now(),
                'type' => TransactionTypeEnum::INCOME,
                'category' => 'Sales',
                'amount' => $totalPrice,
                'description' => "Otomatis: Penjualan {$quantity}x Parcel {$parcel->name}",
                'reference_type' => Parcel::class,
                'reference_id' => $parcel->id,
                'created_by' => $userId,
            ]);

            $trx->income()->create([
                'income_type' => IncomeTypeEnum::SALES,
                'customer' => 'Customer Umum',
            ]);

            return $trx;
        });
    }

    /**
     * Check all parcels using this item and create alerts if margins drop below threshold.
     */
    public function checkAffectedParcels(Item $item)
    {
        // Use eager loading and chunking if there are many parcels
        $item->parcelItems()->with('parcel.parcelItems.item')->chunk(50, function($parcelItems) {
            foreach ($parcelItems as $parcelItem) {
                if ($parcelItem->parcel) {
                    $this->checkParcelMargin($parcelItem->parcel);
                }
            }
        });
    }

    /**
     * Calculate and alert if parcel margin is critically low.
     */
    public function checkParcelMargin(Parcel $parcel)
    {
        $totalCost = 0;
        // Reuse preloaded items if available
        $items = $parcel->relationLoaded('parcelItems') ? $parcel->parcelItems : $parcel->parcelItems()->with('item')->get();
        
        foreach ($items as $parcelItem) {
            $totalCost += $parcelItem->item->purchase_price * $parcelItem->quantity;
        }

        $sellingPrice = (float) $parcel->selling_price;
        $profit = $sellingPrice - $totalCost;
        $marginPercentage = $sellingPrice > 0 ? ($profit / $sellingPrice) * 100 : 0;

        // Threshold: Alert if margin < 15% (Example)
        $threshold = 15.00;

        if ($marginPercentage < $threshold) {
            // Find existing active alert or create new one
            $alert = \App\Models\MarginAlert::where('parcel_id', $parcel->uuid)
                ->where('status', 'active')
                ->first();

            if (!$alert) {
                \App\Models\MarginAlert::create([
                    'parcel_id' => $parcel->uuid,
                    'status' => 'active',
                    'current_margin' => $marginPercentage,
                    'threshold_margin' => $threshold,
                    'message' => "Peringatan: Margin keuntungan Parcel '{$parcel->name}' menipis menjadi " . number_format($marginPercentage, 2) . "% dikarenakan kenaikan harga bahan baku.",
                ]);

                // Send WA Notification for new alert
                $this->whatsappService->sendOwnerAlert(
                    "🚨 *PERINGATAN MARGIN PROFIT*\n\n" .
                    "Parcel: *{$parcel->name}*\n" .
                    "Margin Saat Ini: *".number_format($marginPercentage, 2)."%*\n" .
                    "Ambang Batas: *{$threshold}%*\n\n" .
                    "⚠️ Harga bahan baku naik. Disarankan untuk meninjau kembali harga jual parcel ini agar profit tetap terjaga."
                );
            } else {
                $alert->update([
                    'current_margin' => $marginPercentage,
                    'message' => "Peringatan: Margin keuntungan Parcel '{$parcel->name}' menipis menjadi " . number_format($marginPercentage, 2) . "% dikarenakan kenaikan harga bahan baku.",
                ]);
            }
        } else {
            // Resolve existing alerts if margin is back to healthy
            \App\Models\MarginAlert::where('parcel_id', $parcel->uuid)
                ->where('status', 'active')
                ->update(['status' => 'resolved']);
        }
    }
}
