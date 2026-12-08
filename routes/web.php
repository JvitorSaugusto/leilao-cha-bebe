<?php

use App\Http\Controllers\AdminPrizeController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\UserGiftController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/entrar', 'auth.login')->name('login');
    Route::view('/cadastro', 'auth.register')->name('register');

    Route::post('/entrar', function (Request $r) {
        $cred = $r->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred, true)) {
            $r->session()->regenerate();
            return Auth::user()->is_admin
                ? redirect()->route('admin.settings.index')
                : redirect()->route('itens');
        }

        return back()->withErrors(['email' => 'E-mail ou senha inválidos.'])->onlyInput('email');
    })->name('login.post');

    Route::post('/cadastro', function (Request $r) {
        $data = $r->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'avatar_seed' => $data['name'],
            'balance' => 0,
            'is_admin' => false,
        ]);

        Auth::login($user);
        return redirect()->route('itens');
    })->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/sair', function (Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    })->name('logout');

    // Tela 2 — Seleção de Itens do Chá
    Route::get('/meus-itens', [UserGiftController::class, 'showGiftsForm'])->name('itens');
    Route::post('/meus-itens', [UserGiftController::class, 'saveGifts'])->name('itens.salvar');

    // Tela 3 — Sala do Leilão
    Route::get('/leilao', [AuctionController::class, 'index'])->name('leilao');
    Route::get('/leilao/estado', [AuctionController::class, 'status'])->name('leilao.estado');
    Route::post('/leilao/lance', [AuctionController::class, 'placeBid'])->name('leilao.lance');
});

// Tela 4 — Painel Administrativo (auth + is_admin)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/gift-items', [AdminSettingController::class, 'storeGiftItem'])->name('gift-items.store');
    Route::delete('/gift-items/{giftItem}', [AdminSettingController::class, 'destroyGiftItem'])->name('gift-items.destroy');

    Route::post('/rounds/{prize}/start', [AdminSettingController::class, 'startRound'])->name('rounds.start');
    Route::post('/rounds/{prize}/finish', [AdminSettingController::class, 'finishRound'])->name('rounds.finish');

    Route::resource('prizes', AdminPrizeController::class)->except(['show']);
    Route::resource('users', AdminUserController::class);
});