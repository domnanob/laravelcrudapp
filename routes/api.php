<?php

use App\Http\Controllers\PlayerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(
    ['prefix' => 'players',
    "controller" => PlayerController::class], function () {
    Route::get('/', "indexapi");
    Route::post('/', "storeapi");
    Route::get('/{player}', "showapi");
    Route::put('/{player}', "updateapi");
    Route::delete('/{player}', "destroyapi");
});

