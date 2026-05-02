<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\CharacterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginWeb']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // RUTAS DE CHARACTERS
    Route::get('/characters', [CharacterController::class, 'indexView'])->name('characters.index');
    Route::get('/characters/create', [CharacterController::class, 'createView'])->name('characters.create');
    Route::post('/characters', [CharacterController::class, 'storeWeb'])->name('characters.store');
    Route::get('/characters/{character}', [CharacterController::class, 'showView'])->name('characters.show');
    Route::get('/characters/{character}/edit', [CharacterController::class, 'editView'])->name('characters.edit');
    Route::put('/characters/{character}', [CharacterController::class, 'updateWeb'])->name('characters.update');
    Route::delete('/characters/{character}', [CharacterController::class, 'destroyWeb'])->name('characters.destroy');

    // LISTA ITEMS
    Route::get('/items', [ItemController::class, 'indexView'])->name('items.index');

    Route::middleware(['auth', 'can:admin-only'])->group(function () {
        // CREATE
        Route::get('/items/create', [ItemController::class, 'createView'])->name('items.create');
        Route::post('/items', [ItemController::class, 'storeWeb'])->name('items.store');

        // EDIT
        Route::get('/items/{item}/edit', [ItemController::class, 'editView'])->name('items.edit');
        Route::patch('/items/{item}', [ItemController::class, 'updateWeb'])->name('items.update');

        // DELETE
        Route::delete('/items/{item}', [ItemController::class, 'destroyWeb'])->name('items.destroy');
    });
});
