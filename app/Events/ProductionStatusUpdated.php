<?php

namespace App\Events;

use App\Models\ProductionOrder;
use App\Enums\ProductionStatusEnum;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductionStatusUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $userId;
    public $action;
    public $oldStatus;
    public $newStatus;

    /**
     * Create a new event instance.
     */
    public function __construct(ProductionOrder $order, $userId, string $action, ?ProductionStatusEnum $oldStatus, ?ProductionStatusEnum $newStatus)
    {
        $this->order = $order;
        $this->userId = $userId;
        $this->action = $action;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }
}
