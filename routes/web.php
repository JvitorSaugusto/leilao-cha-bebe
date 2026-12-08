<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\Admin\AdminPrizeController;


Route::get('/', function () {
    return view('welcome');
});

// Rotas protegidas pro autenticação
Route::middleware(['auth'])->group(function () {
    // leilão aberto e atualização do cronômetro para usuários logados
    Route::get('/leilao', [AuctionController::class, 'index'])->name('auction.index');
    Route::get('/leilao/status', [AuctionController::class, 'status'])->name('auction.status');
});

// Rotas de administração
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    //CRUD de Prêmios
    Route::resource('prizes', AdminPrizeController::class)->except(['show']);
});
