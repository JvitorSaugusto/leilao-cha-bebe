<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuctionApiController;
use App\Http\Controllers\Api\AdminPrizeApiController;
use App\Http\Controllers\Api\UserGiftApiController;

// Caso não queira usar o sacntum, mudar o middleware para ['web', 'auth']
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user-gifts', [UserGiftApiController::class, 'index']);
    Route::post('/user-gifts', [UserGiftApiController::class, 'store']);

    Route::get('/auction/status', [AuctionApiController::class, 'status']);

    Route::middleware(['admin'])->group(function () {
        Route::apiResource('admin/prizes', AdminPrizeApiController::class);
    });
});

