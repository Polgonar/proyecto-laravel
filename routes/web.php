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
    Route::get('/items', [ItemController::class, 'indexView'])->name('items.index');

    Route::middleware(['auth', 'can:admin-only'])->group(function () {
        Route::post('/itemCreate', [ItemController::class, 'createView'])->name('items.create'); // VISTA CREACION ITEMS
        Route::post('/items', [ItemController::class, 'storeWeb'])->name('items.store');         // CREACION ITEM
    });
});
