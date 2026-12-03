    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Katalog Barang - SEKENOVA</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <style>
            * {
                .page-content,
                .page-content * {
                    box-sizing: border-box;
                    margin: 0;
                    padding: 0;
                }
            }

            body {
                font-family: 'Poppins', sans-serif !important;
                font-size: 16px;
                background: #f1f5ff;
                color: #172554;
            }

            .page-content {
                font-family: 'Poppins', sans-serif;
            }

            .page-content a {
                text-decoration: none;
            }

            /* Samakan font pada seluruh konten katalog tanpa mengubah navbar/sidebar */
            .page-content,
            .page-content * {
                font-family: 'Poppins', sans-serif !important;
            }

            a {
                text-decoration: none;
                color: inherit;
            }

            button, input, select {
                font-family: 'Poppins', sans-serif !important;
            }

            /* KONTEN UTAMA */
            .page-content {
                margin-left: 0;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .topbar {
                height: 75px;
                background: white;
                border-bottom: 1px solid #dbeafe;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 38px;
            }

            .topbar h2 {
                font-size: 17px;
                color: #172554;
            }

            .topbar p {
                font-size: 11px;
                color: #64748b;
                margin-top: 3px;
            }

            .topbar-badge {
                background: #eff6ff;
                color: #1e40af;
                border: 1px solid #dbeafe;
                padding: 9px 15px;
                border-radius: 30px;
                font-size: 11px;
                font-weight: 600;
            }

            .container {
                max-width: 1450px;
                width: 100%;
                margin: auto;
                padding: 0 38px;
            }

            /* HERO */
            .hero {
                padding: 32px 0;
            }

            .hero-box {
                background: linear-gradient(120deg, #102b65, #1e40af, #3478f6);
                border-radius: 22px;
                padding: 42px 45px;
                color: white;
                position: relative;
                overflow: hidden;
            }

            .hero-box::after {
                content: "S";
                position: absolute;
                right: 45px;
                top: -65px;
                font-size: 250px;
                font-weight: 800;
                color: rgba(255,255,255,.07);
            }

            .hero-label {
                display: inline-block;
                background: rgba(255,255,255,.15);
                border: 1px solid rgba(255,255,255,.25);
                border-radius: 30px;
                padding: 8px 16px;
                font-size: 11px;
                font-weight: 600;
                margin-bottom: 18px;
            }

            .hero h1 {
                font-size: 32px;
                font-weight: 800;
                line-height: 1.25;
                max-width: 650px;
                margin-bottom: 12px;
                position: relative;
                z-index: 1;
            }

            .hero-highlight {
                color: #bfdbfe;
            }

            .hero p {
                color: #eff6ff;
                font-size: 13px;
                line-height: 1.8;
                max-width: 620px;
                position: relative;
                z-index: 1;
            }

            /* MAIN */
            main {
                padding-bottom: 60px;
                flex: 1;
            }

            /* FILTER */
            .filter-box {
                background: white;
                padding: 25px;
                border-radius: 17px;
                border: 1px solid #dbeafe;
                margin-bottom: 35px;
                box-shadow: 0 5px 20px rgba(30,64,175,.04);
            }

            .filter-box h2 {
                font-size: 19px;
                font-weight: 700;
                margin-bottom: 7px;
                color: #172554;
            }

            .filter-box > p {
                color: #64748b;
                font-size: 12px;
                margin-bottom: 20px;
            }

            .filter-form {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr auto;
                gap: 12px;
            }

            input, select {
                width: 100%;
                padding: 13px;
                border: 1px solid #dbeafe;
                border-radius: 9px;
                outline: none;
                background: white;
                color: #1e293b;
                font-size: 12px;
            }

            input:focus, select:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37,99,235,.12);
            }

            .btn {
                border: none;
                background: #1e40af;
                color: white;
                border-radius: 9px;
                padding: 13px 21px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: .2s;
            }

            .btn:hover {
                background: #1d4ed8;
            }

            .reset {
                display: inline-block;
                margin-top: 14px;
                color: #2563eb;
                font-size: 11px;
            }

            .reset:hover {
                text-decoration: underline;
            }

            /* JUDUL PRODUK */
            .section-title {
                margin-bottom: 22px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
            }

            .section-title h2 {
                font-size: 22px;
                font-weight: 700;
                color: #172554;
            }

            .section-title p {
                color: #64748b;
                font-size: 12px;
            }

            /* PRODUK */
            .product-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                grid-auto-rows: 430px;
                align-items: stretch;
                gap: 22px;
            }

            .product-card {
                display: grid;
                grid-template-rows: 220px minmax(0, 1fr);
                height: 100%;
                min-width: 0;
                background: white;
                border: 1px solid #dbeafe;
                border-radius: 15px;
                overflow: hidden;
                transition: .25s ease;
            }

            .product-card:hover {
                box-shadow: 0 10px 25px rgba(30,64,175,.12);
                border-color: #93c5fd;
            }

            .product-image {
                position: relative;
                display: flex;
                width: 100%;
                height: 220px;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                background: #f8fbff;
                color: #5576b9;
                font-size: 12px;
            }

            .product-image img {
                display: block;
                width: 100%;
                height: 100%;
                padding: 12px;
                object-fit: contain;
                object-position: center;
                transition: transform .3s;
            }

            .product-card:hover .product-image img {
                transform: scale(1.04);
            }

            .product-image span {
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 12px;
                text-align: center;
            }

            .product-info {
                display: flex;
                flex-direction: column;
                min-width: 0;
                min-height: 0;
                padding: 16px;
            }

            .category {
                color: #2563eb;
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .product-info h3 {
                color: #172554;
                font-size: 15px;
                font-weight: 600;
                margin: 8px 0;
                line-height: 1.5;
                min-height: 42px;
            }

            .condition {
                font-size: 11px;
                color: #64748b;
                margin-bottom: 10px;
            }

            .price {
                color: #1e40af;
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 5px;
            }

            .detail-label {
                display: inline-block;
                margin-top: auto;
                padding-top: 8px;
                color: #2563eb;
                font-size: 11px;
                font-weight: 700;
            }

            .product-card:hover .detail-label {
                color: #1e40af;
            }

            /* KOSONG */
            .empty {
                background: white;
                padding: 65px 20px;
                text-align: center;
                border: 1px dashed #bfdbfe;
                border-radius: 16px;
                color: #64748b;
            }

            .empty h3 {
                color: #172554;
                margin-bottom: 10px;
            }

            .empty p {
                font-size: 12px;
            }

            /* PAGINATION */
            .pagination {
                margin-top: 30px;
                margin-bottom: 45px;
                padding-bottom: 5px;
            }

            .pagination nav {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 5px;
            }

            .pagination nav a,
            .pagination nav span {
                min-width: 38px;
                min-height: 38px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 9px;
                background: #ffffff !important;
                color: #1e40af !important;
                border: 1px solid #dbeafe !important;
                box-shadow: none !important;
            }

            .pagination nav a:hover {
                background: #eff6ff !important;
                color: #173fae !important;
                border-color: #93c5fd !important;
            }

            .pagination nav [aria-current="page"] span {
                background: #173fae !important;
                color: #ffffff !important;
                border-color: #173fae !important;
            }

            .pagination nav [aria-disabled="true"] span {
                background: #f8fafc !important;
                color: #94a3b8 !important;
            }
            
            /* Pagination: samakan dengan tema biru SEKENOVA */
            .pagination nav a,
            .pagination nav span {
                background: #ffffff !important;
                color: #1e40af !important;
                border: 1px solid #dbeafe !important;
                box-shadow: none !important;
            }

            .pagination nav a:hover {
                background: #eff6ff !important;
                color: #173fae !important;
                border-color: #93c5fd !important;
            }

            .pagination nav [aria-current="page"] span {
                background: #173fae !important;
                color: #ffffff !important;
                border-color: #173fae !important;
            }

            .pagination nav [aria-disabled="true"] span {
                background: #f8fafc !important;
                color: #94a3b8 !important;
                border-color: #e2e8f0 !important;
                cursor: not-allowed;
            }

            .pagination nav svg {
                color: currentColor;
            }

            /* FOOTER SEKENOVA */
            .page-content footer {
                background: #102b65;
                color: #dbeafe;
                padding: 45px 0 25px;
                margin-top: auto;
            }

            .page-content .footer-content {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 60px;
                padding-bottom: 35px;
            }

            .page-content .footer-brand {
                flex: 1;
            }

            .page-content .footer-brand h3 {
                letter-spacing: 2px;
                color: white;
                margin-bottom: 14px;
                font-size: 17px;
            }

            .page-content .footer-brand p {
                font-size: 12px;
                line-height: 1.9;
                max-width: 400px;
            }

            .page-content .footer-links {
                min-width: 130px;
            }

            .page-content .footer-links h4 {
                color: white;
                margin-bottom: 16px;
                font-size: 13px;
            }

            .page-content .footer-links a {
                display: block;
                font-size: 12px;
                margin-bottom: 12px;
                transition: color .2s;
            }

            .page-content .footer-links a:hover {
                color: #93c5fd;
            }

            .page-content .copyright {
                border-top: 1px solid rgba(255,255,255,.2);
                padding-top: 22px;
                margin-top: 5px;
                text-align: center;
                font-size: 11px;
                color: #bfdbfe;
            }


            /* RESPONSIVE TABLET */
            @media (max-width: 1100px) {
                .product-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    grid-auto-rows: 390px;
                    gap: 12px;
                }

                .product-card {
                    grid-template-rows: 180px minmax(0, 1fr);
                }

                .product-image {
                    height: 180px;
                }

                .product-info {
                    padding: 12px;
                }

                .product-info h3 {
                    font-size: 12px;
                    min-height: 38px;
                }

                .price {
                    font-size: 14px;
                }

            /* RESPONSIVE HP */
            @media (max-width: 700px) {
                .sidebar {
                    position: relative;
                    width: 100%;
                    height: auto;
                    padding: 15px;
                }

                .brand {
                    padding: 0 5px 14px;
                }

                .menu-label {
                    padding: 15px 5px 9px;
                }

                .sidebar-menu {
                    flex-direction: row;
                    overflow-x: auto;
                    padding-bottom: 5px;
                }

                .sidebar-menu a {
                    flex: 0 0 auto;
                    padding: 10px 12px;
                    font-size: 11px;
                }

                .menu-icon {
                    font-size: 14px;
                }

                .sidebar-bottom {
                    display: none;
                }

                .page-content {
                    margin-left: 0;
                }

                .topbar {
                    height: 60px;
                    padding: 0 18px;
                }

                .topbar h2 {
                    font-size: 14px;
                }

                .topbar-badge {
                    font-size: 9px;
                    padding: 7px 10px;
                }

                .container {
                    padding: 0 17px;
                }

                .hero {
                    padding: 20px 0;
                }

                .hero-box {
                    padding: 30px 23px;
                    border-radius: 16px;
                }

                .hero-box::after {
                    right: -15px;
                    font-size: 150px;
                }

                .hero h1 {
                    font-size: 25px;
                }

                .hero p {
                    font-size: 11px;
                }

                .filter-box {
                    padding: 19px;
                    margin-bottom: 28px;
                }

                .filter-form {
                    grid-template-columns: 1fr;
                }

                .section-title {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .section-title h2 {
                    font-size: 19px;
                }

                .product-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    grid-auto-rows: 370px;
                    gap: 12px;
                }

                .product-card {
                    grid-template-rows: 180px minmax(0, 1fr);
                }

                .product-image {
                    height: 180px;
                }

                .product-info {
                    padding: 12px;
                }

                .product-info h3 {
                    font-size: 12px;
                    min-height: 38px;
                }

                .price {
                    font-size: 14px;
                }

                .footer-content {
                    flex-direction: column;
                    gap: 25px;
                    padding-bottom: 25px;
                }

                .footer-brand p {
                    max-width: 100%;
                }
            }

            @media (max-width: 380px) {
                .product-grid {
                    grid-template-columns: 1fr;
                    grid-auto-rows: 390px;
                }

                .product-card {
                    grid-template-rows: 210px minmax(0, 1fr);
                }

                .product-image {
                    height: 210px;
                }
            }

            /* SUBKATEGORI */
            .subcategory-section {
                margin-top: 22px;
                padding-top: 18px;
                border-top: 1px solid #dbeafe;
            }

            .subcategory-section h3 {
                font-size: 14px;
                font-weight: 700;
                color: #102b65;
                margin-bottom: 13px;
            }

            .subcategory-list {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 9px;
            }

            .subcategory-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 9px 17px;
                border-radius: 999px;
                background: #e8efff;
                color: #17377e;
                font-size: 12px;
                font-weight: 600;
                text-decoration: none;
                border: 1px solid #dbeafe;
                transition: all 0.2s ease;
            }

            .subcategory-btn:hover {
                background: #d5e3ff;
                border-color: #93b4f8;
            }

            .subcategory-btn.active {
                background: #1d4ed8;
                border-color: #1d4ed8;
                color: white;
            }

            @media (max-width: 700px) {
                .subcategory-list {
                    gap: 7px;
                }

                .subcategory-btn {
                    padding: 8px 13px;
                }
            }
        </style>
    </head>

    <body>

        {{-- NAVBAR DAN SIDEBAR GLOBAL SEKENOVA --}}
        @include('layouts.navigation')

        {{-- KONTEN --}}
        <div class="page-content">

                
        {{-- HERO --}}
        <section class="hero">
            <div class="container">
                <div class="hero-box">
                    <span class="hero-label">
                        Marketplace Barang Bekas Berkualitas
                    </span>

                    <h1>
                        Temukan Barang Favorit,
                        <span class="hero-highlight">Mulai Cerita Baru.</span>
                    </h1>

                    <p>
                        Belanja barang bekas berkualitas dengan harga bersahabat.
                        Temukan pakaian, tas, sepatu, dan berbagai kebutuhan
                        lainnya melalui SEKENOVA.
                    </p>
                </div>
            </div>
        </section>

        <main class="container">


        {{-- FILTER --}}
        <section class="filter-box">
            <h2>Cari Barang Impianmu</h2>

            <p>
                Temukan barang sesuai kebutuhan dan keinginanmu.
            </p>

            <form
                method="GET"
                action="{{ route('catalog.index') }}"
                class="filter-form"
            >
                <input
                    type="search"
                    name="search"
                    placeholder="Cari nama barang..."
                    value="{{ $filters['search'] ?? '' }}"
                >

                <select name="category">
                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->name }}"
                            @selected(($filters['category'] ?? '') === $category->name)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="condition">
                    <option value="">Semua Kondisi</option>

                    <option value="seperti_baru"
                        @selected(($filters['condition'] ?? '') === 'seperti_baru')>
                        Seperti Baru
                    </option>

                    <option value="baik"
                        @selected(($filters['condition'] ?? '') === 'baik')>
                        Baik
                    </option>

                    <option value="cukup"
                        @selected(($filters['condition'] ?? '') === 'cukup')>
                        Cukup
                    </option>
                </select>

                <button type="submit" class="btn">
                    Cari Barang
                </button>
            </form>

            {{-- SUBKATEGORI --}}
            @if (!empty($subcategories))
                <div class="subcategory-section">

                    <h3>
                        Subkategori {{ $filters['category'] }}
                    </h3>

                    <div class="subcategory-list">

                        {{-- SEMUA SUBKATEGORI --}}
                        <a
                            href="{{ request()->fullUrlWithQuery(['subcategory' => null]) }}"
                            class="subcategory-btn {{ empty($filters['subcategory']) ? 'active' : '' }}"
                        >
                            Semua
                        </a>

                        {{-- DAFTAR SUBKATEGORI --}}
                        @foreach ($subcategories as $item)
                            <a
                                href="{{ request()->fullUrlWithQuery(['subcategory' => $item]) }}"
                                class="subcategory-btn {{ ($filters['subcategory'] ?? '') === $item ? 'active' : '' }}"
                            >
                                {{ $item }}
                            </a>
                        @endforeach

                    </div>
                </div>
            @endif

            <a href="{{ route('catalog.index') }}" class="reset">
                Hapus semua filter
            </a>
        </section>

            {{-- DAFTAR PRODUK --}}
            <section class="section-title">
                <div>
                    <h2>Koleksi Pilihan</h2>
                    <p>Temukan barang berkualitas pilihanmu.</p>
                </div>

                <p>
                    {{ $products->total() }} barang ditemukan
                </p>
            </section>

            @if ($products->count() > 0)

                <section class="product-grid">

                    @foreach ($products as $product)

                        <a
                            href="{{ route('catalog.show', $product) }}"
                            class="product-card"
                        >

                            <div class="product-image">

                                @if ($product->imageUrl())
                                    @php
                                        $fotoUrl = $product->imageUrl();
                                    @endphp

                                    <img
                                        src="{{ $fotoUrl }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                    >

                                    <span style="display:none;">
                                        Foto tidak dapat dimuat
                                    </span>
                                @else
                                    <span>Foto belum tersedia</span>
                                @endif

                            </div>

                            <div class="product-info">

                                <div class="category">
                                    {{ $product->category }}
                                </div>

                                <h3>
                                    {{ $product->name }}
                                </h3>

                                <p class="condition">
                                    Kondisi:
                                    {{ match($product->condition) {
                                        'seperti_baru' => 'Seperti Baru',
                                        'baik' => 'Baik',
                                        'cukup' => 'Cukup',
                                        default => $product->condition
                                    } }}
                                </p>

                                <p class="price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>

                                <span class="detail-label">
                                    Lihat Detail →
                                </span>

                            </div>

                        </a>

                    @endforeach

                </section>

                {{-- PAGINATION --}}
                <div class="pagination">
                    {{ $products->links() }}
                </div>

            @else

                <div class="empty">
                    <h3>Belum Ada Barang Ditemukan</h3>

                    <p>
                        Coba gunakan kata kunci atau filter lainnya.
                    </p>

                    <a
                        href="{{ route('catalog.index') }}"
                        class="btn"
                        style="display:inline-block;margin-top:20px;"
                    >
                        Lihat Semua Barang
                    </a>
                </div>

            @endif

        </main>

        {{-- FOOTER --}}
        <footer>
            <div class="container">

                <div class="footer-content">

                    <div class="footer-brand">
                        <h3>SEKENOVA</h3>

                        <p>
                            Marketplace barang bekas yang memberikan
                            kesempatan baru bagi setiap barang.
                            Every item deserves a second story.
                        </p>
                    </div>

                    <div class="footer-links">
                        <h4>Navigasi</h4>

                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('catalog.index') }}">Katalog</a>

                        @guest
                            <a href="{{ route('login') }}">Masuk</a>
                            <a href="{{ route('register') }}">Daftar</a>
                        @endguest
                    </div>

                </div>

                <div class="copyright">
                    © {{ date('Y') }} SEKENOVA. Every item deserves a second story.
                </div>

            </div>
        </footer>

    </div>

    </body>
    </html>