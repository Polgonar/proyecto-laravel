<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Character;
use App\Models\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreCharacterRequest;
use App\Http\Requests\UpdateCharacterRequest;

class CharacterController extends Controller
{
    use AuthorizesRequests;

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

        return Character::where('user_id', $user->id)->get();
        // --------------------------------
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(StoreCharacterRequest $request)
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
            'character_id' => $character->id,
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
        $this->authorize('view', $character);

        return response()->json($character);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCharacterRequest $request, Character $character)
    {
        $this->authorize('update', $character);

        $characterData = [
            'name' => $character->name,
            'level' => $character->level,
            'deleted_at' => now()->toDateTimeString(),
        ];

        Log::create([
            'action' => 'update_character',
            'user_id' => auth()->id(),
            'character_id' => $character->id,
            'item_id' => $request->item_id,
            'metadata' => [
                'last_known_state' => $characterData,
                'reason' => 'user_request'
            ]
        ]);

        $character->update($request->validated());

        return response()->json($character);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Character $character)
    {
        $this->authorize('delete', $character);

        $characterData = [
            'name' => $character->name,
            'level' => $character->level,
            'deleted_at' => now()->toDateTimeString(),
        ];

        Log::create([
            'action' => 'delete_character',
            'user_id' => auth()->id(),
            'character_id' => $character->id,
            'item_id' => $request->item_id,
            'metadata' => [
                'last_known_state' => $characterData,
                'reason' => 'user_request'
            ]
        ]);

        $character->delete();

        return response()->json($character, 201);
    }

    public function restore($id)
    {
        $character = Character::onlyTrashed()->findOrFail($id);
        $this->authorize('update', $character);
        $character->restore();
        return response()->json(['message' => 'Character restored']);
    }
}
