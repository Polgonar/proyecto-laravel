<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Character;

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
        $character = Character::create([
            'name' => $request->name,
            'level' => $request->level,
            'user_id' => auth()->id(),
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
    public function destroy(Character $character)
    {
        $character->delete();

        return response()->json([
            'message' => 'Character deleted'
        ]);
    }
}
