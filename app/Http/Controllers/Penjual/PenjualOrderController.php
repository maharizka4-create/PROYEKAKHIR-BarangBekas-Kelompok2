<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualOrderController extends Controller
{
    // ========================================
    // MENAMPILKAN PESANAN MASUK
    // ========================================

    public function index(Request $request): View
    {
        $penjualId = $request->user()->id;

        $orders = Order::whereHas('items', function ($query) use ($penjualId) {
                $query->where('penjual_id', $penjualId);
            })
            ->with([
                'pembeli',
                'payment',
                'items' => function ($query) use ($penjualId) {
                    $query->where('penjual_id', $penjualId);
                }
            ])
            ->latest()
            ->paginate(10);

        return view('penjual.orders.index', compact('orders'));
    }


    // ========================================
    // MEMPROSES PENGIRIMAN PESANAN
    // ========================================

    public function kirim(
        Request $request,
        Order $order
    ): RedirectResponse {

        $penjualId = $request->user()->id;

        DB::transaction(function () use ($order, $penjualId) {

            // Mengunci data pesanan.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan pesanan memiliki barang milik penjual.
            $adaBarangMilikPenjual = $lockedOrder->items()
                ->where('penjual_id', $penjualId)
                ->exists();

            abort_unless(
                $adaBarangMilikPenjual,
                403,
                'Pesanan ini bukan milik kamu.'
            );

            // ========================================
            // PEMBAYARAN TRANSFER
            // ========================================

            if ($lockedOrder->metode_pembayaran === 'transfer') {

                // Status pesanan harus sudah dibayar.
                if ($lockedOrder->status !== Order::DIBAYAR) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Pesanan belum disetujui Admin dan belum dapat dikirim.'
                    ]);
                }

                // Pastikan data pembayaran tersedia.
                $payment = $lockedOrder->payment()
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Data pembayaran tidak ditemukan.'
                    ]);
                }

                // Status pembayaran juga harus sudah disetujui.
                if ($payment->status !== Payment::DIBAYAR) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pembayaran belum diverifikasi oleh Admin.'
                    ]);
                }

            }

            // ========================================
            // PEMBAYARAN COD
            // ========================================

            elseif ($lockedOrder->metode_pembayaran === 'cod') {

                // COD dapat dikirim sebelum pembayaran diterima.
                if ($lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Pesanan COD tidak dapat diproses atau sudah dikirim.'
                    ]);
                }

            }

            // ========================================
            // METODE PEMBAYARAN TIDAK VALID
            // ========================================

            else {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Metode pembayaran tidak dikenali.'
                ]);
            }

            // ========================================
            // MENGUBAH STATUS PESANAN
            // ========================================

            $lockedOrder->update([
                'status' => Order::DIKIRIM,
            ]);

        });

        return back()->with(
            'success',
            'Pesanan berhasil diproses dan ditandai sedang dikirim.'
        );
    }
}