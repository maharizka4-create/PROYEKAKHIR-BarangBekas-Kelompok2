<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    /**
     * Daftar subkategori berdasarkan kategori utama.
     */
    private function daftarSubkategori(): array
    {
        return [
            'Pakaian' => [
                'Baju',
                'Celana',
                'Rok',
                'Sepatu',
                'Tas',
                'Jaket',
                'Lainnya',
            ],

            'Elektronik' => [
                'HP',
                'Laptop',
                'Tablet',
                'Komputer',
                'Aksesori Elektronik',
                'Lainnya',
            ],

            'Kendaraan' => [
                'Mobil',
                'Motor',
                'Sepeda',
                'Lainnya',
            ],

            'Buku' => [
                'Novel',
                'Komik',
                'Buku Pelajaran',
                'Buku Pengetahuan',
                'Lainnya',
            ],

            'Peralatan Olahraga' => [
                'Sepak Bola',
                'Basket',
                'Badminton',
                'Fitness',
                'Peralatan Olahraga Lainnya',
            ],
        ];
    }

    /**
     * Menampilkan katalog produk.
     */
    public function index(Request $request): View
    {
        $daftarSubkategori = $this->daftarSubkategori();

        $kategoriTerpilih = $request->input('category');

        $pilihanSubkategori =
            $daftarSubkategori[$kategoriTerpilih] ?? [];

        // VALIDASI FILTER
        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'category' => [
                'nullable',
                'string',
                'max:100',
                Rule::exists('categories', 'name'),
            ],

            'subcategory' => [
                'nullable',
                'string',
                'max:100',
                Rule::in($pilihanSubkategori),
            ],

            'condition' => [
                'nullable',
                'in:seperti_baru,baik,cukup',
            ],
        ]);

        // MENGAMBIL KATEGORI UTAMA
        $categories = Category::query()
            ->orderBy('name')
            ->get(['name']);

        // QUERY PRODUK KATALOG
        $products = Product::query()
            ->where('status', Product::DISETUJUI)

            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    );
                }
            )

            ->when(
                $filters['category'] ?? null,
                function ($query, $category) {
                    $query->where('category', $category);
                }
            )

            ->when(
                $filters['subcategory'] ?? null,
                function ($query, $subcategory) {
                    $query->where('subcategory', $subcategory);
                }
            )

            ->when(
                $filters['condition'] ?? null,
                function ($query, $condition) {
                    $query->where('condition', $condition);
                }
            )

            ->latest()
            ->paginate(12)
            ->withQueryString();

        // SUBKATEGORI SESUAI KATEGORI TERPILIH
        $subcategories =
            $daftarSubkategori[$filters['category'] ?? ''] ?? [];

        return view('catalog.index', compact(
            'products',
            'filters',
            'categories',
            'subcategories'
        ));
    }

    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product): View
    {
        abort_unless(
            $product->status === Product::DISETUJUI,
            404
        );

        return view('catalog.show', compact('product'));
    }
}