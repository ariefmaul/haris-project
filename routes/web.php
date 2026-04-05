<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ======================
// AUTH
// ======================
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// ======================
// PROTECTED ROUTES
// ======================
Route::middleware('CheckSession')->group(function () {

    // =====================================================
    // SUPERADMIN (GLOBAL)
    // =====================================================
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

    Route::get('/produk', [ProdukController::class, 'index']);
    Route::post('/produk/store', [ProdukController::class, 'store']);
    Route::put('/produk/update/{id}', [ProdukController::class, 'update']); // 🔥 Ubah ke PUT agar konsisten
    Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy']);

    Route::resource('users', UserController::class);

    Route::get('/sekolah', [SekolahController::class, 'index']);
    Route::post('/sekolah/store', [SekolahController::class, 'store']);

    Route::get('/barang/{id}', [DashboardController::class, 'barangBySekolah']);

    Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('/cashier/checkout', [CashierController::class, 'checkout'])->name('cashier.checkout');
    Route::get('/cashier/invoice/{id}', [CashierController::class, 'invoice'])->name('cashier.invoice');
    Route::get('/cashier/rekap', [CashierController::class, 'rekap'])->name('cashier.rekap');
    Route::get('/cashier/download-laporan', [CashierController::class, 'downloadLaporan'])->name('cashier.download-laporan');

    // =====================================================
    // ADMIN SEKOLAH (PREFIX /admin)
    // =====================================================
    Route::prefix('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard']);

        // PRODUK
        Route::get('/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
        Route::post('/produk/store', [ProdukController::class, 'store']);
        Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
        Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy']);

        // KATEGORI
        Route::get('/kategori', [KategoriController::class, 'adminIndex'])->name('admin.kategori.index');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
        Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update'); // 🔥 TAMBAHKAN INI
        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

        // USERS
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Di dalam Route::prefix('admin')->group(function () { ... })

        Route::get('/supplier', [SupplierController::class, 'index'])->name('admin.supplier.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('admin.supplier.store');
        Route::put('/supplier/update/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');
        Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');
        // PELANGGAN
        Route::get('/pelanggan', [PelangganController::class, 'index']);
        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        // LAPORAN & PEMBELIAN
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
    });

});
