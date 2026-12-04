<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    // MENAMPILKAN HALAMAN CHECKOUT
    public function create(Product $product): View
    {
        abort_unless(
            $product->status === 'approved',
            404,
            'Produk tidak tersedia.'
        );

        abort_if(
            (int) $product->user_id === (int) auth()->id(),
            403,
            'Kamu tidak dapat membeli produk milik sendiri.'
        );

        return view('orders.checkout', compact('product'));
    }

    // CHECKOUT BARANG: COD SAJA, JUMLAH SELALU 1
    // STOK TIDAK DIKURANGI
    public function store(
        Request $request,
        Product $product
    ): RedirectResponse {

        $data = $request->validate([
            'alamat_pengiriman' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $order = DB::transaction(function () use (
            $request,
            $product,
            $data
        ) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedProduct->status !== 'approved') {
                throw ValidationException::withMessages([
                    'produk' => 'Produk tidak tersedia.',
                ]);
            }

            if (
                (int) $lockedProduct->user_id ===
                (int) $request->user()->id
            ) {
                throw ValidationException::withMessages([
                    'produk' => 'Kamu tidak dapat membeli produk sendiri.',
                ]);
            }

            $harga = (int) round((float) $lockedProduct->price);
            $jumlah = 1;
            $subtotal = $harga;

            $order = Order::create([
                'kode' => 'SKN-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'user_id' => $request->user()->id,
                'total_harga' => $subtotal,
                'status' => Order::MENUNGGU_PEMBAYARAN,
                'metode_pembayaran' => 'cod',
                'alamat_pengiriman' => $data['alamat_pengiriman'],
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $lockedProduct->id,
                'penjual_id' => $lockedProduct->user_id,
                'nama_barang' => $lockedProduct->name,
                'harga' => $harga,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'kode' => 'PAY-' . now()->format('ymd')
                    . '-' . Str::upper(Str::random(8)),
                'metode_pembayaran' => 'cod',
                'nominal' => $subtotal,
                'status' => Payment::MENUNGGU_PEMBAYARAN,
            ]);

            // Stok sengaja tidak dikurangi.

            return $order;
        });

        return redirect()
            ->route('user.orders.index')
            ->with(
                'success',
                'Pesanan COD berhasil dibuat. Kode pesanan: ' . $order->kode
            );
    }

    // PENGAJUAN BUKTI QRIS UNTUK PESANAN LAMA
    public function ajukanPembayaran(
        Request $request,
        Order $order
    ): RedirectResponse {

        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        $data = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

            $path = Storage::disk('supabase')->putFile(
            'bukti-pembayaran',
            $request->file('bukti_pembayaran')
        );

        try {
            DB::transaction(function () use ($order, $path) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedOrder->metode_pembayaran !== 'qris' ||
                    $lockedOrder->status !== Order::MENUNGGU_PEMBAYARAN
                ) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pesanan tidak dapat diajukan untuk pembayaran.',
                    ]);
                }

                $payment = Payment::where('order_id', $lockedOrder->id)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Data pembayaran tidak ditemukan.',
                    ]);
                }

                if ($payment->status === Payment::DIBAYAR) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pembayaran sudah diverifikasi.',
                    ]);
                }

                if ($payment->status === Payment::MENUNGGU_VERIFIKASI) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Pembayaran sedang menunggu verifikasi Admin.',
                    ]);
                }

                if (!in_array($payment->status, [
                    Payment::MENUNGGU_PEMBAYARAN,
                    Payment::DITOLAK,
                ], true)) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Status pembayaran tidak dapat diajukan.',
                    ]);
                }

                if ($payment->bukti_pembayaran) {
                    Storage::disk('supabase')->delete(
                        $payment->bukti_pembayaran
                    );
                }

                $payment->update([
                    'bukti_pembayaran' => $path,
                    'status' => Payment::MENUNGGU_VERIFIKASI,
                    'diajukan_pada' => now(),
                    'diverifikasi_pada' => null,
                    'diverifikasi_oleh' => null,
                    'catatan' => null,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('supabase')->delete($path);
            throw $e;
        }

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi Admin.'
        );
    }

    // RIWAYAT PEMBELIAN USER
    public function index(Request $request): View
    {
        $orders = Order::with([
            'items',
            'payment',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    // USER KONFIRMASI BARANG DITERIMA DAN PEMBAYARAN COD
    public function konfirmasiDiterima(
        Request $request,
        Order $order
    ): RedirectResponse {

        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke pesanan ini.'
        );

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== Order::DIKIRIM) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan belum dikirim atau sudah selesai.',
                ]);
            }

            if ($lockedOrder->metode_pembayaran !== 'cod') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Konfirmasi ini hanya untuk pesanan COD.',
                ]);
            }

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $lockedOrder->id,
                    'kode' => 'PAY-' . now()->format('ymd')
                        . '-' . Str::upper(Str::random(8)),
                    'metode_pembayaran' => 'cod',
                    'nominal' => $lockedOrder->total_harga,
                    'status' => Payment::MENUNGGU_PEMBAYARAN,
                ]);
            }

            $payment->update([
                'metode_pembayaran' => 'cod',
                'nominal' => $lockedOrder->total_harga,
                'status' => Payment::DIBAYAR,
                'diajukan_pada' => now(),
                'diverifikasi_pada' => now(),
                'catatan' => null,
            ]);

            $lockedOrder->update([
                'status' => Order::SELESAI,
                'diterima_pada' => now(),
                'dibayar_pada' => now(),
            ]);
        });

        return redirect()
            ->route('user.orders.index')
            ->with(
                'success',
                'Pembelian COD berhasil! Terima kasih sudah berbelanja di SEKENOVA.'
            );
    }
}
