<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENENTUKAN ROUTE PRODUK
    |--------------------------------------------------------------------------
    */

    private function productRoute(Request $request): string
    {
        return $request->is('user/*')
            ? 'user.products'
            : 'penjual.products';
    }

    // DAFTAR BARANG
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('penjual.products.index', compact('products'));
    }

    // FORM TAMBAH BARANG
    public function create(): View
    {
        $product = new Product();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view(
            'penjual.products.create',
            compact('product', 'categories')
        );
    }

    // SIMPAN BARANG
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validasi($request);

        $data = $this->mapData($validated);

        $data['user_id'] = $request->user()->id;

        // Nilai internal untuk kompatibilitas kolom database lama.
        // Pengguna tidak perlu mengisi stok.
        $data['stock'] = 1;

        // Barang baru menunggu persetujuan Admin 1.
        $data['status'] = Product::MENUNGGU;

        // Upload foto ke Supabase Storage.
        if ($request->hasFile('foto')) {
            $data['image'] = Storage::disk('supabase')
                ->putFile(
                    'products',
                    $request->file('foto')
                );
        }

        Product::create($data);

        return redirect()
            ->route($this->productRoute($request) . '.index')
            ->with(
                'success',
                'Barang berhasil ditambahkan dan menunggu persetujuan Admin 1.'
            );
    }

    // DETAIL BARANG
    public function show(
        Request $request,
        Product $product
    ): View {
        $this->authorizeOwner($request, $product);

        return view('penjual.products.show', compact('product'));
    }

    // FORM EDIT BARANG
    public function edit(
        Request $request,
        Product $product
    ): View {
        $this->authorizeOwner($request, $product);

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view(
            'penjual.products.edit',
            compact('product', 'categories')
        );
    }

    // UPDATE BARANG
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $this->authorizeOwner($request, $product);

        $validated = $this->validasi($request);

        $data = $this->mapData($validated);

        $fotoLama = $product->image;

        // Upload foto baru jika diganti.
        if ($request->hasFile('foto')) {
            $data['image'] = Storage::disk('supabase')
                ->putFile(
                    'products',
                    $request->file('foto')
                );
        }

        // Barang yang diedit diperiksa ulang Admin 1.
        $data['status'] = Product::MENUNGGU;
        $data['alasan_penolakan'] = null;

        // Kolom stock tidak diubah saat update.
        $product->update($data);

        // Hapus foto lama setelah update berhasil.
        if (
            $request->hasFile('foto')
            && $fotoLama
            && !str_starts_with($fotoLama, 'images/')
            && !filter_var($fotoLama, FILTER_VALIDATE_URL)
        ) {
            Storage::disk('supabase')->delete($fotoLama);
        }

        return redirect()
            ->route($this->productRoute($request) . '.index')
            ->with(
                'success',
                'Barang berhasil diperbarui dan menunggu persetujuan Admin 1.'
            );
    }

    // HAPUS BARANG
    public function destroy(
        Request $request,
        Product $product
    ): RedirectResponse {
        $this->authorizeOwner($request, $product);

        // Barang yang pernah dipesan tidak boleh dihapus.
        if (
            OrderItem::query()
                ->where('product_id', $product->id)
                ->exists()
        ) {
            return redirect()
                ->route($this->productRoute($request) . '.index')
                ->with(
                    'error',
                    'Barang ini sudah pernah dipesan sehingga tidak bisa dihapus.'
                );
        }

        // Hapus foto dari Supabase.
        if (
            $product->image
            && !str_starts_with($product->image, 'images/')
            && !filter_var($product->image, FILTER_VALIDATE_URL)
        ) {
            Storage::disk('supabase')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route($this->productRoute($request) . '.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

 
    // VALIDASI FORM
    private function validasi(Request $request): array
    {
        $daftarSubkategori = [
            'Pakaian' => [
                'Baju',
                'Celana',
                'Rok',
                'Sepatu',
                'Tas',
                'Jaket',
            ],

            'Elektronik' => [
                'HP',
                'Laptop',
                'Tablet',
                'Komputer',
                'Aksesori Elektronik',
            ],

            'Kendaraan' => [
                'Mobil',
                'Motor',
                'Sepeda',
            ],

            'Buku' => [
                'Novel',
                'Komik',
                'Buku Pelajaran',
                'Buku Pengetahuan',
            ],

            'Peralatan Olahraga' => [
                'Sepak Bola',
                'Basket',
                'Badminton',
                'Fitness',
                'Peralatan Olahraga Lainnya',
            ],
        ];

        $kategori = $request->input('category');

        $pilihanSubkategori = $daftarSubkategori[$kategori] ?? [];

        return $request->validate([
            'category' => [
                'required',
                'string',
                Rule::exists('categories', 'name'),
            ],

            'subcategory' => [
                'required',
                'string',
                'max:100',
                Rule::in($pilihanSubkategori),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'kondisi' => [
                'required',
                'in:seperti_baru,baik,cukup',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:1',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
    }

    // MAPPING INPUT KE DATABASE
    private function mapData(array $validated): array
    {
        $categoryId = Category::query()
            ->where('name', $validated['category'])
            ->value('id');

        return [
            'category_id' => $categoryId,
            'category' => $validated['category'],
            'subcategory' => $validated['subcategory'],
            'name' => $validated['nama'],
            'description' => $validated['deskripsi'],
            'condition' => $validated['kondisi'],
            'price' => $validated['harga'],
        ];
    }

    // KEAMANAN KEPEMILIKAN BARANG
    private function authorizeOwner(
        Request $request,
        Product $product
    ): void {
        abort_unless(
            (int) $product->user_id === (int) $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke barang ini.'
        );
    }
}