<?php

namespace App\Console\Commands;

use App\Models\Item;
use App\Models\StockBalance;
use Illuminate\Console\Command;

class FixStockBalances extends Command
{
    protected $signature = 'fix:stock-balances';
    protected $description = 'Create missing stock balances for items';

    public function handle()
    {
        $items = Item::doesntHave('stockBalance')->get();
        $count = 0;
        
        foreach ($items as $item) {
            StockBalance::create([
                'item_id' => $item->id,
                'quantity' => rand(10, 200),
            ]);
            $count++;
        }
        
        $this->info("Fixed {$count} items with missing stock balances.");
    }
}
