<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Kasir\DashboardController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Kasir\CartController;
use App\Http\Controllers\Kasir\PembayaranController;
use App\Http\Controllers\Kasir\RiwayatController;
use App\Http\Controllers\Kasir\RekomendasiController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect('/login');
    }

    return auth()->user()->role === 'admin'
        ? redirect('/admin')
        : redirect('/kasir/dashboard');
});

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::middleware('auth')
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/transaksi', [TransaksiController::class, 'index'])
            ->name('transaksi');

        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        Route::post('/cart/add/{produk}', [CartController::class, 'add'])
            ->name('cart.add');

        Route::post('/cart/remove/{produk}', [CartController::class, 'remove'])
            ->name('cart.remove');

        Route::post('/cart/delete/{produk}', [CartController::class, 'delete'])
            ->name('cart.delete');

        Route::post('/cart/increase/{produk}', [CartController::class, 'increase'])
            ->name('cart.increase');

        Route::post('/cart/decrease/{produk}', [CartController::class, 'decrease'])
            ->name('cart.decrease');

        Route::post('/cart/clear', [CartController::class, 'clear'])
            ->name('cart.clear');

        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran');

        Route::post('/pembayaran/proses', [PembayaranController::class, 'store'])
            ->name('pembayaran.store');

        Route::get('/riwayat', [RiwayatController::class, 'index'])
            ->name('riwayat');

        Route::get('/rekomendasi', [RekomendasiController::class, 'index'])
            ->name('rekomendasi');

        Route::post('/rekomendasi', [RekomendasiController::class, 'proses'])
            ->name('rekomendasi.proses');

        Route::get('/rekomendasi/hasil', [RekomendasiController::class, 'hasil'])
            ->name('rekomendasi.hasil');
    });

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';