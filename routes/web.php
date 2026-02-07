<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisObatController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\JenisPengirimanController;
use App\Http\Controllers\MetodeBayarController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============ AUTH ROUTES ============

// Login Admin
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin']);

// Register Pelanggan
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister']);

// Login Pelanggan
Route::get('/login-pelanggan', [AuthController::class, 'loginPelanggan'])->name('login.pelanggan');
Route::post('/login-pelanggan', [AuthController::class, 'postLoginPelanggan']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout-pelanggan', [AuthController::class, 'logoutPelanggan'])->name('logout.pelanggan');

// ============ GUEST ROUTES ============

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============ ADMIN ROUTES (Authenticated) ============

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Jenis Obat
    Route::resource('jenis_obat', JenisObatController::class);

    // Obat
    Route::resource('obat', ObatController::class);

    // Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // Distributor
    Route::resource('distributor', DistributorController::class);

    // Jenis Pengiriman
    Route::resource('jenis_pengiriman', JenisPengirimanController::class);

    // Metode Bayar
    Route::resource('metode_bayar', MetodeBayarController::class);

    // Pembelian
    Route::resource('pembelian', PembelianController::class);
    // Penjualan
    Route::resource('penjualan', PenjualanController::class);

    // Pengiriman
    Route::resource('pengiriman', PengirimanController::class);

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/stok', [LaporanController::class, 'laporanStok'])->name('laporan.stok');
    Route::get('laporan/penjualan', [LaporanController::class, 'laporanPenjualan'])->name('laporan.penjualan');
    Route::get('laporan/pembelian', [LaporanController::class, 'laporanPembelian'])->name('laporan.pembelian');
    Route::get('laporan/pelanggan', [LaporanController::class, 'laporanPelanggan'])->name('laporan.pelanggan');
    Route::get('laporan/obat-terlaris', [LaporanController::class, 'laporanObatTerlaris'])->name('laporan.obat_terlaris');
    Route::post('laporan/export/{type}', [LaporanController::class, 'exportPDF'])->name('laporan.export');

});

// ============ PELANGGAN ROUTES ============

Route::prefix('pelanggan')->group(function () {

    // Penjualan Pelanggan
    Route::get('penjualan', [PenjualanController::class, 'indexPelanggan'])->name('pelanggan.penjualan.index');
    Route::get('penjualan/create', [PenjualanController::class, 'createPelanggan'])->name('pelanggan.penjualan.create');
    Route::post('penjualan', [PenjualanController::class, 'storePelanggan'])->name('pelanggan.penjualan.store');

    // Keranjang Belanja
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::put('keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::delete('keranjang/empty', [KeranjangController::class, 'emptyCart'])->name('keranjang.empty');

    // Dashboard Pelanggan
    Route::get('dashboard', [PelangganController::class, 'dashboard'])
        ->name('pelanggan.dashboard');
});


