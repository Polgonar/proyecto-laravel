<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CharacterController;

Route::get('/welcome', function () {
    return response()->json([
        'message' => 'Welcome to RPG Inventory API, by Jordi Ros and Pol González'
    ]);
});

// CHARACTER
Route::get('/characters', [CharacterController::class, 'index']);                  // Ver CHARACTERS de USER
Route::get('/characters/{character}', [CharacterController::class, 'show']);       // Ver CHARACTERS por su id
Route::post('/characters', [CharacterController::class, 'store']);                 // Crear CHARACTER
Route::put('/characters/{character}', [CharacterController::class, 'update']);     // Actualizar CHARACTER por id
Route::delete('/characters/{character}', [CharacterController::class, 'destroy']); // Eliminar CHARACTER por id

