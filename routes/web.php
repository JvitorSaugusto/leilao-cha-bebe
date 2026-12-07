<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminPrizeController;

Route::get('/', function () {
    return view('welcome');
});


// Colocar essa rota dentro do grupo do middleware quando ele for criado
Route::resource('admin.prizes', AdminPrizeController::class)->except('edit');

