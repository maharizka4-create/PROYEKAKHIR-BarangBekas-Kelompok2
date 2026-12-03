
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $product->name }} - SEKENOVA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fc;
            color: #172554;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 0 24px;
        }

        header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .navbar {
            min-height: 78px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #123ba5;
        }

        .logo-icon {
            background: #123ba5;
            color: white;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 20px;
            font-weight: 700;
        }

        .logo-text strong {
            display: block;
            font-size: 19px;
            letter-spacing: 2px;
        }

        .logo-text small {
            display: block;
            color: #64748b;
            font-size: 10px;
        }

        nav {
            display: flex;
            gap: 25px;
            align-items: center;
            font-size: 14px;
        }

        nav a:hover {
            color: #2563eb;
        }

        .nav-button {
            background: #123ba5;
            color: white;
            padding: 10px 20px;
            border-radius: 9px;
            font-weight: 600;
            white-space: nowrap;
        }

        .nav-button:hover {
            color: white;
            background: #1d4ed8;
        }

        nav a.nav-active {
            color: #123ba5;
            font-weight: 700;
            border-bottom: 2px solid #123ba5;
            padding-bottom: 4px;
        }

        .breadcrumb {
            padding: 30px 0;
            font-size: 13px;
            color: #64748b;
        }

        .breadcrumb a:hover {
            color: #123ba5;
        }

        .detail-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            background: white;
            padding: 35px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            margin-bottom: 24px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.04);
        }

        .product-image {
            background: #eff6ff;
            min-height: 400px;
            border-radius: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            min-height: 400px;
            object-fit: contain;
        }

        .product-info {
            padding: 15px 5px;
        }

        .category {
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 30px;
            line-height: 1.4;
            margin-bottom: 20px;
            color: #172554;
        }

        .price {
            font-size: 30px;
            font-weight: 700;
            color: #123ba5;
            margin-bottom: 25px;
        }

        .info-list {
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 0;
            margin-bottom: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            color: #64748b;
        }

        .info-value {
            font-weight: 600;
            text-align: right;
            color: #172554;
        }

        .description-title {
            font-size: 17px;
            margin-bottom: 12px;
            color: #172554;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 30px;
        }

        .buy-button,
        .chat-button,
        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 13px 23px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .buy-button {
            background: #123ba5;
            color: white;
        }

        .buy-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .chat-button {
            background: #0f9f9a;
            color: white;
        }

        .chat-button:hover {
            background: #0d8581;
            transform: translateY(-2px);
        }

        .back-button {
            background: #eaf0ff;
            color: #123ba5;
        }

        .back-button:hover {
            background: #dbeafe;
        }

        .owner-message {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        /* KARTU INFORMASI PENJUAL */
        .seller-card {
            background: white;
            padding: 28px 35px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            margin-bottom: 70px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.04);
        }

        .seller-card h3 {
            font-size: 18px;
            margin-bottom: 18px;
            color: #172554;
        }

        .seller-profile {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .seller-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            background: #eff6ff;
            color: #123ba5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
        }

        .seller-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .seller-name {
            font-weight: 700;
            font-size: 16px;
            color: #172554;
        }

        .seller-meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        #map-penjual {
            margin-top: 20px;
            height: 240px;
            width: 100%;
            border-radius: 14px;
            z-index: 0;
        }

        .seller-note {
            margin-top: 8px;
            font-size: 12px;
            color: #64748b;
        }

        footer {
            background: #102b70;
            color: #e2eaff;
            padding: 30px 20px;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .detail-card {
                grid-template-columns: 1fr;
                padding: 20px;
                gap: 20px;
            }

            .seller-card {
                padding: 20px;
            }

            .product-image,
            .product-image img {
                min-height: 280px;
            }

            h1 {
                font-size: 24px;
            }

            .price {
                font-size: 25px;
            }

            .navbar {
                flex-wrap: wrap;
                padding: 15px 0;
                gap: 15px;
            }

            nav {
                gap: 15px;
                font-size: 12px;
                flex-wrap: wrap;
            }

            .action-buttons > a {
                flex: 1 1 100%;
            }
        }
    </style>
</head>

<body>

@php
    $penjual = $product->penjual;
    $lokasi  = $penjual?->approx_location;
@endphp

<header>
    <div class="container navbar">

        <a href="/" class="logo">
            <div class="logo-icon">S</div>

            <div class="logo-text">
                <strong>SEKENOVA</strong>
                <small>Every item deserves a second story</small>
            </div>
        </a>

        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('catalog.index') }}" class="nav-active">Katalog</a>

            @auth
                @if (auth()->user()->hasAnyRole(['user', 'penjual']))
                    <a href="{{ route('user.dashboard') }}">Beli</a>
                    <a href="{{ route('user.jual') }}">Jual</a>
                    <a href="{{ route('profile.edit') }}" class="nav-button">Profil</a>
                @else
                    <a href="{{ route('dashboard') }}" class="nav-button">Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}" class="nav-button">Daftar</a>
            @endauth
        </nav>

    </div>
