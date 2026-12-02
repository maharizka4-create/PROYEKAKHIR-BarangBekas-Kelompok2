
<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\AdPackage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdController extends Controller
{
    /**
     * Menampilkan daftar promosi milik penjual.
     */
    public function index(Request $request): View
    {
        $promotions = Ad::with(['product', 'package'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('penjual.iklan.index', compact('promotions'));
    }

    /**
     * Menampilkan pilihan paket iklan.
     */
    public function create(Request $request, Product $product): View
    {
        $this->authorizeProduct($request, $product);

        abort_unless(
            $product->status === Product::DISETUJUI,
            403,
            'Hanya produk yang sudah disetujui yang dapat dipromosikan.'
        );

        $packages = AdPackage::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('penjual.iklan.create', compact('product', 'packages'));
    }

    /**
     * Menyimpan pengajuan iklan.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeProduct($request, $product);

        abort_unless(
            $product->status === Product::DISETUJUI,
            403,
            'Produk belum disetujui Admin.'
        );

        $validated = $request->validate([
            'ad_package_id' => [
                'required',
                'integer',
                'exists:ad_packages,id',
            ],
        ]);

        $package = AdPackage::where('is_active', true)
            ->findOrFail($validated['ad_package_id']);

        $existingAd = Ad::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->whereIn('status', [
                Ad::MENUNGGU_PEMBAYARAN,
                Ad::MENUNGGU_VERIFIKASI,
                Ad::AKTIF,
            ])
            ->exists();

        if ($existingAd) {
            return redirect()
                ->route('penjual.products.index')
                ->with('error', 'Produk ini masih memiliki pengajuan iklan yang diproses atau sedang aktif.');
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

        return redirect()
            ->route('penjual.products.index')
            ->with('success', 'Pengajuan iklan berhasil dibuat. Silakan lanjutkan proses pembayaran.');
    }

    /**
     * Memastikan produk milik penjual yang login.
     */
    private function authorizeProduct(Request $request, Product $product): void
    {
        abort_unless(
            (int) $product->user_id === (int) $request->user()->id,
            403
        );
    }
}
