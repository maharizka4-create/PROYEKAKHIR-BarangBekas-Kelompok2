<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar pembayaran QRIS yang menunggu verifikasi.
     */
    public function index(): View
    {
        $orders = Order::with([
                'user',
                'items',
                'payment'
            ])
            ->where('metode_pembayaran', 'qris')
            ->whereHas('payment', function ($query) {
                $query->where(
                    'status',
                    Payment::MENUNGGU_VERIFIKASI
                );
            })
            ->latest()
            ->paginate(10);

        return view('admin.pembayaran.index', compact('orders'));
    }

    /**
     * Menyetujui pembayaran QRIS.
     */
    public function setujui(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan menggunakan QRIS.
            abort_unless(
                $lockedOrder->metode_pembayaran === 'qris',
                403,
                'Pesanan ini bukan pembayaran QRIS.'
            );

            if ($lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Status pesanan sudah berubah dan tidak dapat diverifikasi.'
                ]);
            }

            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Data pembayaran tidak ditemukan.'
                ]);
            }

            if ($payment->status !== Payment::MENUNGGU_VERIFIKASI) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran sudah diproses sebelumnya.'
                ]);
            }

            // Pastikan bukti pembayaran sudah diunggah.
            if (!$payment->bukti_pembayaran) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Bukti pembayaran belum tersedia.'
                ]);
            }

            $payment->update([
                'status' => Payment::DIBAYAR,
                'catatan' => null,
                'diverifikasi_pada' => now(),
                'diverifikasi_oleh' => auth()->id(),
            ]);

            $lockedOrder->update([
                'status' => Order::DIBAYAR,
                'dibayar_pada' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran QRIS berhasil diverifikasi. Penjual sekarang dapat memproses pesanan.'
        );
    }

    /**
     * Menolak pengajuan pembayaran QRIS.
     */
    public function tolak(
        Request $request,
        Order $order
    ): RedirectResponse {

        $validated = $request->validate([
            'catatan' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedOrder->metode_pembayaran === 'qris',
                403,
                'Pesanan ini bukan pembayaran QRIS.'
            );

            if ($lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pesanan sudah diproses dan tidak dapat ditolak.'
                ]);
            }

            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Data pembayaran tidak ditemukan.'
                ]);
            }

            if ($payment->status !== Payment::MENUNGGU_VERIFIKASI) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pengajuan pembayaran sudah diproses sebelumnya.'
                ]);
            }

            $payment->update([
                'status' => Payment::DITOLAK,
                'catatan' => $validated['catatan'],
                'diverifikasi_pada' => now(),
                'diverifikasi_oleh' => auth()->id(),
            ]);

            // Pesanan tetap menunggu pembayaran.
            // Pembeli dapat mengunggah ulang bukti pembayaran.
        });

        return back()->with(
            'success',
            'Pengajuan pembayaran QRIS berhasil ditolak. Pembeli dapat mengunggah ulang bukti pembayaran.'
        );
    }
}
