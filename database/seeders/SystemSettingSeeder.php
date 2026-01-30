<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\SystemSetting::setVal(
            'low_stock_threshold', 
            '10', 
            'integer', 
            'Ambang batas stok rendah untuk memicu peringatan gudang.'
        );

        \App\Models\SystemSetting::setVal(
            'min_profit_margin_percent', 
            '15', 
            'integer', 
            'Margin profit minimum sebelum sistem memberikan peringatan keuangan.'
        );

        \App\Models\SystemSetting::setVal(
            'maintenance_mode', 
            '0', 
            'boolean', 
            'Aktifkan mode pemeliharaan untuk membatasi akses fitur tertentu.'
        );

        \App\Models\SystemSetting::setVal(
            'company_name', 
            'PARCELLA ENTERPRISE', 
            'string', 
            'Nama perusahaan yang muncul di laporan dan dashboard.'
        );
    }
}
