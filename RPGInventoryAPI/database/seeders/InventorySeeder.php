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

        // PERSONAGES RESTANTES CON INVENTARIO ALEATORIO
        // LOOTEAR
        Inventory::factory()->count(10)->characterID(4)->loot()->create();
        Inventory::factory()->count(10)->characterID(4)->equip()->create();
        Inventory::factory()->count(10)->characterID(4)->unequip()->create();
        Inventory::factory()->count(10)->characterID(4)->drop()->create();

        Inventory::factory()->count(10)->characterID(5)->loot()->create();
        Inventory::factory()->count(10)->characterID(5)->equip()->create();
        Inventory::factory()->count(10)->characterID(5)->unequip()->create();
        Inventory::factory()->count(10)->characterID(5)->drop()->create();

        Inventory::factory()->count(10)->characterID(6)->loot()->create();
        Inventory::factory()->count(10)->characterID(6)->equip()->create();
        Inventory::factory()->count(10)->characterID(6)->unequip()->create();
        Inventory::factory()->count(10)->characterID(6)->drop()->create();
    }
}
