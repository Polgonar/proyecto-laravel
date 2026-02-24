<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Item;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Item::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)  // !! SOLO ADMINS !!
    {
        $character = Character::create([
            'name' => $request->name,
            'type' => $request->type,
            'slot' => $request->slot,
            'power' => $request->power,
        ]);

        return response()->json($character, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return $item;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)  // !! SOLO ADMINS !!
    {
        $character = Character::update([
            'name' => $request->name,
            'type' => $request->type,
            'slot' => $request->slot,
            'power' => $request->power,
        ]);

        return response()->json($character, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)  // !! SOLO ADMINS !!
    {
        $item->delete();

        return response()->json([
            'message' => 'Item deleted'
        ]);
    }
}
