<?php

namespace App\Observers;

use App\Models\Character;
use App\Models\Log;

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

        if ($character->level == null) {
            $character->level = 1;
        }
    }

    public function created(Character $character): void
    {
        Log::create([
            'action' => 'create_character',
            'user_id' => auth()->id() ?? $character->user_id,
            'character_id' => $character->id,
            'metadata' => ['name' => $character->name, 'level' => $character->level]
        ]);
    }

    /**
     * Handle the Character "updated" event.
     */
    public function updating(Character $character): void
    {
        if ($character->name == null) {
            $character->name = 'Steve';
        }

        if ($character->level == null) {
            $character->level = 1;
        }
    }

    public function updated(Character $character): void
    {
        Log::create([
            'action' => 'update_character',
            'user_id' => auth()->id() ?? $character->user_id,
            'character_id' => $character->id,
            'metadata' => ['new_name' => $character->name, 'new_level' => $character->level]
        ]);
    }

    /**
     * Handle the Character "deleted" event.
     */
    public function deleted(Character $character): void
    {
        Log::create([
            'action' => 'delete_character',
            'user_id' => auth()->id() ?? $character->user_id,
            'character_id' => $character->id,
            'metadata' => ['deleted_name' => $character->name]
        ]);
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
