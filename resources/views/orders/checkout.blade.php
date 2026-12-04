
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">
                Checkout Produk
            </h2>
            <p class="text-sm text-blue-100 mt-1">
                Selesaikan pembelian barang pilihanmu di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <style>
        .checkout-page {
            background: #f4f7fb;
            min-height: 100vh;
            padding: 40px 20px 65px;
            color: #1e293b;
        }

        .checkout-container {
            max-width: 1180px;
            margin: 0 auto;
        }

        .checkout-heading {
            margin-bottom: 28px;
        }

        .checkout-heading h1 {
            font-size: 28px;
            font-weight: 800;
            color: #172554;
        }

        .checkout-heading p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, .85fr);
            gap: 25px;
            align-items: start;
        }

        .checkout-left {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        .checkout-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .checkout-card-header {
            padding: 19px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .checkout-card-header h3 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        .checkout-card-body {
            padding: 24px;
        }

        .checkout-product {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .checkout-product-image {
            width: 145px;
            height: 135px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #eff6ff;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }

        .checkout-product-name {
            font-size: 19px;
            font-weight: 800;
            color: #1e293b;
        }

        .checkout-product-info {
            font-size: 13px;
            color: #64748b;
            margin-top: 7px;
        }

        .checkout-product-price {
            font-size: 21px;
            font-weight: 800;
            color: #2563eb;
            margin-top: 13px;
        }

        .checkout-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 9px;
        }

        .checkout-input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 13px 15px;
            color: #1e293b;
            background: white;
            font-size: 14px;
            outline: none;
        }

        .checkout-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .checkout-help {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
        }

        .checkout-payment-option {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 17px;
            cursor: pointer;
            transition: .2s;
            margin-bottom: 13px;
        }

        .checkout-payment-option:last-child {
            margin-bottom: 0;
        }

        .checkout-payment-option:hover {
            background: #f8fbff;
            border-color: #93c5fd;
        }

        .checkout-payment-option:has(input:checked) {
            background: #eff6ff;
            border-color: #3b82f6;
        }

        .checkout-payment-option input {
            margin-top: 4px;
            accent-color: #2563eb;
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .checkout-payment-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .checkout-payment-description {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.7;
        }

        .checkout-payment-tag {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            color: #1d4ed8;
            background: #dbeafe;
            padding: 4px 9px;
            border-radius: 20px;
            margin-bottom: 7px;
        }

        .checkout-summary {
            position: sticky;
            top: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 13px;
            margin-bottom: 19px;
            color: #64748b;
        }

        .summary-row strong {
            color: #334155;
            text-align: right;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .summary-total span {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        .summary-total strong {
            font-size: 23px;
            font-weight: 800;
            color: #2563eb;
            text-align: right;
        }

        .checkout-notice {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 15px;
            font-size: 12px;
            color: #1e40af;
            line-height: 1.7;
            margin-top: 23px;
        }

        .checkout-submit {
            display: block;
            width: 100%;
            background: #2563eb;
            color: #fff !important;
            border: none;
            border-radius: 11px;
            padding: 16px 20px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 23px;
            transition: .2s;
            text-align: center;
        }

        .checkout-submit:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .checkout-back {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
        }

        .checkout-back:hover {
            color: #2563eb;
        }

        .checkout-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .checkout-summary {
                position: static;
            }
        }

        @media (max-width: 550px) {
            .checkout-page {
                padding: 25px 14px 45px;
            }

            .checkout-heading h1 {
                font-size: 23px;
            }

            .checkout-card-body {
                padding: 18px;
            }

            .checkout-product {
                align-items: flex-start;
                gap: 13px;
            }

            .checkout-product-image {
                width: 105px;
                height: 110px;
            }

            .checkout-product-name {
                font-size: 16px;
            }

            .checkout-product-price {
                font-size: 17px;
            }

            .summary-total strong {
                font-size: 19px;
            }
        }
    </style>

    <div class="checkout-page">
        <div class="checkout-container">

            <div class="checkout-heading">
                <h1>Selesaikan Pesanan</h1>
                <p>Periksa produk dan lengkapi informasi pengiriman.</p>
            </div>

            @if ($errors->any())
                <div class="checkout-error">
                    <strong>Periksa kembali data pesananmu:</strong>

                    @foreach ($errors->all() as $error)
                        <p class="mt-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ route('user.checkout.store', $product) }}"
                method="POST">

                @csrf

                <div class="checkout-grid">

                    <div class="checkout-left">

                        {{-- DETAIL PRODUK --}}
                        <section class="checkout-card">
                            <div class="checkout-card-header">
                                <h3>Produk yang Dibeli</h3>
                            </div>

                            <div class="checkout-card-body">
                                <div class="checkout-product">

                                    @if ($product->imageUrl())
                                        <img
                                            src="{{ $product->imageUrl() }}"
                                            alt="{{ $product->name }}"
                                            class="checkout-product-image"
                                            onerror="this.style.display='none';">
                                    @else
                                        <div class="checkout-product-image flex items-center justify-center text-4xl">
                                            📦
                                        </div>
                                    @endif

                                    <div>
                                        <h4 class="checkout-product-name">
                                            {{ $product->name }}
                                        </h4>

                                        <p class="checkout-product-info">
                                            Kondisi: {{ $product->condition }}
                                        </p>

                                        <p class="checkout-product-info">
                                            Stok tersedia: {{ $product->stock }} barang
                                        </p>

                                        <p class="checkout-product-price">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </section>

                        {{-- JUMLAH PEMBELIAN --}}
                        <section class="checkout-card">
                            <div class="checkout-card-body">

                                <h3 class="text-lg font-bold mb-5">
                                    Jumlah Pembelian
                                </h3>

                                <label for="jumlah" class="checkout-label">
                                    Jumlah Barang
                                </label>

                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    value="{{ old('jumlah', 1) }}"
                                    required
                                    class="checkout-input">

                                <p class="checkout-help">
                                    Maksimal pembelian {{ $product->stock }} barang.
                                </p>

                            </div>
                        </section>

                        {{-- ALAMAT PENGIRIMAN --}}
                        <section class="checkout-card">
                            <div class="checkout-card-body">

                                <h3 class="text-lg font-bold mb-5">
                                    Alamat Pengiriman
                                </h3>

                                <label for="alamat_pengiriman" class="checkout-label">
                                    Alamat Lengkap
                                </label>

                                <textarea
                                    name="alamat_pengiriman"
                                    id="alamat_pengiriman"
                                    rows="5"
                                    maxlength="2000"
                                    required
                                    placeholder="Masukkan nama jalan, nomor rumah, desa, kecamatan, kabupaten, dan kode pos..."
                                    class="checkout-input">{{ old('alamat_pengiriman') }}</textarea>

                            </div>
                        </section>

                        {{-- METODE PEMBAYARAN --}}
                        <section class="checkout-card">
                            <div class="checkout-card-body">

                                <h3 class="text-lg font-bold mb-5">
                                    Metode Pembayaran
                                </h3>

                                <label class="checkout-payment-option">

                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="qris"
                                        required
                                        {{ old('metode_pembayaran', 'qris') === 'qris' ? 'checked' : '' }}>

                                    <div>
                                        <span class="checkout-payment-tag">
                                            PEMBAYARAN DIGITAL
                                        </span>

                                        <p class="checkout-payment-title">
                                            QRIS
                                        </p>

                                        <p class="checkout-payment-description">
                                            Bayar menggunakan aplikasi mobile banking
                                            atau dompet digital yang mendukung QRIS.
                                            Setelah pesanan dibuat, kamu dapat melihat
                                            instruksi pembayaran dan mengunggah bukti
                                            pembayaran melalui halaman riwayat pesanan.
                                        </p>
                                    </div>

                                </label>

                                <label class="checkout-payment-option">

                                    <input
                                        type="radio"
                                        name="metode_pembayaran"
                                        value="cod"
                                        required
                                        {{ old('metode_pembayaran') === 'cod' ? 'checked' : '' }}>

                                    <div>
                                        <p class="checkout-payment-title">
                                            Cash on Delivery (COD)
                                        </p>

                                        <p class="checkout-payment-description">
                                            Pembayaran dilakukan ketika barang
                                            diterima oleh pembeli.
                                        </p>
                                    </div>

                                </label>

                            </div>
                        </section>

                    </div>

                    {{-- RINGKASAN PESANAN --}}
                    <aside class="checkout-summary">

                        <section class="checkout-card">
                            <div class="checkout-card-body">

                                <h3 class="text-lg font-bold mb-6">
                                    Ringkasan Pesanan
                                </h3>

                                <div class="summary-row">
                                    <span>Harga Satuan</span>

                                    <strong>
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="summary-row">
                                    <span>Jumlah Barang</span>

                                    <strong id="jumlahRingkasan">
                                        {{ old('jumlah', 1) }}
                                    </strong>
                                </div>

                                <div class="summary-total">
                                    <span>Total Harga</span>

                                    <strong id="totalHarga">
                                        Rp{{ number_format($product->price * old('jumlah', 1), 0, ',', '.') }}
                                    </strong>
                                </div>

                                <div class="checkout-notice">
                                    Pastikan jumlah barang, alamat pengiriman,
                                    dan metode pembayaran sudah benar sebelum
                                    membuat pesanan.
                                </div>

                                <button type="submit" class="checkout-submit">
                                    Buat Pesanan Sekarang
                                </button>

                                <a
                                    href="{{ route('catalog.show', $product) }}"
                                    class="checkout-back">
                                    ← Kembali ke Detail Produk
                                </a>

                            </div>
                        </section>

                    </aside>

                </div>
            </form>
        </div>
    </div>

    {{-- PERHITUNGAN TOTAL OTOMATIS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const jumlahInput = document.getElementById('jumlah');
            const jumlahRingkasan = document.getElementById('jumlahRingkasan');
            const totalHarga = document.getElementById('totalHarga');

            const hargaSatuan = {{ (float) $product->price }};
            const stok = {{ (int) $product->stock }};

            function formatRupiah(angka) {
                return 'Rp' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(angka);
            }

            function updateTotal() {
                let jumlah = parseInt(jumlahInput.value) || 1;

                if (jumlah < 1) jumlah = 1;
                if (jumlah > stok) jumlah = stok;

                jumlahInput.value = jumlah;
                jumlahRingkasan.textContent = jumlah;

                totalHarga.textContent = formatRupiah(
                    hargaSatuan * jumlah
                );
            }

            jumlahInput.addEventListener('input', updateTotal);

            updateTotal();
        });
    </script>

</x-app-layout>
