<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AdminPrizeController;
use App\Http\Controllers\UserGiftController;
use App\Http\Controllers\AdminSettingController;


Route::get('/', function () {
    return view('welcome');
});

// Rotas protegidas pro autenticação
Route::middleware(['auth'])->group(function () {
    // leilão aberto e atualização do cronômetro para usuários logados
    Route::get('/leilao', [AuctionController::class, 'index'])->name('auction.index');
    Route::get('/leilao/status', [AuctionController::class, 'status'])->name('auction.status');
    // Rotas UserGiftController
    Route::get('/meus-itens', [UserGiftController::class, 'index'])->name('gifts.form');
    Route::post('/meus-itens', [UserGiftController::class, 'saveGifts'])->name('gifts.save');
});

// Rotas de administração
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    //CRUD de Prêmios
    Route::resource('/prizes', AdminPrizeController::class)->except(['show']);

    // Itens do Chá
    Route::get('/gift-items', [AdminSettingController::class, 'index'])->name('gift-items.index');
    Route::post('/gift-items', [AdminSettingController::class, 'store'])->name('gift-items.store');

    // Configurações
    // Route::patch('/settings/{setting}', [AdminSettingController::class, 'updateSetting'])->name('settings.update');

    // Rodadas do leilão
    Route::post('/prizes/{prize}/start', [AdminSettingController::class, 'start'])->name('prizes.start');
    Route::post('/prizes/{prize}/finish', [AdminSettingController::class, 'finish'])->name('prizes.finish');
});
