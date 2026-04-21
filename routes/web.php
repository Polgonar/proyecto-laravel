<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ItemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginWeb']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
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
