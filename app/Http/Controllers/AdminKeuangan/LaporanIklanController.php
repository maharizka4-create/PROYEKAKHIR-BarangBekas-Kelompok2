<?php

namespace App\Http\Controllers\AdminKeuangan;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanIklanController extends Controller
{
    public function index(Request $request)
    {
        // VALIDASI FILTER
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => [
                'nullable',
                'in:' . implode(',', [
                    Ad::MENUNGGU_PEMBAYARAN,
                    Ad::MENUNGGU_VERIFIKASI,
                    Ad::AKTIF,
                    Ad::SELESAI,
                    Ad::DITOLAK,
                    Ad::DIBATALKAN,
                ]),
            ],
            'payment_status' => [
                'nullable',
                'in:' . implode(',', [
                    Ad::PEMBAYARAN_MENUNGGU,
                    Ad::PEMBAYARAN_DIBAYAR,
                    Ad::PEMBAYARAN_DITOLAK,
                ]),
            ],
        ]);

        // QUERY UTAMA IKLAN
        $query = Ad::query()
            ->with([
                'user',
                'product',
                'package',
            ])
            ->when($request->filled('dari'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->dari);
            })
            ->when($request->filled('sampai'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->sampai);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('payment_status'), function ($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });

        // TOTAL IKLAN
        $totalIklan = (clone $query)->count();

        // IKLAN AKTIF
        $iklanAktif = (clone $query)
            ->where('status', Ad::AKTIF)
            ->count();

        // IKLAN SELESAI
        $iklanSelesai = (clone $query)
            ->where('status', Ad::SELESAI)
            ->count();

        // TOTAL PENDAPATAN DARI IKLAN YANG SUDAH DIBAYAR
        $totalPendapatan = (clone $query)
            ->where('payment_status', Ad::PEMBAYARAN_DIBAYAR)
            ->sum('price');

        // JUMLAH IKLAN BERDASARKAN STATUS
        $perStatus = (clone $query)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        // JUMLAH IKLAN BERDASARKAN STATUS PEMBAYARAN
        $perPembayaran = (clone $query)
            ->selectRaw('payment_status, COUNT(*) as jumlah')
            ->groupBy('payment_status')
            ->pluck('jumlah', 'payment_status');

        // DAFTAR IKLAN
        $ads = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // STATISTIK PAKET IKLAN
        $totalPaket = AdPackage::count();

        $paketAktif = AdPackage::where('is_active', true)->count();

        $paketNonaktif = AdPackage::where('is_active', false)->count();

        // JUMLAH PEMBELIAN SETIAP PAKET
        $purchaseCounts = Ad::query()
            ->select('ad_package_id')
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('ad_package_id')
            ->groupBy('ad_package_id')
            ->pluck('total', 'ad_package_id');

        // DAFTAR PAKET
        $packages = AdPackage::query()
            ->orderBy('name')
            ->get();

        return view('admin-keuangan.laporan-iklan.index', compact(
            'ads',
            'packages',
            'totalIklan',
            'iklanAktif',
            'iklanSelesai',
            'totalPendapatan',
            'perStatus',
            'perPembayaran',
            'totalPaket',
            'paketAktif',
            'paketNonaktif',
            'purchaseCounts',
            'validated'
        ));
    }
}