<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdPackage;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DaftarIklanController extends Controller
{
    // ==========================================
    // HALAMAN IKLAN SAYA
    // ==========================================
    public function index(Request $request): View
    {
        $ads = Ad::query()
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        $qris = Storage::disk('public')->exists('pengaturan/qris.png')
            ? asset('storage/pengaturan/qris.png')
                . '?v=' . Storage::disk('public')->lastModified('pengaturan/qris.png')
            : null;
        return view('user.iklan-saya', compact('ads', 'qris'));
    }

    // ==========================================
    // PILIH PAKET DAN BARANG
    // ==========================================
    public function create(Request $request): View
    {
        $validated = $request->validate([
            'paket' => ['required', 'integer', 'exists:ad_packages,id'],
        ]);

        $package = AdPackage::query()
            ->where('is_active', true)
            ->findOrFail($validated['paket']);

        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->where('status', Product::DISETUJUI)
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        $blockedProductIds = Ad::query()
            ->whereIn('status', [
                Ad::MENUNGGU_PEMBAYARAN,
                Ad::MENUNGGU_VERIFIKASI,
                Ad::AKTIF,
            ])
            ->whereIn('product_id', $products->pluck('id'))
            ->pluck('product_id')
            ->all();

        return view('user.daftar-iklan', compact(
            'package',
            'products',
            'blockedProductIds'
        ));
    }

    // ==========================================
    // SIMPAN PENGAJUAN IKLAN
    // ==========================================
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad_package_id' => [
                'required',
                'integer',
                'exists:ad_packages,id',
            ],
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
        ]);

        $result = DB::transaction(function () use ($request, $validated) {
            $product = Product::query()
                ->where('id', $validated['product_id'])
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $product->status === Product::DISETUJUI
                && $product->stock > 0,
                403,
                'Barang harus disetujui Admin 1 dan memiliki stok.'
            );

            $package = AdPackage::query()
                ->where('is_active', true)
                ->findOrFail($validated['ad_package_id']);

            $existing = Ad::query()
                ->where('product_id', $product->id)
                ->whereIn('status', [
                    Ad::MENUNGGU_PEMBAYARAN,
                    Ad::MENUNGGU_VERIFIKASI,
                    Ad::AKTIF,
                ])
                ->exists();

            if ($existing) {
                return false;
            }

            Ad::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'ad_package_id' => $package->id,
                'product_name' => $product->name,
                'package_name' => $package->name,
                'price' => $package->price,
                'duration_days' => $package->duration_days,
                'status' => Ad::MENUNGGU_PEMBAYARAN,
                'payment_status' => Ad::PEMBAYARAN_MENUNGGU,
            ]);

            return true;
        });

        if (!$result) {
            return back()
                ->withInput()
                ->with('error', 'Barang ini masih memiliki pengajuan atau iklan aktif.');
        }

        return redirect()
            ->route('user.iklan.index')
            ->with('success', 'Pengajuan iklan berhasil. Silakan lakukan pembayaran menggunakan QRIS.');
    }

    // ==========================================
    // UPLOAD / UPLOAD ULANG BUKTI PEMBAYARAN QRIS
    // ==========================================
    public function reportTransfer(
        Request $request,
        Ad $ad
    ): RedirectResponse {
        abort_unless(
            (int) $ad->user_id === (int) $request->user()->id,
            403
        );

        $validated = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'transfer_sender_name' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $result = DB::transaction(function () use ($ad, $request, $validated) {
            $lockedAd = Ad::query()
                ->where('id', $ad->id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Bisa upload pertama kali atau upload ulang setelah ditolak.
            if (
                $lockedAd->status !== Ad::MENUNGGU_PEMBAYARAN ||
                !in_array($lockedAd->payment_status, [
                    Ad::PEMBAYARAN_MENUNGGU,
                    Ad::PEMBAYARAN_DITOLAK,
                ], true) ||
                $lockedAd->transfer_reported_at !== null
            ) {
                return false;
            }

            $path = $request->file('bukti_pembayaran')
                ->store('ads/bukti-pembayaran', 'public');

            DB::table('ads')
                ->where('id', $lockedAd->id)
                ->update([
                    'bukti_pembayaran' => $path,
                    'payment_status' => Ad::PEMBAYARAN_MENUNGGU,
                    'transfer_reported_at' => now(),
                    'transfer_sender_name' => $validated['transfer_sender_name'],
                    'transfer_method' => 'qris',
                    'transfer_reference' => 'QRIS-AD-' . str_pad(
                        (string) $lockedAd->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'updated_at' => now(),
                ]);

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('user.iklan.index')
                ->with('error', 'Bukti pembayaran sudah dikirim atau status iklan telah berubah.');
        }

        return redirect()
            ->route('user.iklan.index')
            ->with('success', 'Bukti pembayaran QRIS berhasil dikirim. Menunggu verifikasi Admin Keuangan.');
    }
}
