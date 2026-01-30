<?php

namespace App\Services;

use App\Models\Parcel;
use App\Models\ProductionOrder;
use App\Models\ProductionAssignment;
use App\Models\ProductionLog;
use App\Models\Item;
use App\Enums\ProductionStatusEnum;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    protected $inventoryService;
    protected $financeService;
    protected $whatsappService;

    public function __construct(
        InventoryService $inventoryService, 
        FinanceService $financeService,
        WhatsAppService $whatsappService
    ) {
        $this->inventoryService = $inventoryService;
        $this->financeService = $financeService;
        $this->whatsappService = $whatsappService;
    }

    /**
     * Create a new Parcel with Bill of Materials.
     */
    public function createParcel(array $data, array $items): Parcel
    {
        return DB::transaction(function () use ($data, $items) {
            $parcel = Parcel::create([
                'code' => $data['code'],
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'selling_price' => $data['selling_price'],
                'estimated_cost' => $data['estimated_cost'] ?? 0,
            ]);

            foreach ($items as $item) {
                $parcel->parcelItems()->create([
                    'item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            return $parcel;
        });
    }

    /**
     * Update an existing Parcel and its Bill of Materials.
     */
    public function updateParcel(Parcel $parcel, array $data, array $items): Parcel
    {
        return DB::transaction(function () use ($parcel, $data, $items) {
            $parcel->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'selling_price' => $data['selling_price'],
                'estimated_cost' => $data['estimated_cost'] ?? 0,
            ]);

            // Sync items: simplest way is to delete and recreate
            $parcel->parcelItems()->delete();

            foreach ($items as $item) {
                $parcel->parcelItems()->create([
                    'item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            return $parcel;
        });
    }

    /**
     * Create a Production Order (Draft).
     */
    public function createOrder(array $data, $userId): ProductionOrder
    {
        return DB::transaction(function () use ($data, $userId) {
            $order = ProductionOrder::create([
                'order_number' => 'ORD-' . date('Ymd') . '-' . rand(1000, 9999),
                'parcel_id' => $data['parcel_id'],
                'customer_name' => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'quantity' => $data['quantity'],
                'priority' => $data['priority'] ?? \App\Enums\ProductionPriorityEnum::NORMAL,
                'due_date' => $data['due_date'] ?? null,
                'status' => ProductionStatusEnum::DRAFT,
                'requested_by' => $userId,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->logActivity($order, $userId, 'Created production order draft');

            return $order;
        });
    }

    /**
     * Assign PIC to a production order.
     */
    public function assignPIC(ProductionOrder $order, array $userIds, $assignedBy)
    {
        DB::transaction(function () use ($order, $userIds, $assignedBy) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            // Validate transition
            if (!$order->status->canTransitionTo(ProductionStatusEnum::ASSIGNED)) {
                throw new \Exception("Cannot assign PIC for order in status {$order->status->label()}");
            }

            // Sync assignments
            $order->assignments()->delete(); // Remove old assignments if any
            foreach ($userIds as $userId) {
                ProductionAssignment::create([
                    'production_order_id' => $order->id,
                    'user_id' => $userId,
                    'assigned_at' => now(),
                    'assigned_by' => $assignedBy,
                ]);
            }

            $oldStatus = $order->status;
            $order->update(['status' => ProductionStatusEnum::ASSIGNED]);

            $this->logActivity($order, $assignedBy, 'Assigned PICs', $oldStatus, ProductionStatusEnum::ASSIGNED);
        });
    }

    /**
     * Request Stock (Move to Waiting Stock).
     */
    public function requestStock(ProductionOrder $order, $userId)
    {
        DB::transaction(function () use ($order, $userId) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            // Calculate items needed
            $itemsNeeded = $this->getItemsNeeded($order);
            
            // 1. Validate stock availability before requesting
            $this->inventoryService->checkStockAvailability($itemsNeeded);
            
            $oldStatus = $order->status;
            $order->update(['status' => ProductionStatusEnum::WAITING_STOCK]);
            
            $this->logActivity($order, $userId, 'Requested stock', $oldStatus, ProductionStatusEnum::WAITING_STOCK);
        });
    }

    /**
     * Start Production (Stock Approved & Dedduted).
     */
    public function startProduction(ProductionOrder $order, $userId)
    {
        DB::transaction(function () use ($order, $userId) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (!$order->status->canTransitionTo(ProductionStatusEnum::IN_PROGRESS)) {
                throw new \Exception("Cannot start production. Current status: {$order->status->label()}");
            }

            // 1. Calculate items needed
            $itemsNeeded = $this->getItemsNeeded($order);

            // 2. Deduct stock via InventoryService
            $this->inventoryService->deductStockForProduction($order->id, $itemsNeeded, $userId);

            // 3. Update status
            $oldStatus = $order->status;
            $order->update([
                'status' => ProductionStatusEnum::IN_PROGRESS,
                'started_at' => now(),
                'approved_by' => $userId // The one who approves stock starts production essentially
            ]);

            $this->logActivity($order, $userId, 'Stock approved & Production started', $oldStatus, ProductionStatusEnum::IN_PROGRESS);
        });
    }

    /**
     * Finish Production and move to Quality Control (QC).
     */
    public function finishProduction(ProductionOrder $order, $userId)
    {
        DB::transaction(function () use ($order, $userId) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (!$order->status->canTransitionTo(ProductionStatusEnum::UNDER_QC)) {
                throw new \Exception("Cannot move to QC. Current status: {$order->status->label()}");
            }

            $oldStatus = $order->status;
            $order->update([
                'status' => ProductionStatusEnum::UNDER_QC,
                'completed_at' => now()
            ]);

            $this->logActivity($order, $userId, 'Production finished, moved to QC', $oldStatus, ProductionStatusEnum::UNDER_QC);
        });
    }

    /**
     * Pass Quality Control and formally complete production.
     */
    public function passQC(ProductionOrder $order, $userId, array $waste = [], ?string $notes = null)
    {
        DB::transaction(function () use ($order, $userId, $waste, $notes) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== ProductionStatusEnum::UNDER_QC) {
                throw new \Exception("Order must be Under QC to pass.");
            }

            // Record Waste if any
            foreach ($waste as $wasteData) {
                \App\Models\ProductionWaste::create([
                    'production_order_id' => $order->id,
                    'item_id' => $wasteData['id'],
                    'quantity' => $wasteData['quantity'],
                    'reason' => $wasteData['reason'] ?? 'Produksi Waste: ' . $order->order_number,
                ]);
            }

            $oldStatus = $order->status;
            $order->update([
                'status' => ProductionStatusEnum::COMPLETED,
                'qc_passed_at' => now(),
                'qc_notes' => $notes
            ]);

            // Calculate final costs
            $this->financeService->calculateProductionCost($order, $userId);

            // Increment Parcel Stock
            $order->parcel->increment('stock', $order->quantity);

            // AUTOMATION: Record Sale Income automatically upon completion
            $totalSalePrice = $order->parcel->selling_price * $order->quantity;
            $this->financeService->recordSaleIncome(
                $order->parcel,
                $order->quantity,
                (float) $totalSalePrice,
                $userId
            );

            $this->logActivity($order, $userId, 'QC Passed & Production Completed', $oldStatus, ProductionStatusEnum::COMPLETED);

            // Send WhatsApp Notification to Customer if phone exists
            if ($order->customer_phone) {
                $message = "Halo *{$order->customer_name}*,\n\n";
                $message .= "Kami informasikan bahwa pesanan Anda *{$order->order_number}* (_{$order->parcel->name}_) sebanyak *{$order->quantity} unit* telah *SELESAI* diproduksi dan lulus QC.\n\n";
                $message .= "Tim kami akan segera menghubungi Anda untuk proses pengiriman/pengambilan.\n\n";
                $message .= "Terima kasih telah memesan di *Parcella*! 🙏";
                
                try {
                    $this->whatsappService->sendMessage($order->customer_phone, $message);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send production completion WA: " . $e->getMessage());
                }
            }
        });
    }

    /**
     * Fail Quality Control and return to production phase.
     */
    public function failQC(ProductionOrder $order, $userId, string $reason)
    {
        DB::transaction(function () use ($order, $userId, $reason) {
            // Re-fetch with lock for update
            $order = ProductionOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== ProductionStatusEnum::UNDER_QC) {
                throw new \Exception("Order must be Under QC to fail.");
            }

            $oldStatus = $order->status;
            $order->update([
                'status' => ProductionStatusEnum::IN_PROGRESS,
                'qc_failed_at' => now(),
                'qc_notes' => "Gagal QC: " . $reason
            ]);

            $this->logActivity($order, $userId, 'QC Failed, returned to In Progress', $oldStatus, ProductionStatusEnum::IN_PROGRESS);
        });
    }

    protected function getItemsNeeded(ProductionOrder $order): array
    {
        $parcel = $order->parcel;
        $itemsNeeded = [];
        foreach ($parcel->parcelItems as $parcelItem) {
            $itemsNeeded[] = [
                'item_id' => $parcelItem->item_id,
                'quantity' => $parcelItem->quantity * $order->quantity
            ];
        }
        return $itemsNeeded;
    }

    protected function logActivity($order, $userId, $action, $oldStatus = null, $newStatus = null)
    {
        \App\Events\ProductionStatusUpdated::dispatch($order, $userId, $action, $oldStatus, $newStatus);
    }
}
