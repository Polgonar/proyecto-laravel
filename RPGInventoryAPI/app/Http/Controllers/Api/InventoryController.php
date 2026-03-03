<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Inventory;

class InventoryController extends Controller
{
    // INVENTORY calculado por movimientos
    public function showInventory()
    {
        //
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
