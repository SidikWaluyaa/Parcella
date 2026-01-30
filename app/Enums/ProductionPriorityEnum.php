<?php

namespace App\Enums;

enum ProductionPriorityEnum: string
{
    case NORMAL = 'normal';
    case IMPORTANT = 'important';
    case URGENT = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'Normal',
            self::IMPORTANT => 'Penting',
            self::URGENT => 'Darurat (Urgent)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NORMAL => 'gray',
            self::IMPORTANT => 'orange',
            self::URGENT => 'red',
        };
    }
}
