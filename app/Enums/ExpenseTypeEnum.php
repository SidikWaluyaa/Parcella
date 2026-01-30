<?php

namespace App\Enums;

enum ExpenseTypeEnum: string
{
    case PURCHASE = 'purchase';
    case OPERATIONAL = 'operational';
    case PRODUCTION = 'production';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::PURCHASE => 'Pembelian Bahan',
            self::OPERATIONAL => 'Operasional',
            self::PRODUCTION => 'Biaya Produksi',
            self::OTHER => 'Lainnya',
        };
    }
}
