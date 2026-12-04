<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Ad;

class DashboardController extends Controller
{
    // REDIRECT DASHBOARD BERDASARKAN ROLE
    public function index()
    {
        return redirect()->route(
            auth()->user()->dashboardRoute()
        );
    }

    // DASHBOARD ADMIN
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

            // Pendapatan hanya dihitung setelah COD selesai
            'pendapatan' => Order::where('metode_pembayaran', 'cod')
                ->where('status', Order::SELESAI)
                ->sum('total_harga'),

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

    // DASHBOARD ADMIN KEUANGAN
    public function adminKeuangan()
    {
        // Transaksi COD yang benar-benar selesai
        $pesananCodSelesai = Order::where('metode_pembayaran', 'cod')
            ->where('status', Order::SELESAI);

        $totalTransaksi = Order::count();

        // COD tidak membutuhkan verifikasi admin keuangan
        $menungguVerifikasi = Order::where('metode_pembayaran', 'qris')
            ->where('status', Order::MENUNGGU_PEMBAYARAN)
            ->count();

        $transaksiBerhasil = (clone $pesananCodSelesai)->count();

        $totalPendapatan = (clone $pesananCodSelesai)
            ->sum('total_harga');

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

    // DASHBOARD PENJUAL
    // Juga dipakai sebagai DASHBOARD JUAL untuk akun user
    public function penjual()
    {
        $user = auth()->user();

        // ========================================
        // STATISTIK PRODUK
        // ========================================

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

        // Produk terjual dihitung setelah COD selesai
        $produkTerjual = OrderItem::query()
            ->where('penjual_id', $user->id)
            ->whereHas('order', function ($query) {
                $query->where('metode_pembayaran', 'cod')
                    ->where('status', Order::SELESAI);
            })
            ->distinct()
            ->count('product_id');

        $produkTerbaru = (clone $produk)
            ->latest()
            ->take(5)
            ->get();

        $barangDitolak = (clone $produk)
            ->where('status', Product::DITOLAK)
            ->latest()
            ->take(3)
            ->get();

        // ========================================
        // PESANAN MILIK PENJUAL
        // ========================================

        $pesananSaya = fn () => Order::whereHas(
            'items',
            fn ($q) => $q->where('penjual_id', $user->id)
        );

        $pesananPerStatus = $pesananSaya()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // COD bisa langsung diproses tanpa verifikasi admin
        $codSiapKirim = $pesananSaya()
            ->where('metode_pembayaran', 'cod')
            ->where('status', Order::MENUNGGU_PEMBAYARAN)
            ->count();

        // Masukkan pesanan COD siap kirim ke kategori siap diproses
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

        // PESANAN YANG PERLU DIKIRIM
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

        // PESANAN TERBARU
        $pesananTerbaru = $pesananSaya()
            ->with([
                'pembeli:id,name',
                'items' => fn ($q) => $q->where(
                    'penjual_id',
                    $user->id
                ),
            ])
            ->latest()
            ->take(5)
            ->get();

        $totalPesanan = $pesananSaya()->count();

        // ========================================
        // TOTAL PENDAPATAN PENJUAL
        // ========================================

        // Pendapatan baru masuk setelah pembeli menyelesaikan COD
        $totalPendapatan = OrderItem::where('penjual_id', $user->id)
            ->whereHas('order', function ($query) {
                $query->where('metode_pembayaran', 'cod')
                    ->where('status', Order::SELESAI);
            })
            ->sum('subtotal');

        // ========================================
        // STATISTIK IKLAN
        // QRIS IKLAN TETAP SEPERTI SEMULA
        // ========================================

        $iklanSaya = Ad::where('user_id', $user->id);

        $totalIklan = (clone $iklanSaya)->count();

        $iklanAktif = (clone $iklanSaya)
            ->where('status', Ad::AKTIF)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->count();

        $iklanMenunggu = (clone $iklanSaya)
            ->whereIn('status', [
                Ad::MENUNGGU_PEMBAYARAN,
                Ad::MENUNGGU_VERIFIKASI,
            ])
            ->count();

        $iklanTerbaru = (clone $iklanSaya)
            ->with('product')
            ->latest()
            ->take(3)
            ->get();

        // ========================================
        // PILIH TAMPILAN DASHBOARD
        // ========================================

        $tampilan = request()->routeIs('user.*')
            ? 'dashboard.jual'
            : 'dashboard.penjual';

        return view($tampilan, compact(
            'totalProduk',
            'produkDisetujui',
            'produkMenunggu',
            'produkDitolak',
            'produkTerjual',
            'produkTerbaru',
            'barangDitolak',
            'pesananPerStatus',
            'pesananPerluDikirim',
            'pesananTerbaru',
            'totalPesanan',
            'totalPendapatan',
            'totalIklan',
            'iklanAktif',
            'iklanMenunggu',
            'iklanTerbaru'
        ));
    }

    // BERANDA MARKETPLACE
    public function user()
    {
        $categories = [
            'Kendaraan',
            'Peralatan Olahraga',
            'Pakaian',
            'Elektronik',
        ];

        $promotedProducts = Ad::with([
                'product.penjual',
            ])
            ->where('status', Ad::AKTIF)
            ->whereHas('product', function ($query) {
                $query->where('status', Product::DISETUJUI);
            })
            ->whereNotNull('starts_at')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->latest('starts_at')
            ->take(3)
            ->get();

        $latestProducts = Product::with('penjual')
            ->where('status', Product::DISETUJUI)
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
