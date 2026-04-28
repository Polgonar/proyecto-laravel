<?php

namespace App\Observers;

use App\Models\Item;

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

    /**
     * Handle the Item "deleted" event.
     */
    public function deleted(Item $item): void
    {
        //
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
