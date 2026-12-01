<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Ad;

class DashboardController extends Controller
{
    // ========================================
    // REDIRECT DASHBOARD BERDASARKAN ROLE
    // ========================================

    public function index()
    {
        return redirect()->route(
            auth()->user()->dashboardRoute()
        );
    }

    // ========================================
    // ADMIN 1 - RIKA
    // ========================================

    public function admin()
    {
        return view('dashboard.admin', [

            'totalPembeli' => User::role(['user', 'pembeli'])->count(),

            'totalPenjual' => User::role('penjual')->count(),

            'totalBarang' => Product::count(),

            'menungguVerifikasi' => Product::where(
                'status',
                Product::MENUNGGU
            )->count(),

            'totalPesanan' => Order::count(),

            'pendapatan' => Order::whereIn('status', [
                Order::DIBAYAR,
                Order::DIKIRIM,
                Order::SELESAI,
            ])->sum('total_harga'),

            'barangMenunggu' => Product::with('penjual')
                ->where('status', Product::MENUNGGU)
                ->latest()
                ->take(5)
                ->get(),

            'barangTerbaru' => Product::with('penjual')
                ->latest()
                ->take(5)
                ->get(),

            'latestUsers' => User::with('roles')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    // ========================================
    // ADMIN 2 - MAHA (KEUANGAN)
    // ========================================

    public function adminKeuangan()
    {
        $statusBerhasil = [
            Order::DIBAYAR,
            Order::DIKIRIM,
            Order::SELESAI,
        ];

        $totalTransaksi = Order::count();

        $menungguVerifikasi = Order::where(
            'status',
            Order::MENUNGGU_PEMBAYARAN
        )->count();

        $transaksiBerhasil = Order::whereIn(
            'status',
            $statusBerhasil
        )->count();

        $totalPendapatan = Order::whereIn(
            'status',
            $statusBerhasil
        )->sum('total_harga');

        $transaksiTerbaru = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.admin-keuangan', compact(
            'totalTransaksi',
            'menungguVerifikasi',
            'transaksiBerhasil',
            'totalPendapatan',
            'transaksiTerbaru'
        ));
    }

    // ========================================
    // PENJUAL
    // ========================================

    public function penjual()
    {
        $user = auth()->user();

        $produk = Product::where('user_id', $user->id);

        $totalProduk = (clone $produk)->count();

        $produkDisetujui = (clone $produk)
            ->where('status', Product::DISETUJUI)
            ->count();

        $produkMenunggu = (clone $produk)
            ->where('status', Product::MENUNGGU)
            ->count();

        $produkDitolak = (clone $produk)
            ->where('status', Product::DITOLAK)
            ->count();

        $produkTerjual = (clone $produk)
            ->where('status', Product::DISETUJUI)
            ->where('stock', '<=', 0)
            ->count();

        $produkTerbaru = (clone $produk)
            ->latest()
            ->take(5)
            ->get();

        $barangDitolak = (clone $produk)
            ->where('status', Product::DITOLAK)
            ->latest()
            ->take(3)
            ->get();

        $pesananSaya = fn () => Order::whereHas(
            'items',
            function ($q) use ($user) {
                $q->where('penjual_id', $user->id);
            }
        );

        $pesananPerStatus = $pesananSaya()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $codSiapKirim = $pesananSaya()
            ->where('metode_pembayaran', 'cod')
            ->where('status', Order::MENUNGGU_PEMBAYARAN)
            ->count();

        $pesananPerStatus = $pesananPerStatus->merge([
            Order::DIBAYAR =>
                (int) ($pesananPerStatus[Order::DIBAYAR] ?? 0)
                + $codSiapKirim,

            Order::MENUNGGU_PEMBAYARAN =>
                max(
                    0,
                    (int) ($pesananPerStatus[Order::MENUNGGU_PEMBAYARAN] ?? 0)
                    - $codSiapKirim
                ),
        ]);

        $pesananPerluDikirim = $pesananSaya()
            ->siapDikirim()
            ->with([
                'pembeli:id,name',
                'items' => fn ($q) => $q->where(
                    'penjual_id',
                    $user->id
                ),
            ])
            ->oldest()
            ->take(5)
            ->get();

        return view('dashboard.penjual', compact(
            'totalProduk',
            'produkDisetujui',
            'produkMenunggu',
            'produkDitolak',
            'produkTerjual',
            'produkTerbaru',
            'barangDitolak',
            'pesananPerStatus',
            'pesananPerluDikirim'
        ));
    }

    // ========================================
    // USER - BERANDA UTAMA SEKENOVA
    // ========================================

    public function user()
    {
        // KATEGORI RESMI SEKENOVA
        $categories = [
            'Kendaraan',
            'Peralatan Olahraga',
            'Pakaian',
            'Elektronik',
        ];

        // PRODUK PROMOSI AKTIF
        // MAKSIMAL 3 PRODUK UNTUK SELURUH MARKETPLACE

        $promotedProducts = Ad::with([
                'product.penjual',
            ])
            ->where('status', Ad::AKTIF)
            ->whereHas('product', function ($query) {
                $query->where('status', Product::DISETUJUI)
                    ->where('stock', '>', 0);
            })
            ->whereNotNull('starts_at')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->latest('starts_at')
            ->take(3)
            ->get();

        // PRODUK TERBARU YANG SUDAH DISETUJUI ADMIN

        $latestProducts = Product::with('penjual')
            ->where('status', Product::DISETUJUI)
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard.user', [
            'user' => auth()->user(),
            'categories' => $categories,
            'promotedProducts' => $promotedProducts,
            'latestProducts' => $latestProducts,
        ]);
    }
}