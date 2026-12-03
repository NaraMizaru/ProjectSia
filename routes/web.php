<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BukuBesarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\KasKeluarController;
use App\Http\Controllers\KasMasukController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('auth.login.post');
    Route::get('/logout', 'logout')->name('auth.logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    // Data Barang & Kategori
    Route::controller(BarangController::class)->group(function () {
        Route::get('/barang', 'index')->name('barang.index');
        Route::post('/barang', 'store')->name('barang.store');
        Route::put('/barang/{barang}', 'update')->name('barang.update');
        Route::delete('/barang/{barang}', 'destroy')->name('barang.destroy');
        Route::get('/barang/export/csv', 'exportCsv')->name('barang.export.csv');

        Route::post('/kategori', 'storeKategori')->name('kategori.store');
        Route::put('/kategori/{kategori}', 'updateKategori')->name('kategori.update');
        Route::delete('/kategori/{kategori}', 'destroyKategori')->name('kategori.destroy');
    });

    // Data Pelanggan
    Route::controller(PelangganController::class)->group(function () {
        Route::get('/pelanggan', 'index')->name('pelanggan.index');
        Route::post('/pelanggan', 'store')->name('pelanggan.store');
        Route::put('/pelanggan/{pelanggan}', 'update')->name('pelanggan.update');
        Route::delete('/pelanggan/{pelanggan}', 'destroy')->name('pelanggan.destroy');
        Route::get('/pelanggan/export/csv', 'exportCsv')->name('pelanggan.export.csv');
    });

    // Daftar Akun (COA)
    Route::controller(AkunController::class)->group(function () {
        Route::get('/akun', 'index')->name('akun.index');
        Route::post('/akun', 'store')->name('akun.store');
        Route::put('/akun/{akun}', 'update')->name('akun.update');
        Route::delete('/akun/{akun}', 'destroy')->name('akun.destroy');
        Route::get('/akun/export/csv', 'exportCsv')->name('akun.export.csv');
    });

    // Transaksi Pendapatan
    Route::controller(TransaksiController::class)->group(function () {
        Route::get('/transaksi', 'index')->name('transaksi.index');
        Route::get('/transaksi/create', 'create')->name('transaksi.create');
        Route::post('/transaksi', 'store')->name('transaksi.store');
        Route::get('/transaksi/export/csv', 'exportCsv')->name('transaksi.export.csv');
        Route::get('/transaksi/{transaksi}', 'show')->name('transaksi.show');
        Route::delete('/transaksi/{transaksi}', 'destroy')->name('transaksi.destroy');
    });

    // Jurnal Umum
    Route::controller(JurnalController::class)->group(function () {
        Route::get('/jurnal', 'index')->name('jurnal.index');
        Route::post('/jurnal', 'store')->name('jurnal.store');
        Route::get('/jurnal/export/csv', 'exportCsv')->name('jurnal.export.csv');
        Route::get('/jurnal/{jurnal}', 'show')->name('jurnal.show');
        Route::post('/jurnal/{jurnal}/detail', 'storeDetail')->name('jurnal.detail.store');
        Route::delete('/jurnal/{jurnal}/detail/{detail}', 'destroyDetail')->name('jurnal.detail.destroy');
    });

    // Laporan Pendapatan
    Route::controller(LaporanController::class)->group(function () {
        Route::get('/laporan', 'index')->name('laporan.index');
        Route::get('/laporan/export/csv', 'exportCsv')->name('laporan.export.csv');
    });

    // Kas Masuk, Kas Keluar, Buku Besar (Legacy)
    Route::controller(KasMasukController::class)->group(function () {
        Route::get('/kas-masuk', 'index')->name('kasmasuk.index');
        Route::get('/kas-masuk/create', 'create')->name('kasmasuk.create');
        Route::post('/kas-masuk', 'store')->name('kasmasuk.store');
        Route::get('/kas-masuk/{kasMasuk}', 'edit')->name('kasmasuk.edit');
        Route::put('/kas-masuk/{kasMasuk}', 'update')->name('kasmasuk.update');
        Route::delete('/kas-masuk/{kasMasuk}', 'destroy')->name('kasmasuk.destroy');
    });

    Route::controller(KasKeluarController::class)->group(function () {
        Route::get('/kas-keluar', 'index')->name('kaskeluar.index');
        Route::get('/kas-keluar/create', 'create')->name('kaskeluar.create');
        Route::post('/kas-keluar/store', 'store')->name('kaskeluar.store');
        Route::get('/kas-keluar/{kasKeluar}', 'edit')->name('kaskeluar.edit');
        Route::put('/kas-keluar/{kasKeluar}', 'update')->name('kaskeluar.update');
        Route::delete('/kas-keluar/{kasKeluar}', 'destroy')->name('kaskeluar.destroy');
    });

    Route::controller(BukuBesarController::class)->group(function () {
        Route::get('/buku-besar', 'index')->name('bukubesar.index');
        Route::get('/buku-besar/export-excel', 'exportExcel')->name('bukubesar.export.excel');
    });
});
