<?php

namespace App\Enums;

enum StockTransactionTypeEnum: string
{
    case PURCHASE = 'purchase';
    case PRODUCTION_REQUEST = 'production_request';
    case PRODUCTION_USE = 'production_use';
    case ADJUSTMENT = 'adjustment';

    public function label(): string
    {
        return match($this) {
            self::PURCHASE => 'Pembelian',
            self::PRODUCTION_REQUEST => 'Request Produksi',
            self::PRODUCTION_USE => 'Pemakaian Produksi',
            self::ADJUSTMENT => 'Penyesuaian',
        };
    }

    public function isIncoming(): bool
    {
        return $this === self::PURCHASE;
    }

    public function isOutgoing(): bool
    {
        return in_array($this, [self::PRODUCTION_REQUEST, self::PRODUCTION_USE]);
    }
}
