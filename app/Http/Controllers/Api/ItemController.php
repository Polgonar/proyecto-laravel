<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Log;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ItemController extends Controller
{
    use AuthorizesRequests;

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
    public function store(StoreItemRequest $request)
    {
        $item = Item::create([
            'name' => $request->name,
            'type' => $request->type,
            'slot' => $request->slot,
            'power' => $request->power,
        ]);

        Log::create([
            'action' => 'create_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => [
                'name' => $item->name,
                'power' => $item->power
            ]
        ]);

        return response()->json($item, 201);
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
    public function update(UpdateItemRequest $request, Item $item)
    {
        $oldData = $item->toArray();

        $item->update([
            'name' => $request->name,
            'type' => $request->type,
            'slot' => $request->slot,
            'power' => $request->power,
        ]);

        Log::create([
            'action' => 'update_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => [
                'before' => $oldData['name'],
                'after' => $item->toArray()
            ]
        ]);

        return response()->json($item, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        $itemId = $item->id;
        $itemName = $item->name;

        $item->delete();

        Log::create([
            'action' => 'item_deleted',
            'user_id' => auth()->id(),
            'item_id' => $itemId,
            'metadata' => [
                'deleted_item_name' => $itemName
            ]
        ]);

        return response()->json([
            'message' => 'Item deleted'
        ]);
    }

    public function indexView()
    {
        $items = Item::all();

        return view('items.index', compact('items'));
    }

    public function createView()
    {
        return view('items.create');
    }

    public function editView(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Crear item web
     */
    public function storeWeb(StoreItemRequest $request)
    {

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item = Item::create($data);

        Log::create([
            'action' => 'create_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => [
                'name' => $item->name,
                'power' => $item->power
            ]
        ]);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item creado correctamente');
    }

    public function updateWeb(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $oldData = $item->toArray();
        $item->update($data);

        $item->update([
            'name' => $request->name,
            'type' => $request->type,
            'slot' => $request->slot,
            'power' => $request->power,
        ]);

        Log::create([
            'action' => 'update_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => [
                'before' => $oldData['name'],
                'after' => $item->toArray()
            ]
        ]);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item editado correctamente');
    }

    public function destroyWeb(Item $item)
    {
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $itemId = $item->id;
        $itemName = $item->name;

        $item->delete();

        Log::create([
            'action' => 'item_deleted',
            'user_id' => auth()->id(),
            'item_id' => $itemId,
            'metadata' => [
                'deleted_item_name' => $itemName
            ]
        ]);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item eliminado correctamente');
    }
}
