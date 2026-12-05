
<?php

use Illuminate\Support\Facades\Route;

// ======================================================
// CONTROLLER CHAT
// ======================================================

use App\Http\Controllers\ChatController;

// ======================================================
// CONTROLLER ADMIN KEUANGAN
// ======================================================

use App\Http\Controllers\AdminKeuangan\VerifikasiIklanController;
use App\Http\Controllers\AdminKeuangan\PaketIklanController;
use App\Http\Controllers\AdminKeuangan\LaporanIklanController;

// ======================================================
// CONTROLLER UMUM
// ======================================================

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromosiController;

// ======================================================
// CONTROLLER PENJUAL
// ======================================================

use App\Http\Controllers\Penjual\PenjualOrderController;
use App\Http\Controllers\Penjual\AdController;

// ======================================================
// CONTROLLER ADMIN
// ======================================================

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\QrisController;

// ======================================================
// CONTROLLER USER
// ======================================================

use App\Http\Controllers\User\DaftarIklanController;

// ======================================================
// MODEL
// ======================================================

use App\Models\Ad;
use App\Models\Product;

// ======================================================
// HALAMAN UTAMA
// ======================================================

Route::get('/', function () {

    $categories = [
        'Kendaraan',
        'Peralatan Olahraga',
        'Pakaian',
        'Elektronik',
    ];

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

Route::get('/katalog', [
    CatalogController::class, 'index'
])->name('catalog.index');

Route::get('/katalog/{product}', [
    CatalogController::class, 'show'
])->name('catalog.show');

// ======================================================
// HALAMAN PROMOSI
// ======================================================

Route::get('/promosi', [
    PromosiController::class, 'index'
])->name('promosi');

// ======================================================
// SEMUA HALAMAN LOGIN
// ======================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [
        DashboardController::class, 'index'
    ])->name('dashboard');

    // PROFIL
    Route::get('/profile', [
        ProfileController::class, 'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class, 'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class, 'destroy'
    ])->name('profile.destroy');

    Route::post('/profile/photo', [
        ProfileController::class, 'updatePhoto'
    ])->name('profile.photo.update');

    // ==================================================
    // ADMIN 1
    // ==================================================

    Route::middleware(['auth', 'akses.admin:admin', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [
                DashboardController::class, 'admin'
            ])->name('dashboard');

            Route::get('/users', [
                UserController::class, 'index'
            ])->name('users.index');

            Route::patch('/users/{user}/toggle', [
                UserController::class, 'toggle'
            ])->name('users.toggle');

            Route::patch('/users/{user}/role', [
                UserController::class, 'updateRole'
            ])->name('users.role');

            Route::delete('/users/{user}', [
                UserController::class, 'destroy'
            ])->name('users.destroy');

            Route::resource(
                'categories',
                CategoryController::class
            )->except(['show', 'create']);

            // VERIFIKASI PRODUK
            Route::get('/verifikasi', [
                VerifikasiController::class, 'index'
            ])->name('verifikasi.index');

            Route::patch('/verifikasi/{product}/setujui', [
                VerifikasiController::class, 'setujui'
            ])->name('verifikasi.setujui');

            Route::patch('/verifikasi/{product}/tolak', [
                VerifikasiController::class, 'tolak'
            ])->name('verifikasi.tolak');

            Route::resource(
                'products',
                AdminProductController::class
            )->only(['index', 'show', 'destroy']);

            Route::get('/laporan', [
                LaporanController::class, 'index'
            ])->name('laporan.index');
        });

    // ==================================================
    // ADMIN 2 - KEUANGAN
    // ==================================================

    Route::middleware(['auth', 'akses.admin:keuangan', 'role:admin_keuangan'])    
        ->prefix('admin-keuangan')
        ->name('admin-keuangan.')
        ->group(function () {

            Route::get('/dashboard', [
                DashboardController::class, 'adminKeuangan'
            ])->name('dashboard');

            // PEMBAYARAN BARANG
            Route::get('/pembayaran', [
                PembayaranController::class, 'index'
            ])->name('pembayaran.index');

            Route::patch('/pembayaran/{order}/setujui', [
                PembayaranController::class, 'setujui'
            ])->name('pembayaran.setujui');

            Route::patch('/pembayaran/{order}/tolak', [
                PembayaranController::class, 'tolak'
            ])->name('pembayaran.tolak');

            // PENGATURAN QRIS IKLAN
            Route::get('/pengaturan-qris', [
                QrisController::class, 'index'
            ])->name('qris.index');

            Route::post('/pengaturan-qris', [
                QrisController::class, 'store'
            ])->name('qris.store');

            // MANAJEMEN PAKET IKLAN
            Route::resource(
                'paket-iklan',
                PaketIklanController::class
            )->except(['show']);

            // VERIFIKASI PEMBAYARAN IKLAN
            Route::get('/verifikasi-iklan', [
                VerifikasiIklanController::class, 'index'
            ])->name('verifikasi-iklan.index');

            Route::patch('/verifikasi-iklan/{ad}/konfirmasi', [
                VerifikasiIklanController::class, 'confirm'
            ])->name('verifikasi-iklan.confirm');

            Route::patch('/verifikasi-iklan/{ad}/tolak', [
                VerifikasiIklanController::class, 'reject'
            ])->name('verifikasi-iklan.reject');

            // LAPORAN IKLAN
            Route::get('/laporan-iklan', [
                LaporanIklanController::class, 'index'
            ])->name('laporan-iklan.index');
        });

    // ==================================================
    // PENJUAL
    // ==================================================

    Route::middleware(['role:penjual'])
        ->prefix('penjual')
        ->name('penjual.')
        ->group(function () {

            Route::get('/dashboard', [
                DashboardController::class, 'penjual'
            ])->name('dashboard');

            Route::resource(
                'products',
                ProductController::class
            );

            Route::get('/iklan', [
                AdController::class, 'index'
            ])->name('iklan.index');

            Route::get('/products/{product}/promosikan', [
                AdController::class, 'create'
            ])->name('products.promosikan');

            Route::post('/products/{product}/promosikan', [
                AdController::class, 'store'
            ])->name('products.promosikan.store');

            Route::get('/orders', [
                PenjualOrderController::class, 'index'
            ])->name('orders.index');

            Route::patch('/orders/{order}/kirim', [
                PenjualOrderController::class, 'kirim'
            ])->name('orders.kirim');
        });

    // ==================================================
    // USER / PEMBELI
    // ==================================================

    Route::middleware(['role:user|penjual'])
        ->prefix('user')
        ->name('user.')
        ->group(function () {

            Route::get('/jual', [
                DashboardController::class, 'penjual'
            ])->name('jual');

            Route::get('/dashboard', [
                DashboardController::class, 'user'
            ])->name('dashboard');

            // CHECKOUT
            Route::get('/checkout/{product}', [
                OrderController::class, 'create'
            ])->name('checkout');

            Route::post('/checkout/{product}', [
                OrderController::class, 'store'
            ])->name('checkout.store');

            // RIWAYAT PESANAN
            Route::get('/pesanan', [
                OrderController::class, 'index'
            ])->name('orders.index');

            Route::patch('/pesanan/{order}/ajukan-pembayaran', [
                OrderController::class, 'ajukanPembayaran'
            ])->name('orders.ajukan-pembayaran');

            Route::patch('/pesanan/{order}/diterima', [
                OrderController::class, 'konfirmasiDiterima'
            ])->name('orders.diterima');

            Route::resource(
                'products',
                ProductController::class
            );

            // PESANAN SEBAGAI PENJUAL
            Route::get('/penjualan/pesanan', [
                PenjualOrderController::class, 'index'
            ])->name('sales.orders.index');

            Route::patch('/penjualan/pesanan/{order}/kirim', [
                PenjualOrderController::class, 'kirim'
            ])->name('sales.orders.kirim');

            // IKLAN SAYA
            Route::get('/iklan-saya', [
                DaftarIklanController::class, 'index'
            ])->name('iklan.index');

            Route::get('/daftar-iklan', [
                DaftarIklanController::class, 'create'
            ])->name('iklan.create');

            Route::post('/daftar-iklan', [
                DaftarIklanController::class, 'store'
            ])->name('iklan.store');

            Route::post('/iklan-saya/{ad}/lapor-transfer', [
                DaftarIklanController::class, 'reportTransfer'
            ])->name('iklan.report-transfer');

            // CHAT
            Route::get('/chat', [
                ChatController::class, 'index'
            ])->name('chat.index');

            Route::get('/chat/produk/{product}', [
                ChatController::class, 'start'
            ])->name('chat.start');

            Route::get('/chat/{conversation}', [
                ChatController::class, 'show'
            ])->name('chat.show');

            Route::post('/chat/{conversation}', [
                ChatController::class, 'send'
            ])->name('chat.send');
        });
});

// ======================================================
// AUTENTIKASI
// ======================================================
    Route::get('/__cek', function () {
        return response()->json([
            'driver'         => config('session.driver'),
            'secure_cookie'  => config('session.secure'),
            'domain'         => config('session.domain'),
            'app_url'        => config('app.url'),
            'is_https'       => request()->isSecure(),
            'host'           => request()->getHost(),
            'login'          => auth()->check(),
            'user_id'        => auth()->id(),
            'session_id'     => session()->getId(),
            'jumlah_session' => \Illuminate\Support\Facades\DB::table('sessions')->count(),
        ]);
    });

require __DIR__ . '/auth.php';