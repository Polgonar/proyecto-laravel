<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::query()->delete();
        Item::factory()->count(10)->weapons()->weapon()->create();
        Item::factory()->count(5)->armor()->head()->create();
        Item::factory()->count(5)->armor()->body()->create();
        Item::factory()->count(10)->consumable()->nullable()->create();
    }
}
