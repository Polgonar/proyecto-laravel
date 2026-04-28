<?php

namespace App\Observers;

use App\Models\Character;

class CharacterObserver
{
    /**
     * Handle the Character "created" event.
     */
    public function creating(Character $character): void
    {
        if ($character->name == null) {
            $character->name = 'Steve';
        }

        if ($character->name == null) {
            $character->name = 1;
        }
    }

    /**
     * Handle the Character "updated" event.
     */
    public function updating(Character $character): void
    {
        if ($character->name == null) {
            $character->name = 'Steve';
        }

        if ($character->name == null) {
            $character->name = 1;
        }
    }

    /**
     * Handle the Character "deleted" event.
     */
    public function deleted(Character $character): void
    {
        //
    }

    /**
     * Handle the Character "restored" event.
     */
    public function restored(Character $character): void
    {
        //
    }

    /**
     * Handle the Character "force deleted" event.
     */
    public function forceDeleted(Character $character): void
    {
        //
    }
}
