<?php

namespace App\Listeners;

use App\Events\ProductionStatusUpdated;
use App\Models\ProductionLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogProductionActivity
{
    /**
     * Handle the event.
     */
    public function handle(ProductionStatusUpdated $event): void
    {
        ProductionLog::create([
            'production_order_id' => $event->order->id,
            'user_id' => $event->userId,
            'action' => $event->action,
            'old_status' => $event->oldStatus?->value,
            'new_status' => $event->newStatus?->value,
        ]);
        
        // Future extensibility: 
        // If status is COMPLETED, we could dispatch another event like 'NotifyOwner' here
    }
}
