<?php

namespace App\Enums;

enum IncomeTypeEnum: string
{
    case SALES = 'sales';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::SALES => 'Penjualan Parcel',
            self::OTHER => 'Lainnya',
        };
    }
}
