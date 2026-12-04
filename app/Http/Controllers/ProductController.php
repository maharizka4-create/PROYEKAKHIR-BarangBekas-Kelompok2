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
use Throwable;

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
        
        $categories = Category::query()
        ->orderBy('name')
            ->get();

        $product = new Product();
        return view(
            'penjual.products.create',
            compact('product', 'categories')
        );
    }

    // SIMPAN BARANG
    public function store(Request $request): RedirectResponse
    {
        // Saat tambah barang, foto wajib diunggah.
        $validated = $this->validasi($request, true);

        $data = $this->mapData($validated);

        $data['user_id'] = $request->user()->id;

        // Nilai internal untuk kompatibilitas database lama.
        $data['stock'] = 1;

        // Barang baru menunggu persetujuan Admin 1.
        $data['status'] = Product::MENUNGGU;

        // Upload foto ke Supabase Storage.
        $pathFoto = null;

        if ($request->hasFile('foto')) {
            $pathFoto = Storage::disk('supabase')
                ->putFile('products', $request->file('foto'));

            $data['image'] = $pathFoto;
        }

        try {
            Product::create($data);
        } catch (Throwable $e) {
            // Hindari foto yatim di storage jika simpan database gagal.
            if ($pathFoto) {
                Storage::disk('supabase')->delete($pathFoto);
            }

            throw $e;
        }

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

        // Saat edit, foto boleh dikosongkan (tetap pakai foto lama).
        $validated = $this->validasi($request, false);

        $data = $this->mapData($validated);

        $fotoLama = $product->image;
        $pathFotoBaru = null;

        if ($request->hasFile('foto')) {
            $pathFotoBaru = Storage::disk('supabase')
                ->putFile('products', $request->file('foto'));

            $data['image'] = $pathFotoBaru;
        }

        // Barang yang diedit diperiksa ulang Admin 1.
        $data['status'] = Product::MENUNGGU;
        $data['alasan_penolakan'] = null;

        try {
            // Stok tidak diubah saat update.
            $product->update($data);
        } catch (Throwable $e) {
            if ($pathFotoBaru) {
                Storage::disk('supabase')->delete($pathFotoBaru);
            }

            throw $e;
        }

        // Hapus foto lama setelah foto baru berhasil diunggah.
        if (
            $pathFotoBaru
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

    private function validasi(
        Request $request,
        bool $fotoWajib = false
    ): array {
        // Rapikan input sebelum divalidasi.
        $request->merge([
            'nama' => is_string($request->input('nama'))
                ? trim(preg_replace('/\s+/u', ' ', $request->input('nama')))
                : $request->input('nama'),

            'deskripsi' => is_string($request->input('deskripsi'))
                ? trim($request->input('deskripsi'))
                : $request->input('deskripsi'),

            // Hilangkan "Rp" dan spasi, misalnya "Rp 150000" menjadi "150000".
            'harga' => is_string($request->input('harga'))
                ? preg_replace('/^rp\s*|\s+/i', '', $request->input('harga'))
                : $request->input('harga'),
        ]);

        return $request->validate(
            [
                'category' => [
                    'required',
                    'string',
                    'max:100',
                    Rule::exists('categories', 'name'),
                ],

                'nama' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                ],

                'deskripsi' => [
                    'required',
                    'string',
                    'min:10',
                    'max:2000',
                ],

                'kondisi' => [
                    'required',
                    'string',
                    Rule::in(['seperti_baru', 'baik', 'cukup']),
                ],

                'harga' => [
                    'required',
                    'integer',
                    'min:1000',
                    'max:1000000000',
                ],

                'foto' => [
                    $fotoWajib ? 'required' : 'nullable',
                    'file',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ],
            $this->pesanValidasi(),
            $this->namaAtribut()
        );
    }

    // PESAN ERROR BAHASA INDONESIA
    private function pesanValidasi(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat tanpa titik, koma, atau simbol.',

            'category.exists' => 'Kategori barang yang dipilih tidak valid.',

            'nama.min' => 'Nama barang minimal :min karakter.',
            'nama.max' => 'Nama barang maksimal :max karakter.',

            'deskripsi.min' => 'Deskripsi barang minimal :min karakter.',
            'deskripsi.max' => 'Deskripsi barang maksimal :max karakter.',

            'kondisi.in' => 'Kondisi barang yang dipilih tidak valid.',

            'harga.min' => 'Harga minimal Rp 1.000.',
            'harga.max' => 'Harga maksimal Rp 1.000.000.000.',

            'foto.required' => 'Foto barang wajib diunggah.',
            'foto.file' => 'Foto barang gagal diunggah, silakan coba lagi.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ];
    }

    // NAMA ATRIBUT UNTUK PESAN ERROR
    private function namaAtribut(): array
    {
        return [
            'category' => 'Kategori barang',
            'nama' => 'Nama barang',
            'deskripsi' => 'Deskripsi barang',
            'kondisi' => 'Kondisi barang',
            'harga' => 'Harga barang',
            'foto' => 'Foto barang',
        ];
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
            'price' => (int) $validated['harga'],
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