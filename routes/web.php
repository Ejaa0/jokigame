<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaketJokiController;
use App\Http\Controllers\PembeliController;

// ========================
// Dashboard Admin
// ========================
Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

// ========================
// Update Status Order (ADMIN)
// ========================
Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');

// ========================
// Resource routes Admin
// ========================
Route::resource('games', GameController::class);
Route::resource('orders', OrderController::class);
Route::resource('payments', PaymentController::class);
Route::resource('paket_jokis', PaketJokiController::class);

// ========================
// Routes Pembeli
// ========================
Route::prefix('pembeli')->name('pembeli.')->group(function () {

    // 🕹️ Halaman utama pembeli (list game)
    Route::get('/', [PembeliController::class, 'index'])->name('index');

    // 🎮 Lihat daftar paket joki per game
    Route::get('/games/{game}', [PembeliController::class, 'show'])->name('games.show');

    // ========================
    // Orders Pembeli
    // ========================
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/create/{game}/{paket}', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');
});
