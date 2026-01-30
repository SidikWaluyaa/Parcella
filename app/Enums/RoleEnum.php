<?php

namespace App\Enums;

enum RoleEnum: string
{
    case ADMIN = 'admin';
    case GUDANG = 'gudang';
    case PRODUKSI = 'produksi';
    case FINANCE = 'finance';
    case OWNER = 'owner';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::GUDANG => 'Gudang',
            self::PRODUKSI => 'Produksi',
            self::FINANCE => 'Finance',
            self::OWNER => 'Owner',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => ['users', 'gudang', 'produksi', 'finance', 'dashboard'],
            self::GUDANG => ['gudang'],
            self::PRODUKSI => ['produksi'],
            self::FINANCE => ['finance'],
            self::OWNER => ['dashboard'],
        };
    }

    public function isReadOnly(): bool
    {
        return $this === self::OWNER;
    }
}
