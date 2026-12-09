<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuctionApiController;
use App\Http\Controllers\Api\AdminPrizeApiController;
use App\Http\Controllers\Api\UserGiftApiController;
use App\Http\Controllers\Api\AdminSettingApiController;

// Caso não queira usar o sacntum, mudar o middleware para ['web', 'auth']
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user-gifts', [UserGiftApiController::class, 'index']);
    Route::post('/user-gifts', [UserGiftApiController::class, 'store']);

    Route::get('/auction/status', [AuctionApiController::class, 'status']);

    Route::middleware(['admin'])->group(function () {
        Route::apiResource('admin/prizes', AdminPrizeApiController::class);

        // Itens do Chá (Gift Items)
        Route::get('admin/gift-items', [AdminSettingApiController::class, 'index'])->name('api.admin.gift-items.index');
        Route::post('admin/gift-items', [AdminSettingApiController::class, 'store'])->name('api.admin.gift-items.store');

        // Configurações
        Route::patch('admin/settings/{setting}', [AdminSettingApiController::class, 'updateSetting'])->name('settings.update');

        // Rodadas do leilão
        Route::post('admin/prizes/{prize}/start', [AdminSettingApiController::class, 'start'])->name('prizes.start');
        Route::post('admin/prizes/{prize}/finish', [AdminSettingApiController::class, 'finish'])->name('prizes.finish');
    });
});

