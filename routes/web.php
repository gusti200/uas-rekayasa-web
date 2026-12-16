<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TanamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tanaman/{id}/gambar', [TanamanController::class, 'gambar'])
    ->whereNumber('id')->name('tanaman.gambar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('tanaman/export-pdf', [TanamanController::class, 'exportPdf'])->name('tanaman.pdf');
    Route::resource('tanaman', TanamanController::class)->except('show');
});
