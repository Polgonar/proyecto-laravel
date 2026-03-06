<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\Log;

class CharacterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // ----------- CHAT GPT -----------
        $user = $request->user();

        if ($user->role === 'admin') {
            return Character::all();
        }

        return $user->characters;
        // --------------------------------
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Guardar datos para hacer el log antes de borrarlos
        $character = Character::create([
            'name' => $request->name,
            'level' => $request->level,
            'user_id' => auth()->id(),
        ]);

        Log::create([
            'action' => 'create_character',
            'user_id' => auth()->id(),
            'character_id' => $request->character_id,
            'item_id' => null,
            'metadata' => [
                'name' => $character->name,
                'initial_level' => $character->level,
                'class' => $request->class ?? 'none',
                'source' => 'api_request'
            ]
        ]);

        return response()->json($character, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Character $character)
    {
        return $character;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Character $character)
    {
        $data = $request->only([
            'name',
            'level',
            'user_id',
        ]);

        $character->update($data);

        return response()->json([
            'message' => 'Character updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Character $character)
    {
        $characterData = [
            'name' => $character->name,
            'level' => $character->level,
            'deleted_at' => now()->toDateTimeString(),
        ];

        Log::create([
            'action' => 'delete_character',
            'user_id' => auth()->id(),
            'character_id' => $request->character_id,
            'item_id' => $request->item_id,
            'metadata' => [
                'last_known_state' => $characterData,
                'reason' => 'user_request'
            ]
        ]);

        $character->delete();

        return response()->json([
            'message' => 'Character deleted'
        ]);
    }
}
