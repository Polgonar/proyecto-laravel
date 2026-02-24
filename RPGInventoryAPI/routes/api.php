<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CharacterController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\InventoryController;

// API TEST
Route::get('/welcome', function () {
    return response()->json([
        'message' => 'Welcome to RPG Inventory API, by Jordi Ros and Pol González'
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // USERS
    Route::get('/users', [UserController::class, 'index']);                               // Ver USERS
    Route::get('/users/{user}', [UserController::class, 'show']);                         // Ver USERS por su id
    Route::post('/users', [UserController::class, 'store']);                              // Crear USER

    // CHARACTERS DE USUARIO
    Route::get('/characters', [CharacterController::class, 'index']);                     // Ver CHARACTERS

    // CHARACTER
    Route::get('/characters/{character}', [CharacterController::class, 'show']);          // Ver CHARACTER por su id
    Route::post('/characters', [CharacterController::class, 'store']);                    // Crear CHARACTER
    Route::put('/characters/{character}', [CharacterController::class, 'update']);        // Actualizar CHARACTER por id
    Route::delete('/characters/{character}', [CharacterController::class, 'destroy']);    // Eliminar CHARACTER por id

    // ITEM
    Route::get('/items/{item}', [ItemController::class, 'show']);                         // Ver ITEM por su id
    Route::get('/items', [ItemController::class, 'index']);                               // Ver ITEMS


    Route::middleware('can:admin-only')->group(function () {
        /* SOLO ADMINS */
        Route::post('/items', [ItemController::class, 'store']);                              // Crear ITEM
        Route::put('/items/{item}', [ItemController::class, 'update']);                       // Actualizar ITEM por id
        Route::delete('/items/{item}', [ItemController::class, 'destroy']);                   // Eliminar Item por id
        /* ----------- */
    });

    // INVENTORY
    /*
    Route::get('/characters/{character}/inventory', [InventoryController::class, 'showInventory']); // INVENTORY calculado por movimientos
    Route::get('/characters/{character}/equipment', [InventoryController::class, 'showEquipment']); // ITEMS equipados por slot
    Route::post('/inventory-movements', [InventoryController::class, 'store']);                     // Guardar movimiento
    */                 // Eliminar Item por id
});
