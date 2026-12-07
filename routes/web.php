<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/users', [AdminUserController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/users/create', [AdminUserController::class, 'create'])
    ->name('admin.users.create');

Route::post('/admin/users', [AdminUserController::class, 'store'])
    ->name('admin.users.store');

Route::get('/admin/users/{id}', [AdminUserController::class, 'show'])
    ->name('admin.users.show');

Route::get('/admin/users/{id}/edit', [AdminUserController::class, 'edit'])
    ->name('admin.users.edit');

Route::put('/admin/users/{id}', [AdminUserController::class, 'update'])
    ->name('admin.users.update');

Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])
    ->name('admin.users.destroy');