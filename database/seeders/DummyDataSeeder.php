<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Parcel;
use App\Models\ProductionOrder;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have users first (UserSeeder should have run, but just in case)
        if (User::count() === 0) {
            $this->call(UserSeeder::class);
        }

        // Clear existing data to avoid duplication/mixed languages
        $this->command->info('Truncating tables...');
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Transaction::truncate();
        ProductionOrder::truncate();
        \Illuminate\Support\Facades\DB::table('parcel_items')->truncate();
        Parcel::truncate();
        \Illuminate\Support\Facades\DB::table('stock_transactions')->truncate();
        \Illuminate\Support\Facades\DB::table('stock_balances')->truncate();
        Item::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Create Items
        $this->command->info('Creating Items...');
        $items = Item::factory()->count(50)->create();

        // 2. Create Parcels and attach Items
        $this->command->info('Creating Parcels with Items...');
        $parcels = Parcel::factory()->count(10)->create();

        foreach ($parcels as $parcel) {
            // Attach 3 to 6 random items to each parcel
            $randomItems = $items->random(rand(3, 6));
            foreach ($randomItems as $item) {
                // Attach with pivot data (quantity)
                // Assuming 'parcel_items' table and method 'items' on Parcel model
                // checking Parcel.php: return $this->belongsToMany(Item::class, 'parcel_items')->withPivot('quantity')...
                $parcel->items()->attach($item->id, ['quantity' => rand(1, 5)]);
            }
        }

        // 3. Create Production Orders
        $this->command->info('Creating Production Orders...');
        // We need ensuring we pick valid parcels
        ProductionOrder::factory()
            ->count(20)
            ->recycle($parcels) // Use existing parcels
            ->create();

        // 4. Create Transactions
        $this->command->info('Creating Finance Transactions...');
        Transaction::factory()->count(50)->create();
        
        $this->command->info('Dummy data seeded successfully!');
    }
}
