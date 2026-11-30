<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return redirect()->route(
            auth()->user()->dashboardRoute()
        );
    }

    public function admin()
    {
        return view('dashboard.admin', [
            // Role user dan pembeli dihitung sebagai pembeli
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

    public function penjual()
    {
        $user = auth()->user();

        // ---- Barang milik penjual ----
        $produk = Product::where('user_id', $user->id);

        $totalProduk     = (clone $produk)->count();
        $produkDisetujui = (clone $produk)->where('status', Product::DISETUJUI)->count();
        $produkMenunggu  = (clone $produk)->where('status', Product::MENUNGGU)->count();
        $produkDitolak   = (clone $produk)->where('status', Product::DITOLAK)->count();

        // Terjual = sudah disetujui dan stoknya habis
        $produkTerjual = (clone $produk)
            ->where('status', Product::DISETUJUI)
            ->where('stock', '<=', 0)
            ->count();

        $produkTerbaru = (clone $produk)->latest()->take(5)->get();

        $barangDitolak = (clone $produk)
            ->where('status', Product::DITOLAK)
            ->latest()
            ->take(3)
            ->get();

        // ---- Pesanan yang berisi barang penjual ini ----
        $pesananSaya = fn () => Order::whereHas('items', function ($q) use ($user) {
            $q->where('penjual_id', $user->id);
        });

        $pesananPerStatus = $pesananSaya()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // COD yang belum dibayar sudah boleh dikirim,
        // jadi dihitung sebagai "perlu dikirim"
        $codSiapKirim = $pesananSaya()
            ->where('metode_pembayaran', 'cod')
            ->where('status', Order::MENUNGGU_PEMBAYARAN)
            ->count();

        $pesananPerStatus = $pesananPerStatus->merge([
            Order::DIBAYAR => (int) ($pesananPerStatus[Order::DIBAYAR] ?? 0) + $codSiapKirim,
            Order::MENUNGGU_PEMBAYARAN => max(0, (int) ($pesananPerStatus[Order::MENUNGGU_PEMBAYARAN] ?? 0) - $codSiapKirim),
        ]);

        $pesananPerluDikirim = $pesananSaya()
            ->siapDikirim()
            ->with([
                'pembeli:id,name',
                'items' => fn ($q) => $q->where('penjual_id', $user->id),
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

        public function user()
        {
            return view('dashboard.user', [
                'user' => auth()->user(),
            ]);
        }
}