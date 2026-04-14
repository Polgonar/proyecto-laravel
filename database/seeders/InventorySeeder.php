<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Log;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Inventory::query()->delete();

        // PERSONAGE 1 CON EQUIPAMIENTO COMPLETO
        // LOOTEAR
        Inventory::factory()->characterID(1)->itemID(1)->loot()->create();      // ITEM WEAPON
        Inventory::factory()->characterID(1)->itemID(7)->loot()->create();      // ITEM ARMOR HEAD
        Inventory::factory()->characterID(1)->itemID(10)->loot()->create();     // ITEM ARMOR BODY
        Inventory::factory()->characterID(1)->itemID(13)->loot()->create();     // ITEM CONSUMABLE
        // EQUIPAR
        Inventory::factory()->characterID(1)->itemID(1)->equip()->create();
        Inventory::factory()->characterID(1)->itemID(7)->equip()->create();
        Inventory::factory()->characterID(1)->itemID(10)->equip()->create();
        Inventory::factory()->characterID(1)->itemID(13)->equip()->create();

        // PERSONAGE 2 CON INVENTARIO NO VACIO PERO SN EQUIPAR
        // LOOTEAR
        Inventory::factory()->characterID(2)->itemID(2)->loot()->create();
        Inventory::factory()->characterID(2)->itemID(8)->loot()->create();
        Inventory::factory()->characterID(2)->itemID(11)->loot()->create();
        Inventory::factory()->characterID(2)->itemID(14)->loot()->create();

        // PERSONAGE 3 CON INVENTARIO VACIO
        // LOOTEAR
        Inventory::factory()->characterID(3)->itemID(3)->loot()->create();
        Inventory::factory()->characterID(3)->itemID(9)->loot()->create();
        Inventory::factory()->characterID(3)->itemID(12)->loot()->create();
        Inventory::factory()->characterID(3)->itemID(15)->loot()->create();
        // DROOPEAR
        Inventory::factory()->characterID(3)->itemID(3)->drop()->create();
        Inventory::factory()->characterID(3)->itemID(9)->drop()->create();
        Inventory::factory()->characterID(3)->itemID(12)->drop()->create();
        Inventory::factory()->characterID(3)->itemID(15)->drop()->create();

        // PERSONAGE 4
        Inventory::factory()->characterID(4)->itemID(7)->loot()->create();
        Inventory::factory()->characterID(4)->itemID(7)->equip()->create();
        Inventory::factory()->characterID(4)->itemID(3)->loot()->create();
        Inventory::factory()->characterID(4)->itemID(4)->loot()->create();
        Inventory::factory()->characterID(4)->itemID(4)->equip()->create();
        Inventory::factory()->characterID(4)->itemID(7)->unequip()->create();
        Inventory::factory()->characterID(4)->itemID(3)->drop()->create();
        Inventory::factory()->characterID(4)->itemID(4)->drop()->create();
        Inventory::factory()->characterID(4)->itemID(5)->loot()->create();
        Inventory::factory()->characterID(4)->itemID(7)->drop()->create();

        // PERSONAGE 5
        Inventory::factory()->characterID(5)->itemID(1)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(4)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(8)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(9)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(12)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(15)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(16)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(4)->equip()->create();
        Inventory::factory()->characterID(5)->itemID(3)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(8)->equip()->create();
        Inventory::factory()->characterID(5)->itemID(12)->equip()->create();
        Inventory::factory()->characterID(5)->itemID(18)->loot()->create();
        Inventory::factory()->characterID(5)->itemID(16)->equip()->create();
        Inventory::factory()->characterID(5)->itemID(12)->unequip()->create();
        Inventory::factory()->characterID(5)->itemID(4)->unequip()->create();
        Inventory::factory()->characterID(5)->itemID(3)->drop()->create();
        Inventory::factory()->characterID(5)->itemID(1)->drop()->create();
        Inventory::factory()->characterID(5)->itemID(8)->drop()->create();

        // PERSONAGE 6
        Inventory::factory()->characterID(6)->itemID(1)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(2)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(4)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(6)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(7)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(9)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(10)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(12)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(13)->loot()->create();
        Inventory::factory()->characterID(6)->itemID(2)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(7)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(10)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(13)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(2)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(1)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(7)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(10)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(13)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(1)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(6)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(6)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(4)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(4)->unequip()->create();
        Inventory::factory()->characterID(6)->itemID(1)->drop()->create();
        Inventory::factory()->characterID(6)->itemID(13)->drop()->create();
        Inventory::factory()->characterID(6)->itemID(6)->equip()->create();
        Inventory::factory()->characterID(6)->itemID(9)->equip()->create();

        foreach (Inventory::all() as $inventory) {
            Log::create([
                'action' => 'seed_inventory',
                'user_id' => null,
                'item_id' => $inventory->id,
                'character_id' => $inventory->character_id,
                'metadata' => [
                    'movement_id' => $inventory->id,
                    'type' => $inventory->item?->type,
                    'item_name' => $inventory->item?->name,
                ]
            ]);
        }
    }
}
