<?php

namespace App\Http\Controllers\AdminKeuangan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanIklanController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalAkhir = $validated['tanggal_akhir'] ?? null;

        // Laporan pendapatan berdasarkan tanggal pembayaran.
        $dibayar = DB::table('ads')
            ->where('payment_status', 'lunas')
            ->whereNotNull('paid_at')
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('paid_at', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('paid_at', '<=', $tanggalAkhir);
            });

        $totalPendapatan = (clone $dibayar)->sum('price');
        $transaksiBerhasil = (clone $dibayar)->count();

        $pendapatanBulanIni = DB::table('ads')
            ->where('payment_status', 'lunas')
            ->whereNotNull('paid_at')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('price');

        $menungguPembayaran = DB::table('ads')
            ->where('payment_status', 'menunggu_pembayaran')
            ->count();

        // Rekap pendapatan berdasarkan paket saat transaksi terjadi.
        $rekapPaket = (clone $dibayar)
            ->select(
                'package_name',
                'duration_days',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(price) as total_pendapatan')
            )
            ->groupBy('package_name', 'duration_days')
            ->orderBy('duration_days')
            ->get();

        // Riwayat pembayaran sukses.
        $riwayat = (clone $dibayar)
            ->leftJoin('users', 'ads.user_id', '=', 'users.id')
            ->select(
                'ads.*',
                'users.name as nama_pengguna'
            )
            ->orderByDesc('ads.paid_at')
            ->orderByDesc('ads.id')
            ->paginate(10)
            ->withQueryString();

        return view('admin-keuangan.laporan-iklan.index', compact(
            'totalPendapatan',
            'transaksiBerhasil',
            'pendapatanBulanIni',
            'menungguPembayaran',
            'rekapPaket',
            'riwayat',
            'tanggalMulai',
            'tanggalAkhir'
        ));
    }
}