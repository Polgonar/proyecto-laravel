<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\Log;
use Illuminate\Support\Facades\Storage;

class ItemObserver
{
    /**
     * Handle the Item "creating" event.
     */
    public function saving(Item $item): void
    {
        if ($item->name == null) {
            $item->name = 'Item';
        }

        if ($item->type == null) {
            $item->type = 'weapons';
        }

        if ($item->power == null) {
            $item->power = 1;
        }
    }

    public function created(Item $item): void
    {
        Log::create([
            'action' => 'create_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => ['name' => $item->name, 'power' => $item->power]
        ]);
    }

    /**
     * Handle the Item "updating" event.
     */
    public function updating(Item $item): void
    {
        if ($item->name == null) {
            $item->name = 'Item';
        }

        if ($item->type == null) {
            $item->type = 'weapons';
        }

        if ($item->power == null) {
            $item->power = 1;
        }
    }

    public function updated(Item $item): void
    {
        Log::create([
            'action' => 'update_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => ['new_name' => $item->name]
        ]);
    }

    /**
     * Handle the Item "deleted" event.
     */
    public function deleted(Item $item): void
    {
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        Log::create([
            'action' => 'delete_item',
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'metadata' => ['deleted_item_name' => $item->name]
        ]);
    }

    /**
     * Handle the Item "restored" event.
     */
    public function restored(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "force deleted" event.
     */
    public function forceDeleted(Item $item): void
    {
        //
    }
}
