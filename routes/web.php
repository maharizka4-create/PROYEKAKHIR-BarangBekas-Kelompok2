<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminKeuangan\PaketIklanController;
use App\Http\Controllers\AdminKeuangan\LaporanIklanController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Penjual\PenjualOrderController;
use App\Http\Controllers\Penjual\AdController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\PembayaranController;

use App\Models\Ad;
use App\Models\Product;

// ======================================================
// HALAMAN UTAMA / BERANDA PUBLIK
// ======================================================

Route::get('/', function () {
    $categories = [
        'Kendaraan',
        'Peralatan Olahraga',
        'Pakaian',
        'Elektronik',
    ];

    // Maksimal 3 iklan yang sedang aktif dan produknya disetujui.
    $promotedProducts = Ad::with('product.penjual')
        ->where('status', Ad::AKTIF)
        ->whereNotNull('starts_at')
        ->where('starts_at', '<=', now())
        ->where('ends_at', '>', now())
        ->whereHas('product', function ($query) {
            $query->where('status', Product::DISETUJUI)
                ->where('stock', '>', 0);
        })
        ->latest('starts_at')
        ->take(3)
        ->get();

    $latestProducts = Product::with('penjual')
        ->where('status', Product::DISETUJUI)
        ->where('stock', '>', 0)
        ->latest()
        ->take(8)
        ->get();

    return view('welcome', compact(
        'categories',
        'promotedProducts',
        'latestProducts'
    ));
})->name('home');

// ======================================================
// KATALOG PUBLIK
// ======================================================

Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/katalog/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');

// ======================================================
// SEMUA HALAMAN YANG MEMBUTUHKAN LOGIN
// ======================================================

Route::middleware(['auth'])->group(function () {

    // DASHBOARD PENGALIH ROLE
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ==================================================
    // ADMIN 1 - RIKA (PENGELOLA WEBSITE)
    // ==================================================

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('dashboard');

            // KELOLA USER
            Route::get('/users', [UserController::class, 'index'])
                ->name('users.index');

            Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])
                ->name('users.toggle');

            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
                ->name('users.role');

            Route::delete('/users/{user}', [UserController::class, 'destroy'])
                ->name('users.destroy');

            // KELOLA KATEGORI
            Route::resource('categories', CategoryController::class)
                ->except(['show', 'create']);

            // VERIFIKASI PRODUK
            Route::get('/verifikasi', [VerifikasiController::class, 'index'])
                ->name('verifikasi.index');

            Route::patch('/verifikasi/{product}/setujui', [VerifikasiController::class, 'setujui'])
                ->name('verifikasi.setujui');

            Route::patch('/verifikasi/{product}/tolak', [VerifikasiController::class, 'tolak'])
                ->name('verifikasi.tolak');

            // DATA BARANG
            Route::resource('products', AdminProductController::class)
                ->only(['index', 'show']);

            // LAPORAN WEBSITE
            Route::get('/laporan', [LaporanController::class, 'index'])
                ->name('laporan.index');
        });

    // ==================================================
    // ADMIN 2 - MAHA (KEUANGAN DAN PEMBAYARAN)
    // ==================================================

    Route::middleware(['role:admin_keuangan'])
        ->prefix('admin-keuangan')
        ->name('admin-keuangan.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'adminKeuangan'])
                ->name('dashboard');

            // PEMBAYARAN BARANG
            Route::get('/pembayaran', [PembayaranController::class, 'index'])
                ->name('pembayaran.index');

            Route::patch('/pembayaran/{order}/setujui', [PembayaranController::class, 'setujui'])
                ->name('pembayaran.setujui');

            Route::patch('/pembayaran/{order}/tolak', [PembayaranController::class, 'tolak'])
                ->name('pembayaran.tolak');

            // MANAJEMEN PAKET IKLAN
            Route::resource('paket-iklan', PaketIklanController::class)
                ->except(['show']);

            // LAPORAN IKLAN
            Route::get('/laporan-iklan', [LaporanIklanController::class, 'index'])
                ->name('laporan-iklan.index');
        });

    // ==================================================
    // PENJUAL
    // ==================================================

    Route::middleware(['role:penjual'])
        ->prefix('penjual')
        ->name('penjual.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'penjual'])
                ->name('dashboard');

            // MANAJEMEN PRODUK
            Route::resource('products', ProductController::class);

            // PROMOSI IKLAN PRODUK
            Route::get('/products/{product}/promosikan', [AdController::class, 'create'])
                ->name('products.promosikan');

            Route::post('/products/{product}/promosikan', [AdController::class, 'store'])
                ->name('products.promosikan.store');

            // PESANAN MASUK
            Route::get('/orders', [PenjualOrderController::class, 'index'])
                ->name('orders.index');

            Route::patch('/orders/{order}/kirim', [PenjualOrderController::class, 'kirim'])
                ->name('orders.kirim');
        });

    // ==================================================
    // USER / PEMBELI
    // ==================================================

    Route::middleware(['role:user'])
        ->prefix('user')
        ->name('user.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'user'])
                ->name('dashboard');

            // CHECKOUT
            Route::get('/checkout/{product}', [OrderController::class, 'create'])
                ->name('checkout');

            Route::post('/checkout/{product}', [OrderController::class, 'store'])
                ->name('checkout.store');

            // RIWAYAT PESANAN
            Route::get('/pesanan', [OrderController::class, 'index'])
                ->name('orders.index');

            // AJUKAN PEMBAYARAN
            Route::patch('/pesanan/{order}/ajukan-pembayaran', [OrderController::class, 'ajukanPembayaran'])
                ->name('orders.ajukan-pembayaran');

            // KONFIRMASI BARANG DITERIMA
            Route::patch('/pesanan/{order}/diterima', [OrderController::class, 'konfirmasiDiterima'])
                ->name('orders.diterima');
        });
});

// ======================================================
// AUTENTIKASI
// ======================================================

require __DIR__ . '/auth.php';