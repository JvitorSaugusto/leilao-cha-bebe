<?php

use \App\Http\Controllers\UserGiftController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/cha', [UserGiftController::class, 'showGiftsForm'])->name('gifts.form');
    Route::post('/cha', [UserGiftController::class, 'saveGifts'])->name('gifts.save');
});
