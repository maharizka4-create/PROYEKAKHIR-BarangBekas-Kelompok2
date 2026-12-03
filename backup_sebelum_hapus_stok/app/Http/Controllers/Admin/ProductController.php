<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Daftar semua produk
    public function index(Request $request)
    {
        $products = Product::with(['penjual', 'category'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('category_id', $request->kategori);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    // Detail satu produk
    public function show(Product $product)
    {
        $product->load(['penjual', 'category']);

        return view('admin.products.show', compact('product'));
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        // Produk yang sudah pernah dipesan tidak boleh dihapus
        $pernahDipesan = OrderItem::where(
            'product_id',
            $product->id
        )->exists();

        if ($pernahDipesan) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $fotoLama = $product->image;

        // Hapus data produk dari database
        $product->delete();

        // Hapus foto dari Supabase jika menggunakan path Storage
        if (
            $fotoLama &&
            !str_starts_with($fotoLama, 'images/') &&
            !filter_var($fotoLama, FILTER_VALIDATE_URL)
        ) {
            try {
                Storage::disk('supabase')->delete($fotoLama);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}