<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Inventory::query()->delete();
        Inventory::factory()->count(30)->loot()->create();
        Inventory::factory()->count(10)->equip()->create();
        Inventory::factory()->count(10)->unequip()->create();
        Inventory::factory()->count(10)->drop()->create();
    }
}
