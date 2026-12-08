<?php

use App\Http\Controllers\Api\AdminPrizeApiController;
use App\Http\Controllers\Api\AdminSettingApiController;
use App\Http\Controllers\Api\AdminUserApiController;
use App\Http\Controllers\Api\AuctionApiController;
use App\Http\Controllers\Api\UserGiftApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/meus-itens', [UserGiftApiController::class, 'index']);
    Route::post('/meus-itens', [UserGiftApiController::class, 'store']);

    Route::get('/leilao/estado', [AuctionApiController::class, 'status']);
    Route::post('/leilao/lance', [AuctionApiController::class, 'placeBid']);

    Route::middleware('is_admin')->prefix('admin')->group(function () {
        Route::apiResource('prizes', AdminPrizeApiController::class);
        Route::get('/settings', [AdminSettingApiController::class, 'index']);
        Route::post('/settings', [AdminSettingApiController::class, 'update']);
        Route::post('/rounds/{prize}/start', [AdminSettingApiController::class, 'startRound']);
        Route::post('/rounds/{prize}/finish', [AdminSettingApiController::class, 'finishRound']);
        Route::get('/users', [AdminUserApiController::class, 'index']);
        Route::post('/users', [AdminUserApiController::class, 'store']);
    });
});