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
    // MENAMPILKAN PESANAN MASUK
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

    // MEMPROSES PENGIRIMAN PESANAN
    public function kirim(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'kurir' => ['required', 'string', 'max:100'],
            'nomor_resi' => ['required', 'string', 'max:100'],
        ]);

        $penjualId = $request->user()->id;

        DB::transaction(function () use ($order, $penjualId, $validated) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan milik penjual yang sedang login.
            $adaBarangMilikPenjual = $lockedOrder->items()
                ->where('penjual_id', $penjualId)
                ->exists();

            abort_unless(
                $adaBarangMilikPenjual,
                403,
                'Pesanan ini bukan milik kamu.'
            );

            // PEMBAYARAN QRIS
            if (in_array($lockedOrder->metode_pembayaran, ['qris', 'transfer'], true)) {

                if ($lockedOrder->status !== Order::DIBAYAR) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Pesanan belum disetujui Admin dan belum dapat dikirim.'
                    ]);
                }

                $payment = $lockedOrder->payment()
                    ->lockForUpdate()
                    ->first();

                if (!$payment || $payment->status !== Payment::DIBAYAR) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pembayaran belum diverifikasi oleh Admin.'
                    ]);
                }
            }

            // PEMBAYARAN COD
            elseif ($lockedOrder->metode_pembayaran === 'cod') {

                if ($lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN) {
                    throw ValidationException::withMessages([
                        'pesanan' => 'Pesanan COD tidak dapat diproses atau sudah dikirim.'
                    ]);
                }
            }

            else {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Metode pembayaran tidak dikenali.'
                ]);
            }

            // SIMPAN INFORMASI PENGIRIMAN
            $lockedOrder->update([
                'status' => Order::DIKIRIM,
                'kurir' => $validated['kurir'],
                'nomor_resi' => $validated['nomor_resi'],
                'dikirim_pada' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Pesanan berhasil dikirim. Informasi kurir dan nomor resi sudah disimpan.'
        );
    }
}
