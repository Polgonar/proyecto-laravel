<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Character;
use App\Models\Log;
use App\Http\Requests\InventoryMovementRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InventoryController extends Controller
{
    use AuthorizesRequests;

    // Items calculados en inventario
    public function showInventory(Request $request, Character $character)
    {
        $this->authorize('view', $character);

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
    }

    // Items calculados en equipamiento (weapon, head, body, nullable)
    public function showEquipment(Request $request, Character $character)
    {
        $this->authorize('view', $character);

        return Inventory::where('character_id', $character->id)
            ->select(
                'item_id',
                DB::raw("
                    SUM(
                        CASE 
                            WHEN type IN ('equip') THEN 1
                            WHEN type IN ('unequip') THEN -1
                            ELSE 0
                        END
                    ) as total
                ")
            )
            ->groupBy('item_id')
            ->having('total', '>', 0)
            ->get();
    }

    // Guardar movimiento
    public function store(InventoryMovementRequest $request)
    {
        $character = Character::findOrFail($request->character_id);
        $this->authorize('update', $character);
        $inventory = Inventory::create([
            'character_id' => $request->character_id,
            'item_id' => $request->item_id,
            'type' => $request->type,
            'executed_at' => now(),
        ]);

        Log::create([
            'action' => 'create_inventory_movement',
            'user_id' => auth()->id(),
            'character_id' => $request->character_id,
            'item_id' => $request->item_id,
            'metadata' => [
                'type' => $request->type,
                'source' => 'api_request',
                'inventory_movement_id' => $inventory->id
            ]
        ]);

        return response()->json($inventory, 201);
    }
}
