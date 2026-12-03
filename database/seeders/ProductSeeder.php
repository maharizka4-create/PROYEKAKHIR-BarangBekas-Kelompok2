<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $penjual = User::where('email', 'penjual@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();

        if (! $penjual || ! $admin) {
            $this->command->warn('Akun penjual/admin belum ada. Jalankan UserSeeder dulu.');
            return;
        }

        $kendaraan = Category::firstOrCreate(['name' => 'Kendaraan'], ['description' => 'Mobil, motor, dan kendaraan lainnya']);
        $olahraga = Category::firstOrCreate(['name' => 'Peralatan Olahraga'], ['description' => 'Perlengkapan olahraga pilihan']);
        $pakaian = Category::firstOrCreate(['name' => 'Pakaian'], ['description' => 'Pakaian dan fashion bekas']);
        $elektronik = Category::firstOrCreate(['name' => 'Elektronik'], ['description' => 'Gadget dan perangkat elektronik']);
        $fashion = Category::firstOrCreate(['name' => 'Fashion'], ['description' => 'Pakaian, sepatu, tas']);
        $buku = Category::firstOrCreate(['name' => 'Buku'], ['description' => 'Buku dan alat tulis']);

        $data = [
            // Kendaraan
            ['Honda Beat 2019 Mulus', $kendaraan, 11500000, 1, 'baik', Product::DISETUJUI, 'Surat lengkap, pajak hidup, pemakaian harian terawat.', 'images/products/honda-beat.svg'],
            ['Sepeda Lipat Polygon Urbano', $kendaraan, 2200000, 1, 'seperti_baru', Product::DISETUJUI, 'Jarang dipakai, lipatan normal dan ban masih tebal.', 'images/products/sepeda-lipat.svg'],
            ['Helm Full Face KYT NX Race', $kendaraan, 850000, 1, 'baik', Product::MENUNGGU, 'Busa bersih, visor bening, minus pemakaian ringan.', 'images/products/helm-kyt.svg'],

            // Peralatan Olahraga
            ['Raket Badminton Yonex Astrox', $olahraga, 650000, 2, 'seperti_baru', Product::DISETUJUI, 'Senar baru terpasang, grip nyaman, tanpa retak.', 'images/products/raket-yonex.svg'],
            ['Sepatu Lari Nike Pegasus 39', $olahraga, 780000, 1, 'baik', Product::DISETUJUI, 'Ukuran 42, sol masih tebal dan empuk.', 'images/products/sepatu-lari.svg'],
            ['Matras Yoga Tebal 8mm', $olahraga, 120000, 3, 'seperti_baru', Product::MENUNGGU, 'Sudah termasuk tas matras, bersih dan tidak licin.', 'images/products/matras-yoga.svg'],

            // Pakaian
            ['Kemeja Flanel Uniqlo Size L', $pakaian, 135000, 2, 'seperti_baru', Product::DISETUJUI, 'Bahan lembut, warna masih cerah, bebas noda.', 'images/products/kemeja-flanel.svg'],
            ['Hoodie Oversize Preloved', $pakaian, 160000, 2, 'baik', Product::DISETUJUI, 'Fleece tebal dan hangat, sablon masih utuh.', 'images/products/hoodie-oversize.svg'],

            // Elektronik
            ['Kamera Mirrorless Bekas', $elektronik, 3500000, 1, 'baik', Product::DISETUJUI, 'Lensa kit normal, shutter count rendah, lengkap baterai & charger.', 'images/products/kamera-mirrorless.svg'],
            ['Laptop ThinkPad X280 Core i5', $elektronik, 3800000, 1, 'baik', Product::DISETUJUI, 'RAM 8GB, SSD 256GB, baterai awet, siap kerja.', 'images/products/laptop-thinkpad.svg'],
            ['Keyboard Mechanical Keychron K2', $elektronik, 650000, 1, 'seperti_baru', Product::DISETUJUI, 'Switch brown, wireless lancar, lengkap dus dan kabel.', 'images/products/keyboard-mechanical.svg'],
            ['Headphone Bluetooth', $elektronik, 150000, 2, 'baik', Product::MENUNGGU, 'Suara jernih, baterai tahan lama.', 'images/products/headphone-bluetooth.svg'],

            // Fashion
            ['Jam Tangan Casio G-Shock Bekas', $fashion, 750000, 1, 'baik', Product::DISETUJUI, 'Original, semua fitur alarm & stopwatch berfungsi normal.', 'images/products/jam-gshock.svg'],
            ['Jaket Denim Vintage', $fashion, 180000, 1, 'seperti_baru', Product::MENUNGGU, 'Barang bekas layak pakai, kondisi sesuai deskripsi.', 'images/products/jaket-denim.svg'],
            ['Sepatu Sneakers Putih', $fashion, 250000, 1, 'baik', Product::MENUNGGU, 'Barang bekas layak pakai, kondisi sesuai deskripsi.', 'images/products/sepatu-sneakers.svg'],
            ['Tas Ransel Rusak', $fashion, 20000, 1, 'cukup', Product::DITOLAK, 'Barang bekas layak pakai, kondisi sesuai deskripsi.', 'images/products/tas-ransel.svg'],

            // Buku
            ['Buku Atomic Habits Edisi Indonesia', $buku, 65000, 2, 'seperti_baru', Product::DISETUJUI, 'Original, halaman bersih tanpa coretan.', 'images/products/buku-atomic-habits.svg'],
            ['Paket Novel Bumi Tere Liye', $buku, 140000, 1, 'baik', Product::DISETUJUI, 'Isi 3 buku, sampul rapi dan terawat.', 'images/products/novel-bumi.svg'],
            ['Novel Laskar Pelangi', $buku, 40000, 3, 'cukup', Product::MENUNGGU, 'Barang bekas layak pakai, kondisi sesuai deskripsi.', 'images/products/novel-laskar-pelangi.svg'],
        ];

        foreach ($data as [$nama, $kategori, $harga, $stok, $kondisi, $status, $deskripsi, $gambar]) {
            $product = Product::firstOrCreate(
                ['user_id' => $penjual->id, 'name' => $nama],
                [
                    'category_id' => $kategori->id,
                    'category' => $kategori->name,
                    'description' => $deskripsi,
                    'price' => $harga,
                    'stock' => $stok,
                    'condition' => $kondisi,
                    'image' => $gambar,
                    'status' => $status,
                    'alasan_penolakan' => $status === Product::DITOLAK ? 'Foto dan kondisi barang tidak sesuai.' : null,
                ]
            );

            if (! $product->image) {
                $product->update(['image' => $gambar]);
            }
        }
    }
}
