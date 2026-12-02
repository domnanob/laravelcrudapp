<?php

use App\Http\Controllers\PlayerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/players', [PlayerController::class, 'indexapi']);
Route::post('/players', [PlayerController::class, 'storeapi']);
Route::get('/players/{player}', [PlayerController::class, 'showapi']);
Route::put('/players/{player}', [PlayerController::class, 'updateapi']);
Route::delete('/players/{player}', [PlayerController::class, 'destroyapi']);
Route::get('/plays', [PlayerController::class, 'indexplaysapi']);
Route::get('/plays/{play}', [PlayerController::class, 'playsapi']);
Route::post('/plays', [PlayerController::class, 'storeplayapi']);
Route::put('/plays/{play}', [PlayerController::class, 'updateplayapi']);
Route::delete('/plays/{play}', [PlayerController::class, 'destroyplayapi']);