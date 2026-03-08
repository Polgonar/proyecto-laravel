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

Route::post('/login', [AuthController::class, 'login']); // Logearse para obtener token de acceso
Route::post('/register', [AuthController::class, 'register']); // Registrarse para obtener token de acceso

// Endpoints restrinjidos solo a usuarios
Route::middleware('auth:sanctum')->group(function () {
    // ------------------- USERS -------------------
    Route::get('/users', [UserController::class, 'index']);       // Ver USERS
    Route::get('/users/{user}', [UserController::class, 'show']); // Ver USERS por su id
    Route::post('/users', [UserController::class, 'store']);      // Crear USER
    // ---------------------------------------------

    // ----------------- CHARACTERS ----------------
    Route::get('/characters', [CharacterController::class, 'index']);                  // Ver CHARACTERS de USER
    Route::get('/characters/{character}', [CharacterController::class, 'show']);       // Ver CHARACTER por su id
    Route::post('/characters', [CharacterController::class, 'store']);                 // Crear CHARACTER
    Route::patch('/characters/{character}', [CharacterController::class, 'update']);   // Actualizar CHARACTER por id
    Route::delete('/characters/{character}', [CharacterController::class, 'destroy']); // Eliminar CHARACTER por id
    // ---------------------------------------------

    // ------------------- ITEMS -------------------
    Route::get('/items/{item}', [ItemController::class, 'show']);           // Ver ITEM por su id
    Route::get('/items', [ItemController::class, 'index']);                 // Ver ITEMS

    // Endpoints restrinjido solo a administradores
    Route::middleware('can:admin-only')->group(function () {
        Route::post('/items', [ItemController::class, 'store']);            // Crear ITEM
        Route::patch('/items/{item}', [ItemController::class, 'update']);   // Actualizar ITEM por id
        Route::delete('/items/{item}', [ItemController::class, 'destroy']); // Eliminar ITEM por id
    });
    // ---------------------------------------------

    // ------------ INVENTORI MOVEMENTS ------------
    // INVENTORY calculado por movimientos
    Route::get('/characters/{character}/inventory', [InventoryController::class, 'showInventory']);
    // ITEMS equipados por slot
    Route::get('/characters/{character}/equipment', [InventoryController::class, 'showEquipment']);
    // Guardar movimiento
    Route::post('/inventory-movements', [InventoryController::class, 'store']);
    // ---------------------------------------------

    // BONUS
    Route::post('characters/{id}/restore', [CharacterController::class, 'restore'])->middleware('auth:sanctum');
});
