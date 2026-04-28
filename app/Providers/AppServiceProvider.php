<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Observers\ItemObserver;
use App\Observers\CharacterObserver;
use App\Models\User;
use App\Models\Character;
use App\Models\Item;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Character::observe(CharacterObserver::class); // DECLARADO CHARACTER OBSERVER
        Item::observe(ItemObserver::class);           // DECLARADO ITEM OBSERVER

        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
