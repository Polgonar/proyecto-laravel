<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CharacterController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\AuthController;

// API TEST
Route::get('/welcome', function () {
    return response()->json([
        'message' => 'Welcome to RPG Inventory API, by Jordi Ros and Pol González'
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

// USER
    Route::get('/users', [UserController::class, 'index']);                             // Ver USERS
    Route::get('/users/{user}', [UserController::class, 'show']);                       // Ver USER por su id
    Route::post('/users', [UserController::class, 'store']);                            // Crear USER
    Route::put('/users/{user}', [UserController::class, 'update']);                     // Actualizar USER por id
    Route::delete('/users/{user}', [UserController::class, 'destroy']);                 // Eliminar USER por id

    // CHARACTER
    Route::get('/characters', [CharacterController::class, 'index']);                   // Ver CHARACTERS
    Route::get('/characters/{character}', [CharacterController::class, 'show']);        // Ver CHARACTER por su id
    Route::post('/characters', [CharacterController::class, 'store']);                  // Crear CHARACTER
    Route::put('/characters/{character}', [CharacterController::class, 'update']);      // Actualizar CHARACTER por id
    Route::delete('/characters/{character}', [CharacterController::class, 'destroy']);  // Eliminar CHARACTER por id

    // ITEM
    Route::get('/items', [ItemController::class, 'index']);                             // Ver ITEMS
    Route::get('/items/{item}', [ItemController::class, 'show']);                       // Ver ITEM por su id
    Route::post('/items', [ItemController::class, 'store']);                            // Crear ITEM
    Route::put('/items/{item}', [ItemController::class, 'update']);                     // Actualizar ITEM por id
    Route::delete('/items/{item}', [ItemController::class, 'destroy']);                 // Eliminar Item por id
});
