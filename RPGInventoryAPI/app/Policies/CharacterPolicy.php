<?php

namespace App\Policies;

use App\Models\Character;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CharacterPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    // -------------------------- CHAT GPT -------------------------
    //Para no irlo poniendo en cada método, si el usuario es admin, le damos acceso a todo
    public function before(User $user, $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }
    //-------------------------------------------------------------

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Character $character)
    {
        return $user->id === $character->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Character $character): bool
    {
        return $user->id === $character->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Character $character): bool
    {
        return $user->id === $character->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Character $character): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Character $character): bool
    {
        return false;
    }


    public function store(InventoryMovementRequest $request)
    {
        $character = Character::findOrFail($request->character_id);

        $this->authorize('update', $character);

        return Inventory::create($request->validated());
    }
}
