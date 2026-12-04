<?php

namespace App\Http\Controllers\AdminKeuangan;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\AdQueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VerifikasiIklanController extends Controller
{
    // ==========================================
    // HALAMAN VERIFIKASI PEMBAYARAN IKLAN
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
    // KONFIRMASI PEMBAYARAN QRIS
    // ==========================================
    public function confirm(
        Request $request,
        Ad $ad,
        AdQueueService $queue
    ): RedirectResponse {

        $request->validate([
            'payment_confirmed' => ['required', 'accepted'],
        ]);

        $updated = DB::table('ads')
            ->where('id', $ad->id)
            ->where('status', Ad::MENUNGGU_PEMBAYARAN)
            ->where('payment_status', Ad::PEMBAYARAN_MENUNGGU)
            ->whereNotNull('transfer_reported_at')
            ->whereNotNull('bukti_pembayaran')
            ->where('transfer_method', 'qris')
            ->update([
                'payment_status' => Ad::PEMBAYARAN_DIBAYAR,
                'status' => Ad::MENUNGGU_VERIFIKASI,
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Verifikasi gagal. Bukti QRIS belum tersedia atau pembayaran sudah diproses.'
            );
        }

        $queue->sync();

        return back()->with(
            'success',
            'Pembayaran QRIS berhasil diverifikasi. Iklan masuk antrean dan akan tayang jika slot tersedia.'
        );
    }

    // ==========================================
    // TOLAK PEMBAYARAN QRIS
    // ==========================================
    public function reject(
        Request $request,
        Ad $ad
    ): RedirectResponse {

        $request->validate([
            'payment_rejected' => ['required', 'accepted'],
        ]);

        $oldPath = null;

        $updated = DB::transaction(function () use ($ad, &$oldPath) {

            $lockedAd = Ad::query()
                ->where('id', $ad->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedAd->status !== Ad::MENUNGGU_PEMBAYARAN ||
                $lockedAd->payment_status !== Ad::PEMBAYARAN_MENUNGGU ||
                !$lockedAd->transfer_reported_at ||
                !$lockedAd->bukti_pembayaran ||
                $lockedAd->transfer_method !== 'qris'
            ) {
                return false;
            }

            $oldPath = $lockedAd->bukti_pembayaran;

            DB::table('ads')
                ->where('id', $lockedAd->id)
                ->update([
                    'payment_status' => Ad::PEMBAYARAN_DITOLAK,
                    'bukti_pembayaran' => null,
                    'transfer_reported_at' => null,
                    'transfer_sender_name' => null,
                    'transfer_reference' => null,
                    'transfer_method' => null,
                    'updated_at' => now(),
                ]);

            return true;
        });

        if (!$updated) {
            return back()->with(
                'error',
                'Penolakan gagal. Pembayaran belum dilaporkan atau sudah diproses.'
            );
        }

        if ($oldPath) {
            Storage::disk('supabase')->delete($oldPath);
        }

        return back()->with(
            'success',
            'Bukti pembayaran ditolak. Penjual dapat mengunggah bukti pembayaran ulang.'
        );
    }
}
