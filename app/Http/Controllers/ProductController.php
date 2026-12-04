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

        // Nilai internal untuk kompatibilitas database lama.
        $data['stock'] = 1;

        // Barang baru menunggu persetujuan Admin 1.
        $data['status'] = Product::MENUNGGU;

        // Upload foto ke Supabase Storage.
        if ($request->hasFile('foto')) {
            $data['image'] = Storage::disk('supabase')
                ->putFile('products', $request->file('foto'));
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

        if ($request->hasFile('foto')) {
            $data['image'] = Storage::disk('supabase')
                ->putFile('products', $request->file('foto'));
        }

        // Barang yang diedit diperiksa ulang Admin 1.
        $data['status'] = Product::MENUNGGU;
        $data['alasan_penolakan'] = null;

        // Stok tidak diubah saat update.
        $product->update($data);

        // Hapus foto lama setelah foto baru berhasil diunggah.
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

    /*
    |--------------------------------------------------------------------------
    | OTOMATISASI SUBKATEGORI CERDAS
    |--------------------------------------------------------------------------
    */

    private function tentukanSubkategori(
        string $category,
        string $nama,
        string $deskripsi
    ): string {

        $aturan = [

            // =========================
            // PAKAIAN
            // =========================
            'Pakaian' => [
                'Sepatu' => [
                    'sepatu', 'sneakers', 'sneaker',
                    'heels', 'high heels', 'flat shoes',
                    'sandal', 'boots', 'loafers',
                    'running shoes', 'sport shoes',
                ],

                'Celana' => [
                    'celana', 'jeans', 'jins',
                    'chino', 'legging', 'shorts',
                    'cargo pants', 'trousers',
                    'jogger pants', 'kulot',
                ],

                'Rok' => [
                    'rok', 'skirt', 'mini skirt',
                    'maxi skirt', 'pleated skirt',
                ],

                'Tas' => [
                    'tas', 'handbag', 'backpack',
                    'ransel', 'tote bag', 'sling bag',
                    'shoulder bag', 'waist bag',
                    'crossbody bag', 'clutch',
                ],

                'Jaket' => [
                    'jaket', 'hoodie', 'sweater',
                    'cardigan', 'coat', 'blazer',
                    'windbreaker', 'outerwear',
                ],

                'Baju' => [
                    'baju', 'kaos', 'kemeja',
                    'shirt', 'tshirt', 'blouse',
                    'dress', 'gamis', 'polo shirt',
                    'atasan', 'jersey', 'tank top',
                ],
            ],

            // =========================
            // ELEKTRONIK
            // =========================
            'Elektronik' => [
                'HP' => [
                    'hp', 'handphone', 'smartphone',
                    'iphone', 'samsung galaxy',
                    'xiaomi', 'redmi', 'oppo',
                    'vivo', 'realme', 'infinix',
                    'ponsel', 'poco', 'google pixel',
                ],

                'Laptop' => [
                    'laptop', 'notebook', 'macbook',
                    'chromebook', 'vivobook',
                    'thinkpad', 'ideapad',
                ],

                'Tablet' => [
                    'tablet', 'ipad', 'galaxy tab',
                    'tab samsung',
                ],

                'Komputer' => [
                    'komputer', 'desktop pc',
                    'pc rakitan', 'personal computer',
                    'monitor pc', 'cpu komputer',
                ],

                'Aksesori Elektronik' => [
                    'charger', 'headset', 'earphone',
                    'headphone', 'mouse', 'keyboard',
                    'powerbank', 'kabel data',
                    'speaker', 'webcam', 'flashdisk',
                    'adaptor', 'usb hub', 'smartwatch',
                    'controller game',
                ],
            ],

            // =========================
            // KENDARAAN
            // =========================
            'Kendaraan' => [
                'Mobil' => [
                    'mobil', 'avanza', 'brio',
                    'fortuner', 'civic', 'innova',
                    'pajero', 'sedan', 'suv',
                    'mpv', 'pickup',
                ],

                'Motor' => [
                    'motor', 'scoopy', 'vario',
                    'beat', 'nmax', 'aerox',
                    'vespa', 'matic', 'motor sport',
                    'supra x', 'suzuki satria',
                ],

                'Sepeda' => [
                    'sepeda', 'bmx', 'mtb',
                    'mountain bike', 'road bike',
                    'sepeda lipat', 'sepeda gunung',
                ],
            ],

            // =========================
            // BUKU
            // =========================
            'Buku' => [
                'Novel' => [
                    'novel', 'fiksi', 'romance',
                    'thriller', 'fantasi',
                    'novel sejarah',
                ],

                'Komik' => [
                    'komik', 'manga', 'manhwa',
                    'comic', 'graphic novel',
                ],

                'Buku Pelajaran' => [
                    'buku pelajaran', 'buku sekolah',
                    'buku kuliah', 'modul pelajaran',
                    'lks', 'buku matematika',
                    'buku bahasa',
                ],

                'Buku Pengetahuan' => [
                    'buku pengetahuan', 'ensiklopedia',
                    'referensi', 'kamus',
                    'buku sejarah', 'buku psikologi',
                    'buku bisnis',
                ],
            ],

            // =========================
            // PERALATAN OLAHRAGA
            // =========================
            'Peralatan Olahraga' => [
                'Badminton' => [
                    'badminton', 'raket',
                    'shuttlecock', 'kok',
                    'bulu tangkis',
                ],

                'Sepak Bola' => [
                    'sepak bola', 'bola sepak',
                    'jersey bola', 'sepatu bola',
                    'futsal', 'bola futsal',
                ],

                'Basket' => [
                    'basket', 'bola basket',
                    'jersey basket', 'ring basket',
                ],

                'Fitness' => [
                    'fitness', 'dumbbell',
                    'barbel', 'treadmill',
                    'gym', 'matras olahraga',
                    'resistance band',
                ],

                'Peralatan Olahraga Lainnya' => [
                    'renang', 'voli', 'yoga',
                    'tenis', 'golf',
                ],
            ],
        ];

        // Kategori tidak ditemukan.
        if (!isset($aturan[$category])) {
            return 'Lainnya';
        }

        // Nama barang diberi bobot lebih tinggi.
        $teksNama = $this->normalisasiTeks($nama);
        $teksDeskripsi = $this->normalisasiTeks($deskripsi);

        $skorTertinggi = 0;
        $hasil = 'Lainnya';

        foreach ($aturan[$category] as $subkategori => $keywords) {

            $skor = 0;

            foreach ($keywords as $keyword) {

                $keyword = $this->normalisasiTeks($keyword);

                $pola = ' ' . $keyword . ' ';

                // Nama barang: bobot 3.
                $jumlahNama = substr_count(
                    ' ' . $teksNama . ' ',
                    $pola
                );

                $skor += $jumlahNama * 3;

                // Deskripsi: bobot 1.
                $jumlahDeskripsi = substr_count(
                    ' ' . $teksDeskripsi . ' ',
                    $pola
                );

                $skor += $jumlahDeskripsi;

                // Bonus kecil untuk frasa yang lebih spesifik.
                if ($jumlahNama > 0 || $jumlahDeskripsi > 0) {
                    $skor += strlen($keyword) / 1000;
                }
            }

            // Ambil subkategori dengan skor tertinggi.
            if ($skor > $skorTertinggi) {
                $skorTertinggi = $skor;
                $hasil = $subkategori;
            }
        }

        return $hasil;
    }

    // NORMALISASI TEKS
    private function normalisasiTeks(string $teks): string
    {
        $teks = mb_strtolower($teks, 'UTF-8');

        $teks = preg_replace(
            '/[^\p{L}\p{N}]+/u',
            ' ',
            $teks
        );

        return trim($teks);
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDASI FORM
    |--------------------------------------------------------------------------
    */

    private function validasi(Request $request): array
    {
        return $request->validate([
            'category' => [
                'required',
                'string',
                Rule::exists('categories', 'name'),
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

    /*
    |--------------------------------------------------------------------------
    | MAPPING INPUT KE DATABASE
    |--------------------------------------------------------------------------
    */

    private function mapData(array $validated): array
    {
        $categoryId = Category::query()
            ->where('name', $validated['category'])
            ->value('id');

        $subcategory = $this->tentukanSubkategori(
            $validated['category'],
            $validated['nama'],
            $validated['deskripsi']
        );

        return [
            'category_id' => $categoryId,
            'category' => $validated['category'],
            'subcategory' => $subcategory,
            'name' => $validated['nama'],
            'description' => $validated['deskripsi'],
            'condition' => $validated['kondisi'],
            'price' => $validated['harga'],
        ];
    }
    /*
    |--------------------------------------------------------------------------
    | KEAMANAN KEPEMILIKAN BARANG
    |--------------------------------------------------------------------------
    */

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