</header>

<main class="container">

    <div class="breadcrumb">
        <a href="/">Beranda</a>
        /
        <a href="{{ route('catalog.index') }}">Katalog</a>
        /
        <span>{{ $product->name }}</span>
    </div>

    <section class="detail-card">

        <div class="product-image">

            @if ($product->imageUrl())
                <img
                    src="{{ $product->imageUrl() }}"
                    alt="{{ $product->name }}"
                    onerror="this.style.display='none'; this.parentElement.innerHTML='<span>Foto belum tersedia</span>';"
                >
            @else
                <span>Foto belum tersedia</span>
            @endif

        </div>

        <div class="product-info">

            <div class="category">
                {{ $product->category }}
            </div>

            <h1>{{ $product->name }}</h1>

            <div class="price">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <div class="info-list">

                <div class="info-row">
                    <span class="info-label">Kondisi Barang</span>

                    <span class="info-value">
                        {{ match($product->condition) {
                            'seperti_baru' => 'Seperti Baru',
                            'baik' => 'Baik',
                            'cukup' => 'Cukup',
                            default => $product->condition
                        } }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Stok Tersedia</span>

                    <span class="info-value">
                        {{ $product->stock }} unit
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status Produk</span>

                    <span class="info-value">
                        {{ $product->status === 'approved' && $product->stock > 0
                            ? 'Tersedia'
                            : 'Tidak Tersedia' }}
                    </span>
                </div>

            </div>

            <h3 class="description-title">
                Deskripsi Barang
            </h3>

            <p class="description">
                {{ $product->description }}
            </p>

            <div class="action-buttons">

                @auth

                    @if (auth()->user()->hasAnyRole(['user', 'penjual']))

                        @if ((int) auth()->id() !== (int) $product->user_id)

                            @if ($product->status === 'approved' && $product->stock > 0)
                                <a href="{{ route('user.checkout', $product) }}"
                                   class="buy-button">
                                    🛒 Beli Sekarang
                                </a>
                            @endif

                            <a href="{{ route('user.chat.start', $product) }}"
                               class="chat-button">
                                💬 Chat Penjual
                            </a>

                        @else

                            <p class="owner-message">
                                Ini adalah produk milikmu sendiri.
                            </p>

                        @endif

                    @endif

                @else

                    <a href="{{ route('login') }}"
                       class="buy-button">
                        🛒 Masuk untuk Membeli
                    </a>

                    <a href="{{ route('login') }}"
                       class="chat-button">
                        💬 Masuk untuk Chat
                    </a>

                @endauth

                <a href="{{ route('catalog.index') }}"
                   class="back-button">
                    ← Kembali ke Katalog
                </a>

            </div>

        </div>

    </section>

    {{-- INFORMASI PENJUAL --}}
    <section class="seller-card">
        <h3>Informasi penjual</h3>

        @if ($penjual)
            <div class="seller-profile">
                <div class="seller-avatar">
                    @if ($penjual->profile_photo_url)
                        <img src="{{ $penjual->profile_photo_url }}" alt="{{ $penjual->name }}">
                    @else
                        {{ strtoupper(substr($penjual->name, 0, 1)) }}
                    @endif
                </div>

                <div>
                    <div class="seller-name">{{ $penjual->name }}</div>
                    <div class="seller-meta">
                        Bergabung sejak {{ $penjual->created_at?->translatedFormat('F Y') ?? '-' }}
                    </div>
                </div>
            </div>

            @if ($lokasi)
                <div id="map-penjual"></div>
                <p class="seller-note">Perkiraan lokasi penjual</p>
            @else
                <p class="seller-note" style="margin-top:16px;">Penjual belum mengisi lokasi.</p>
            @endif
        @else
            <p class="seller-note">Data penjual tidak ditemukan.</p>
        @endif
    </section>

</main>

<footer>
    © {{ date('Y') }} SEKENOVA. Every item deserves a second story.
</footer>

@if (!empty($lokasi))
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const pos = [{{ $lokasi['lat'] }}, {{ $lokasi['lng'] }}];

        const map = L.map('map-penjual', {
            zoomControl: false,
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            touchZoom: false
        }).setView(pos, 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.circle(pos, {
            radius: 800,
            color: '#123ba5',
            fillColor: '#60a5fa',
            fillOpacity: 0.25
        }).addTo(map);
    });
    </script>
@endif

</body>
</html>
