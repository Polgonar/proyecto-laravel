<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Character;

class InventoryController extends Controller
{
    // INVENTORY calculado por movimientos
    public function showInventory(Request $request, Character $character)
    {
        // ------------------------- CHAT GPT -------------------------
        if (
            $request->user()->role !== 'admin' &&
            $character->user_id !== $request->user()->id
        ) {
            abort(403);
        }

        return Inventory::where('character_id', $character->id)
            ->select(
                'item_id',
                DB::raw("
                    SUM(
                        CASE 
                            WHEN type IN ('loot','unequip') THEN 1
                            WHEN type IN ('drop','equip') THEN -1
                            ELSE 0
                        END
                    ) as total
                ")
            )
            ->groupBy('item_id')
            ->having('total', '>', 0)
            ->get();
        //-------------------------------------------------------------
    }

    // ITEMS equipados por slot
    public function showEquipment()
    {
        //
    }

    // Guardar movimiento
    public function store(Request $request)
    {
        $inventory = Inventory::create([
            'character_id' => auth()->id(),
            'item_id' => auth()->id(),
            'type' => $request->type,
        ]);

        return response()->json($inventory, 201);
    }
}
