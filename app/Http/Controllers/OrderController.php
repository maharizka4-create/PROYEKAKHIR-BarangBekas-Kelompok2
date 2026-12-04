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
    // =========================================
    // MENAMPILKAN HALAMAN CHECKOUT
    // =========================================
    public function create(Product $product): View
    {
        abort_unless(
            $product->status === 'approved' && $product->stock > 0,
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

    // =========================================
    // MENYIMPAN PESANAN DAN PEMBAYARAN
    // =========================================
    public function store(
        Request $request,
        Product $product
    ): RedirectResponse {

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'alamat_pengiriman' => ['required', 'string', 'max:2000'],
            'metode_pembayaran' => ['required', 'in:qris,cod'],
        ]);

        $order = DB::transaction(function () use (
            $request,
            $product,
            $data
        ) {
            $lockedProduct = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedProduct->status !== 'approved' ||
                $lockedProduct->stock < $data['jumlah']
            ) {
                throw ValidationException::withMessages([
                    'produk' => 'Produk tidak tersedia atau stok tidak mencukupi.',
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
            $jumlah = (int) $data['jumlah'];
            $subtotal = $harga * $jumlah;

            $order = Order::create([
                'kode' => 'SKN-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'user_id' => $request->user()->id,
                'total_harga' => $subtotal,
                'status' => Order::MENUNGGU_PEMBAYARAN,
                'metode_pembayaran' => $data['metode_pembayaran'],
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

            // Membuat data pembayaran QRIS.
            if ($data['metode_pembayaran'] === 'qris') {
                Payment::create([
                    'order_id' => $order->id,
                    'kode' => 'PAY-' . now()->format('ymd')
                        . '-' . Str::upper(Str::random(8)),
                    'metode_pembayaran' => 'qris',
                    'nominal' => $subtotal,
                    'status' => Payment::MENUNGGU_PEMBAYARAN,
                ]);
            }

            $lockedProduct->decrement('stock', $jumlah);

            return $order;
        });

        return redirect()
            ->route('user.orders.index')
            ->with(
                'success',
                'Pesanan berhasil dibuat. Kode pesanan: ' . $order->kode
            );
    }

    // =========================================
    // PEMBELI MENGAJUKAN VERIFIKASI PEMBAYARAN
    // =========================================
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

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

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

                // Hapus bukti lama jika pembeli mengajukan ulang.
                if ($payment->bukti_pembayaran) {
                    Storage::disk('public')->delete(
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
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi Admin.'
        );
    }

    // =========================================
    // MENAMPILKAN RIWAYAT PEMBELIAN
    // =========================================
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

    // =========================================
    // KONFIRMASI BARANG SUDAH DITERIMA
    // =========================================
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

            $lockedOrder->update([
                'status' => Order::SELESAI,
                'diterima_pada' => now(),

                'dibayar_pada' =>
                    $lockedOrder->metode_pembayaran === 'cod'
                        ? now()
                        : $lockedOrder->dibayar_pada,
            ]);
        });

        return redirect()
            ->route('user.orders.index')
            ->with(
                'success',
                'Terima kasih! Pesanan berhasil dikonfirmasi sudah diterima.'
            );
    }
}
