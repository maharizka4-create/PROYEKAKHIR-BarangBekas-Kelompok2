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
     * Menampilkan daftar pembayaran yang menunggu verifikasi.
     */
    public function index(): View
    {
        $orders = Order::with([
                'user',
                'items',
                'payment'
            ])
            ->where('metode_pembayaran', 'transfer')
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
     * Menyetujui pembayaran Pembeli.
     */
    public function setujui(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pembayaran menggunakan transfer.
            abort_unless(
                $lockedOrder->metode_pembayaran === 'transfer',
                403,
                'Pesanan ini bukan pembayaran transfer.'
            );

            // Pastikan pesanan masih menunggu pembayaran.
            if (
                $lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN
            ) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Status pesanan sudah berubah dan tidak dapat diverifikasi.'
                ]);
            }

            // Ambil data pembayaran dan kunci barisnya.
            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Data pembayaran tidak ditemukan.'
                ]);
            }

            // Pastikan pembayaran menunggu verifikasi.
            if ($payment->status !== Payment::MENUNGGU_VERIFIKASI) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran sudah diproses sebelumnya.'
                ]);
            }

            // Perbarui data pembayaran.
            $payment->update([
                'status' => Payment::DIBAYAR,
                'catatan' => null,
                'diverifikasi_pada' => now(),
                'diverifikasi_oleh' => auth()->id(),
            ]);

            // Perbarui status pesanan.
            $lockedOrder->update([
                'status' => Order::DIBAYAR,
                'dibayar_pada' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi. Penjual sekarang dapat memproses pesanan.'
        );
    }


    /**
     * Menolak pengajuan pembayaran Pembeli.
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

            // Pastikan pembayaran menggunakan transfer.
            abort_unless(
                $lockedOrder->metode_pembayaran === 'transfer',
                403,
                'Pesanan ini bukan pembayaran transfer.'
            );

            // Pastikan pesanan masih menunggu pembayaran.
            if (
                $lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN
            ) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pesanan sudah diproses dan tidak dapat ditolak.'
                ]);
            }

            // Ambil data pembayaran.
            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Data pembayaran tidak ditemukan.'
                ]);
            }

            // Pastikan pembayaran menunggu verifikasi.
            if ($payment->status !== Payment::MENUNGGU_VERIFIKASI) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pengajuan pembayaran sudah diproses sebelumnya.'
                ]);
            }

            // Simpan penolakan dan alasan Admin.
            $payment->update([
                'status' => Payment::DITOLAK,
                'catatan' => $validated['catatan'],
                'diverifikasi_pada' => now(),
                'diverifikasi_oleh' => auth()->id(),
            ]);

            // Status pesanan tetap menunggu pembayaran.
            // Pembeli dapat mengajukan pembayaran kembali.
        });

        return back()->with(
            'success',
            'Pengajuan pembayaran berhasil ditolak. Pembeli dapat mengajukan pembayaran kembali.'
        );
    }
}