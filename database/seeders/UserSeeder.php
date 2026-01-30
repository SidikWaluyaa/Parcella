<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', RoleEnum::ADMIN)->first();

        User::firstOrCreate(
            ['email' => 'admin@parcella.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        // Optional: Create dummy users for other roles
        $gudangRole = Role::where('name', RoleEnum::GUDANG)->first();
        User::firstOrCreate(
            ['email' => 'gudang@parcella.com'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role_id' => $gudangRole->id,
                'is_active' => true,
            ]
        );
        
        $produksiRole = Role::where('name', RoleEnum::PRODUKSI)->first();
         User::firstOrCreate(
            ['email' => 'produksi@parcella.com'],
            [
                'name' => 'Staff Produksi',
                'password' => Hash::make('password'),
                'role_id' => $produksiRole->id,
                'is_active' => true,
            ]
        );
        
        $ownerRole = Role::where('name', RoleEnum::OWNER)->first();
         User::firstOrCreate(
            ['email' => 'owner@parcella.com'],
            [
                'name' => 'Business Owner',
                'password' => Hash::make('password'),
                'role_id' => $ownerRole->id,
                'is_active' => true,
            ]
        );
    }
}
