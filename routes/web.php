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

    // --- DASHBOARD & GLOBAL (Bisa diakses Superadmin & Admin) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/barang/{id}', [DashboardController::class, 'barangBySekolah']);

    // SOLUSI SIDEBAR SUPERADMIN: Tambahkan rute supplier global jika sidebar tidak pakai prefix /admin
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');

    // --- SEKOLAH (SUPERADMIN ONLY) ---
    Route::get('/sekolah', [SekolahController::class, 'index'])->name('sekolah.index');
    Route::post('/sekolah/store', [SekolahController::class, 'store'])->name('sekolah.store');
    Route::put('/sekolah/update/{id}', [SekolahController::class, 'update'])->name('sekolah.update');
    Route::delete('/sekolah/delete/{id}', [SekolahController::class, 'destroy'])->name('sekolah.destroy');

    // --- CASHIER ---
    Route::prefix('cashier')->group(function () {
        Route::get('/', [CashierController::class, 'index'])->name('cashier.index');
        Route::post('/checkout', [CashierController::class, 'checkout'])->name('cashier.checkout');
        Route::get('/invoice/{id}', [CashierController::class, 'invoice'])->name('cashier.invoice');
        Route::get('/rekap', [CashierController::class, 'rekap'])->name('cashier.rekap');
        Route::get('/download-laporan', [CashierController::class, 'downloadLaporan'])->name('cashier.download-laporan');
    });

    // =====================================================
    // ADMIN SEKOLAH (PREFIX /admin)
    // =====================================================
    Route::prefix('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

        // PRODUK ADMIN
        Route::get('/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
        Route::post('/produk/store', [ProdukController::class, 'store'])->name('admin.produk.store');
        Route::put('/produk/update/{id}', [ProdukController::class, 'update'])->name('admin.produk.update');
        Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');

        // KATEGORI ADMIN
        Route::get('/kategori', [KategoriController::class, 'adminIndex'])->name('admin.kategori.index');
        Route::post('/kategori/store', [KategoriController::class, 'store'])->name('admin.kategori.store');
        Route::put('/kategori/update/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
        Route::delete('/kategori/delete/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

        // USERS ADMIN
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::post('/users/store', [UserController::class, 'store'])->name('admin.users.store');
        Route::put('/users/update/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        // Bagian Supplier di dalam Route::prefix('admin')
        Route::get('/supplier', [SupplierController::class, 'index'])->name('admin.supplier.index');
        Route::post('/supplier/store', [SupplierController::class, 'store'])->name('admin.supplier.store');
        Route::put('/supplier/update/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');

        // SESUAIKAN INI: pakai /destroy/ agar sama dengan link di browser kamu
        Route::delete('/supplier/destroy/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');

        // PELANGGAN ADMIN
        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('admin.pelanggan.index');
        Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        // LAPORAN & PEMBELIAN
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::post('/pembelian/store', [PembelianController::class, 'store'])->name('pembelian.store');

    });

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/store', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/users/update/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

});
