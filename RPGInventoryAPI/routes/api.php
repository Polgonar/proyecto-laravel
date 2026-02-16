<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CharacterController;

Route::get('/welcome', function () {
    return response()->json([
        'message' => 'Welcome to RPG Inventory API, by Jordi Ros and Pol González'
    ]);
});

Route::get('/characters', [CharacterController::class, 'index']);
