<?php

namespace App\Http\Controllers\AdminKeuangan;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\AdQueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiIklanController extends Controller
{
    // ==========================================
    // HALAMAN VERIFIKASI IKLAN ADMIN 2
    // ==========================================
    public function index(AdQueueService $queue): View
    {
        $queue->sync();

        $ads = Ad::with(['product', 'user'])
            ->latest()
            ->paginate(15);

        return view(
            'admin-keuangan.verifikasi-iklan',
            compact('ads')
        );
    }

    // ==========================================
    // KONFIRMASI PEMBAYARAN SIMULASI
    // ==========================================
    public function confirm(
        Request $request,
        Ad $ad,
        AdQueueService $queue
    ): RedirectResponse {

        $request->validate([
            'payment_confirmed' => ['required', 'accepted'],
        ]);

        // Hanya pengajuan yang sudah disimulasikan User
        // dan masih menunggu pembayaran yang dapat dikonfirmasi.
        $updated = DB::table('ads')
            ->where('id', $ad->id)
            ->where('status', Ad::MENUNGGU_PEMBAYARAN)
            ->where('payment_status', Ad::PEMBAYARAN_MENUNGGU)
            ->whereNotNull('transfer_reported_at')
            ->where('transfer_method', 'simulasi')
            ->update([
                'payment_status' => 'lunas',
                'status' => Ad::MENUNGGU_VERIFIKASI,
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Konfirmasi gagal. User belum melakukan simulasi pembayaran atau pengajuan sudah diproses.'
            );
        }

        // Sistem antrean tetap menggunakan service lama.
        // Maksimal tiga iklan aktif.
        $queue->sync();

        return back()->with(
            'success',
            'Pembayaran simulasi dikonfirmasi. Iklan aktif jika slot tersedia atau masuk antrean.'
        );
    }
}