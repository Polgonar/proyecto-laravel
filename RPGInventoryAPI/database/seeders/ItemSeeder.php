<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Log;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::query()->delete();
        Item::factory()->count(6)->weapons()->weapon()->create();
        Item::factory()->count(3)->armor()->head()->create();
        Item::factory()->count(3)->armor()->body()->create();
        Item::factory()->count(6)->consumable()->nullable()->create();

        foreach (Item::all() as $item) {
            Log::create([
                'action' => 'seed_item',
                'user_id' => null,
                'item_id' => $item->id,
                'metadata' => [
                    'name' => $item->name,
                    'type' => $item->type,
                    'slot' => $item->slot,
                    'power' => $item->power
                ]
            ]);
        }
    }
}
