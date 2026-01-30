<?php

namespace App\Enums;

enum ProductionStatusEnum: string
{
    case DRAFT = 'draft';
    case ASSIGNED = 'assigned';
    case WAITING_STOCK = 'waiting_stock';
    case IN_PROGRESS = 'in_progress';
    case UNDER_QC = 'under_qc';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::ASSIGNED => 'PIC Ditugaskan',
            self::WAITING_STOCK => 'Menunggu Stok',
            self::IN_PROGRESS => 'Sedang Produksi',
            self::UNDER_QC => 'Dalam Pengecekan (QC)',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'gray',
            self::ASSIGNED => 'blue',
            self::WAITING_STOCK => 'yellow',
            self::IN_PROGRESS => 'orange',
            self::UNDER_QC => 'purple',
            self::COMPLETED => 'green',
            self::CANCELLED => 'red',
        };
    }

    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {
            self::DRAFT => in_array($newStatus, [self::ASSIGNED, self::CANCELLED]),
            self::ASSIGNED => in_array($newStatus, [self::ASSIGNED, self::WAITING_STOCK, self::CANCELLED]),
            self::WAITING_STOCK => in_array($newStatus, [self::IN_PROGRESS, self::CANCELLED]),
            self::IN_PROGRESS => in_array($newStatus, [self::UNDER_QC, self::CANCELLED]),
            self::UNDER_QC => in_array($newStatus, [self::COMPLETED, self::IN_PROGRESS, self::CANCELLED]),
            self::COMPLETED => false,
            self::CANCELLED => false,
        };
    }
}
