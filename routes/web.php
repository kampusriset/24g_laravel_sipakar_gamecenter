<?php

use App\Http\Controllers\AiRekomendasiController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pelanggan\ProfilPelangganController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/ai-rekomendasi', [AiRekomendasiController::class, 'index'])
    ->name('ai-rekomendasi.index');

Route::post('/ai-rekomendasi', [AiRekomendasiController::class, 'proses'])
    ->name('ai-rekomendasi.proses');

Route::post('/ai-rekomendasi/ajukan', [AiRekomendasiController::class, 'ajukan'])
    ->middleware('auth')
    ->name('ai-rekomendasi.ajukan');

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('auth.google');

Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect('/admin')
            : view('dashboard.pelanggan');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {

        Route::get('/profil', [ProfilPelangganController::class, 'show'])
            ->name('profil');

        Route::patch('/profil', [ProfilPelangganController::class, 'update'])
            ->name('profil.update');

        Route::get('/riwayat-pembayaran', [ProfilPelangganController::class, 'riwayatPembayaran'])
            ->name('riwayat-pembayaran');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('laporan')
    ->name('laporan.')
    ->group(function () {

        Route::get('/data-pc/excel', [LaporanController::class, 'exportDataPcExcel'])
            ->name('data-pc.excel');

        Route::get('/data-pc/pdf', [LaporanController::class, 'exportDataPcPdf'])
            ->name('data-pc.pdf');

        Route::get('/pelanggan/excel', [LaporanController::class, 'exportPelangganExcel'])
            ->name('pelanggan.excel');

        Route::get('/pelanggan/pdf', [LaporanController::class, 'exportPelangganPdf'])
            ->name('pelanggan.pdf');

        Route::get('/pembayaran/excel', [LaporanController::class, 'exportPembayaranExcel'])
            ->name('pembayaran.excel');

        Route::get('/pembayaran/pdf', [LaporanController::class, 'exportPembayaranPdf'])
            ->name('pembayaran.pdf');

        Route::get('/pembayaran/{pembayaran}/nota-pdf', [LaporanController::class, 'cetakNotaPembayaran'])
            ->name('pembayaran.nota-pdf');
    });

require __DIR__ . '/auth.php';