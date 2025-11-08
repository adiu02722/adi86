<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

Route::get('/', [App\Http\Controllers\Beranda::class, 'index']) ->name('beranda');

// Admin Route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'ShowLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth','is_admin'])->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
Route::get('/about', [App\Http\Controllers\about::class, 'index']) ->name('tentang');
Route::resource('aktivitas', App\Http\Controllers\AktivitasController::class);
Route::get('/kontak', [App\Http\Controllers\KontakController::class, 'index']) ->name('kontak');
Route::post('/kontak/kirim', [App\Http\Controllers\KontakController::class, 'kirim']) ->name('kontak.kirim');
