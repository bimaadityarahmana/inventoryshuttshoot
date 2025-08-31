<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Routes untuk CRUD Barang
Route::resource('barang', BarangController::class);

// Routes untuk Master
Route::prefix('master')->group(function () {
    Route::get('/kategori', [MasterController::class, 'kategori'])->name('master.kategori');
    Route::post('/kategori', [MasterController::class, 'storeKategori'])->name('master.kategori.store');
    Route::put('/kategori/{id}', [MasterController::class, 'updateKategori'])->name('master.kategori.update');
    Route::delete('/kategori/{id}', [MasterController::class, 'destroyKategori'])->name('master.kategori.destroy');
});

// Routes untuk Transaksi
use App\Http\Controllers\ReceiptController;

Route::prefix('transaksi')->group(function () {
    Route::get('/penyewaan', [TransaksiController::class, 'penyewaan'])->name('transaksi.penyewaan');
    Route::post('/penyewaan', [TransaksiController::class, 'storePenyewaan'])->name('transaksi.penyewaan.store');
    Route::post('/penyewaan/{id}/return', [TransaksiController::class, 'returnBarang'])->name('transaksi.penyewaan.return');
    Route::get('/receipt/{id}', [ReceiptController::class, 'show'])->name('receipt.show');
});

// Routes untuk Surat Jalan
use App\Http\Controllers\SuratJalanController;

Route::prefix('suratjalan')->group(function () {
    Route::get('/', [SuratJalanController::class, 'index'])->name('suratjalan.index');
    Route::get('/create', [SuratJalanController::class, 'create'])->name('suratjalan.create');
    Route::post('/', [SuratJalanController::class, 'store'])->name('suratjalan.store');
    Route::get('/{id}', [SuratJalanController::class, 'show'])->name('suratjalan.show');
    Route::get('/{id}/print', [SuratJalanController::class, 'print'])->name('suratjalan.print');
    Route::delete('/{id}', [SuratJalanController::class, 'destroy'])->name('suratjalan.destroy');
});
