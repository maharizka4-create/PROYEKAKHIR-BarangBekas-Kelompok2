<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SEKENOVA - Dashboard</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        .promo-slider::-webkit-scrollbar {
            display: none;
        }

        .promo-slider {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .promo-card {
            flex: 0 0 calc(33.333% - 14px);
        }

        /* =====================================
           HERO SECTION - LANDSCAPE
        ===================================== */

        .hero-box {
            position: relative;
            isolation: isolate;
            background: linear-gradient(
                120deg,
                #102653 0%,
                #123BA5 55%,
                #2563EB 100%
            );
        }

        .hero-layout {
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(320px, .88fr);
            align-items: center;
            gap: clamp(24px, 4vw, 56px);
            min-height: 360px;
        }

        .hero-content {
            position: relative;
            z-index: 4;
            width: 100%;
            min-width: 0;
            max-width: 620px;
        }

        .hero-content h1 {
            max-width: 650px;
        }

        .hero-visual {
            position: relative;
            justify-self: center;
            width: 100%;
            max-width: 420px;
            min-width: 0;
            height: 290px;
            margin: 0;
        }

        /* KEUNGGULAN */

        .hero-benefits {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            column-gap: 34px;
            row-gap: 16px;
            margin-top: 28px;
        }

        .hero-benefits > div {
            flex: 0 0 auto;
            min-width: 105px;
        }

        .hero-benefits p {
            line-height: 1.5;
        }

        /* EFEK CAHAYA */

        .hero-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(45px);
            pointer-events: none;
        }

        .hero-glow-one {
            width: 220px;
            height: 180px;
            background: rgba(147, 197, 253, .25);
            top: 40px;
            left: 40px;
        }

        .hero-glow-two {
            width: 150px;
            height: 130px;
            background: rgba(255, 255, 255, .15);
            right: 10px;
            bottom: 5px;
        }

        /* KARTU ILUSTRASI UTAMA */

        .hero-main-card {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 260px;
            height: 155px;
            border-radius: 25px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.35);
            backdrop-filter: blur(12px);
            box-shadow: 0 25px 50px rgba(0,0,0,.16);
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 15px;
            transform: translate(-50%, -50%) rotate(-3deg);
            z-index: 2;
        }

        .hero-main-icon {
            font-size: 75px;
            line-height: 1;
            filter: drop-shadow(0 12px 12px rgba(0,0,0,.15));
        }

        .hero-main-caption {
            max-width: 100px;
            color: white;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* KARTU KATEGORI KECIL */

        .hero-mini-card {
            position: absolute;
            z-index: 3;
            background: rgba(255,255,255,.96);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 16px;
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 9px;
            box-shadow: 0 15px 35px rgba(4,20,65,.2);
            color: #123BA5;
            white-space: nowrap;
        }

        .hero-mini-card .mini-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #EFF6FF;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .hero-mini-card strong {
            display: block;
            font-size: 11px;
            font-weight: 800;
        }

        .hero-mini-card span {
            display: block;
            font-size: 9px;
            color: #64748B;
            margin-top: 3px;
        }

        .hero-mini-one {
            top: 12px;
            right: 0;
        }

        .hero-mini-two {
            bottom: 12px;
            left: 0;
        }

        .hero-mini-three {
            bottom: 8px;
            right: 0;
        }

        /* STATUS AKUN */

        .hero-status {
            position: absolute;
            top: 24px;
            right: 28px;
            z-index: 20;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 17px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 999px;
            background: rgba(255,255,255,.15);
            backdrop-filter: blur(10px);
            color: white;
            font-size: 11px;
            font-weight: 600;
        }

        .hero-status-dot {
            width: 8px;
            height: 8px;
            background: #4ADE80;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(74,222,128,.7);
        }

        /* TABLET */

        @media (max-width: 900px) {
            .hero-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 18px;
                min-height: 0;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-visual {
                width: min(100%, 420px);
                height: 270px;
                margin: 0 auto;
            }

            .hero-box {
                padding-top: 82px;
            }

            .hero-status {
                top: 18px;
                right: 22px;
            }
        }

        /* MOBILE */

        @media (max-width: 640px) {
            .hero-box {
                padding: 82px 22px 30px;
            }

            .hero-status {
                top: 16px;
                right: 16px;
                padding: 8px 12px;
                font-size: 10px;
            }

            .hero-visual {
                height: 245px;
            }

            .hero-main-card {
                width: 220px;
                height: 135px;
            }

            .hero-main-icon {
                font-size: 62px;
            }

            .hero-mini-card {
                padding: 8px 10px;
                gap: 7px;
            }

            .hero-mini-card .mini-icon {
                width: 32px;
                height: 32px;
                font-size: 19px;
            }

            .hero-mini-two {
                left: 0;
            }

            .hero-mini-three {
                right: 0;
            }

            .hero-benefits {
                column-gap: 22px;
                row-gap: 12px;
            }

            .promo-card {
                flex: 0 0 85%;
            }
        }
    </style>
</head>

<body class="font-sans antialiased bg-blue-50 text-blue-950">

    @php
        $promotedProducts = $promotedProducts ?? collect();
        $latestProducts = $latestProducts ?? collect();

        $categories = [
            [
                'name' => 'Kendaraan',
                'icon' => '🚗',
                'description' => 'Mobil, motor, dan kendaraan lainnya'
            ],
            [
                'name' => 'Peralatan Olahraga',
                'icon' => '🏸',
                'description' => 'Perlengkapan olahraga pilihan'
            ],
            [
                'name' => 'Pakaian',
                'icon' => '👕',
                'description' => 'Pakaian dan fashion bekas'
            ],
            [
                'name' => 'Elektronik',
                'icon' => '💻',
                'description' => 'Gadget dan perangkat elektronik'
            ],
        ];

        $getImageUrl = function ($image) {
            if (!$image) {
                return null;
            }

            return filter_var($image, FILTER_VALIDATE_URL)
                ? $image
                : \Illuminate\Support\Facades\Storage::disk('supabase')->url($image);
        };
    @endphp

    {{-- NAVBAR --}}

    <header class="sticky top-0 z-50 bg-white border-b border-blue-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-xl"
                     style="background-color:#123BA5;color:#ffffff;">
                    S
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-widest text-blue-900">
                        SEKENOVA
                    </h1>
                    <p class="text-xs text-blue-600">
                        Every item deserves a second story
                    </p>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}" class="font-semibold text-blue-900 hover:text-blue-600">
                    Beranda
                </a>

                <a href="{{ route('catalog.index') }}" class="font-semibold text-blue-700 hover:text-blue-900">
                    Katalog
                </a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl text-white font-semibold transition"
                       style="background-color:#123BA5;">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-block px-5 py-2.5 rounded-xl text-blue-900 font-semibold hover:bg-blue-100 transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl text-white font-semibold transition"
                       style="background-color:#123BA5;">
                        Daftar
                    </a>
                @endauth
            </div>

        </div>
    </header>

    <main>

        {{-- HERO SECTION --}}

        <section class="max-w-7xl mx-auto px-6 pt-10 pb-12">

            <div class="hero-box relative overflow-hidden rounded-3xl px-7 py-8 md:px-11 md:py-10">

                <div class="absolute -top-20 -right-16 w-80 h-80 rounded-full bg-blue-300/20 blur-3xl"></div>
                <div class="absolute -bottom-24 right-40 w-72 h-72 rounded-full bg-blue-200/20 blur-3xl"></div>

                <div class="hero-status">
                    <span class="hero-status-dot"></span>
                    Status akun: Aktif
                </div>

                <div class="hero-layout">

                    {{-- BAGIAN KIRI: TEKS --}}

                    <div class="hero-content w-full">

                        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight text-white">
                            <span class="block mb-2">
                                Halo, {{ $user->name ?? 'Pengguna' }}! 👋
                            </span>

                            <span class="block">
                                Temukan Barang Favorit,<br>
                                <span class="text-blue-200">Mulai Cerita Baru.</span>
                            </span>
                        </h1>

                        <p class="mt-4 text-base md:text-lg leading-relaxed text-white/85">
                            Belanja barang bekas berkualitas dengan harga bersahabat.
                            Temukan berbagai kebutuhan melalui SEKENOVA.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('catalog.index') }}"
                               class="px-6 py-3 rounded-xl font-bold transition shadow-lg"
                               style="background-color:#ffffff;color:#123BA5;">
                                Jelajahi Katalog
                            </a>

                            @guest
                                <a href="{{ route('register') }}"
                                   class="px-6 py-3 rounded-xl border border-white/50 text-white font-bold hover:bg-white/10 transition">
                                    Mulai Bergabung
                                </a>
                            @endguest
                        </div>

                        <div class="hero-benefits mt-8 flex flex-wrap text-white/90">

                            <div>
                                <p class="text-xl font-extrabold">Hemat</p>
                                <p class="text-sm text-white/70">Harga bersahabat</p>
                            </div>

                            <div>
                                <p class="text-xl font-extrabold">Pilihan</p>
                                <p class="text-sm text-white/70">Beragam kategori</p>
                            </div>

                            <div>
                                <p class="text-xl font-extrabold">Terpercaya</p>
                                <p class="text-sm text-white/70">Melalui pemeriksaan Admin</p>
                            </div>

                        </div>

                    </div>

                    {{-- BAGIAN KANAN: ILUSTRASI --}}

                    <div class="hero-visual">

                        <div class="hero-glow hero-glow-one"></div>
                        <div class="hero-glow hero-glow-two"></div>

                        <div class="hero-main-card">
                            <div class="hero-main-icon">🛍️</div>
                            <div class="hero-main-caption">
                                SECOND LIFE, NEW STORY
                            </div>
                        </div>

                        <div class="hero-mini-card hero-mini-one">
                            <div class="mini-icon">📱</div>
                            <div>
                                <strong>Elektronik</strong>
                                <span>Gadget pilihan</span>
                            </div>
                        </div>

                        <div class="hero-mini-card hero-mini-two">
                            <div class="mini-icon">👕</div>
                            <div>
                                <strong>Fashion</strong>
                                <span>Gaya lebih hemat</span>
                            </div>
                        </div>

                        <div class="hero-mini-card hero-mini-three">
                            <div class="mini-icon">🚗</div>
                            <div>
                                <strong>Kendaraan</strong>
                                <span>Pilihan menarik</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </section>

        {{-- CAROUSEL PROMOSI --}}

        <section class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex items-center justify-between gap-4 mb-7">
                <div>
                    <span class="text-sm font-bold tracking-widest uppercase text-blue-600">
                        Sponsored Products
                    </span>

                    <h2 class="mt-2 text-2xl md:text-3xl font-extrabold text-blue-950">
                        Produk Promosi
                    </h2>

                    <p class="mt-2 text-blue-600 text-sm">
                        Temukan produk pilihan yang sedang dipromosikan.
                    </p>
                </div>

                <div class="flex gap-2 flex-shrink-0">
                    <button type="button"
                            onclick="geserPromo(-1)"
                            aria-label="Geser ke kiri"
                            class="w-10 h-10 rounded-full border border-blue-300 bg-white text-blue-900 hover:bg-blue-100 transition font-bold">
                        &#10094;
                    </button>

                    <button type="button"
                            onclick="geserPromo(1)"
                            aria-label="Geser ke kanan"
                            class="w-10 h-10 rounded-full text-white transition font-bold"
                            style="background-color:#123BA5;">
                        &#10095;
                    </button>
                </div>
            </div>

            <div id="promoSlider"
                 class="promo-slider flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-4">

                @forelse($promotedProducts as $ad)

                    @if($ad->product)

                        <a href="{{ route('catalog.show', $ad->product) }}"
                           class="promo-card snap-start bg-white border border-blue-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition group">

                            <div class="relative">

                                @if($ad->product->image)

                                    <img
                                        src="{{ $getImageUrl($ad->product->image) }}"
                                        alt="{{ $ad->product->name }}"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        class="w-full h-56 object-cover group-hover:scale-105 transition duration-300"
                                    >

                                    <div class="hidden w-full h-56 bg-blue-100 items-center justify-center text-blue-500">
                                        Foto tidak dapat dimuat
                                    </div>

                                @else

                                    <div class="w-full h-56 bg-blue-100 flex items-center justify-center text-blue-500">
                                        Foto belum tersedia
                                    </div>

                                @endif

                                <span class="absolute top-4 left-4 px-3 py-1.5 rounded-full text-white text-xs font-bold"
                                      style="background-color:#123BA5;">
                                    PROMOSI
                                </span>
                            </div>

                            <div class="p-5">
                                <p class="text-xs text-blue-600 font-semibold">
                                    {{ $ad->product->category }}
                                </p>

                                <h3 class="mt-2 text-lg font-bold text-blue-950 truncate">
                                    {{ $ad->product->name }}
                                </h3>

                                <p class="mt-3 text-xl font-extrabold text-blue-900">
                                    Rp{{ number_format($ad->product->price, 0, ',', '.') }}
                                </p>

                                <div class="mt-4 pt-4 border-t border-blue-100 flex justify-between items-center">
                                    <span class="text-sm text-blue-600">
                                        Lihat detail produk
                                    </span>

                                    <span class="font-bold text-blue-900">→</span>
                                </div>
                            </div>

                        </a>

                    @endif

                @empty

                    <div class="w-full min-h-[190px] bg-white border border-blue-200 rounded-2xl px-8 py-12 flex flex-col items-center justify-center text-center">

                        <div class="text-5xl mb-5">📢</div>

                        <h3 class="font-bold text-lg text-blue-900">
                            Belum Ada Produk Promosi
                        </h3>

                        <p class="text-sm text-blue-600 mt-3 leading-relaxed max-w-md">
                            Produk yang sedang dipromosikan akan ditampilkan di sini.
                        </p>

                    </div>

                @endforelse

            </div>

            <p class="text-center text-xs text-blue-500 mt-2">
                Geser untuk melihat produk promosi lainnya.
            </p>

        </section>

        {{-- KATEGORI --}}

        <section class="max-w-7xl mx-auto px-6 py-12">

            <div class="mb-8">
                <span class="text-sm font-bold tracking-widest uppercase text-blue-600">
                    Explore Categories
                </span>

                <h2 class="mt-2 text-2xl md:text-3xl font-extrabold text-blue-950">
                    Jelajahi Kategori
                </h2>

                <p class="mt-2 text-blue-600">
                    Temukan barang sesuai kebutuhanmu.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

                @foreach($categories as $category)

                    <a href="{{ route('catalog.index', ['category' => $category['name']]) }}"
                       class="bg-white border border-blue-200 rounded-2xl p-6 text-center shadow-sm hover:shadow-md hover:border-blue-400 transition group">

                        <div class="text-5xl mb-4">
                            {{ $category['icon'] }}
                        </div>

                        <h3 class="font-bold text-blue-900 group-hover:text-blue-600">
                            {{ $category['name'] }}
                        </h3>

                        <p class="text-xs text-blue-500 mt-2">
                            Jelajahi kategori →
                        </p>

                    </a>

                @endforeach

            </div>

        </section>

        {{-- PRODUK TERBARU --}}

        <section class="max-w-7xl mx-auto px-6 py-12">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-sm font-bold tracking-widest uppercase text-blue-600">
                        Latest Products
                    </span>

                    <h2 class="mt-2 text-2xl md:text-3xl font-extrabold text-blue-950">
                        Produk Terbaru
                    </h2>

                    <p class="mt-2 text-blue-600">
                        Pilihan barang terbaru dari pengguna SEKENOVA.
                    </p>
                </div>

                <a href="{{ route('catalog.index') }}"
                   class="font-bold text-blue-800 hover:text-blue-600">
                    Lihat Semua →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

                @forelse($latestProducts as $product)

                    <a href="{{ route('catalog.show', $product) }}"
                       class="bg-white rounded-2xl border border-blue-200 overflow-hidden shadow-sm hover:shadow-lg hover:-translate-y-1 transition group">

                        @if($product->image)

                            <img
                                src="{{ $getImageUrl($product->image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                class="w-full h-44 sm:h-52 object-cover"
                            >

                            <div class="hidden w-full h-44 sm:h-52 bg-blue-100 items-center justify-center text-blue-500">
                                Foto tidak dapat dimuat
                            </div>

                        @else

                            <div class="w-full h-44 sm:h-52 bg-blue-100 flex items-center justify-center text-blue-500">
                                Foto belum tersedia
                            </div>

                        @endif

                        <div class="p-4">
                            <p class="text-xs text-blue-500">
                                {{ $product->category }}
                            </p>

                            <h3 class="font-bold text-blue-900 mt-2 truncate">
                                {{ $product->name }}
                            </h3>

                            <p class="text-lg font-extrabold text-blue-900 mt-3">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-blue-500 mt-2">
                                Kondisi:
                                {{ ucfirst(str_replace('_', ' ', $product->condition)) }}
                            </p>
                        </div>

                    </a>

                @empty

                    <div class="col-span-full bg-white border border-blue-200 rounded-2xl p-12 text-center">
                        <div class="text-5xl mb-4">📦</div>

                        <h3 class="font-bold text-blue-900 text-lg">
                            Belum Ada Produk
                        </h3>

                        <p class="text-blue-600 text-sm mt-2">
                            Produk yang telah disetujui Admin akan tampil di sini.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

        {{-- KEUNGGULAN SEKENOVA --}}

        <section class="max-w-7xl mx-auto px-6 py-12">

            <div class="text-center mb-12">
                <span class="text-sm font-bold tracking-widest uppercase text-blue-600">
                    Mengapa SEKENOVA?
                </span>

                <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-blue-950">
                    Belanja Lebih Bijak, Hidup Lebih Hemat
                </h2>

                <p class="mt-4 text-blue-600 max-w-2xl mx-auto">
                    Kami menghadirkan pengalaman jual beli barang bekas
                    yang praktis, nyaman, dan mudah diakses.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white border border-blue-200 rounded-2xl p-8 shadow-sm">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">
                        ♻️
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-blue-900">
                        Belanja Berkelanjutan
                    </h3>

                    <p class="mt-3 text-blue-600 leading-relaxed">
                        Memberikan kesempatan kedua bagi barang bekas
                        agar tetap bermanfaat dan memiliki nilai.
                    </p>
                </div>

                <div class="bg-white border border-blue-200 rounded-2xl p-8 shadow-sm">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">
                        🛍️
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-blue-900">
                        Pilihan Beragam
                    </h3>

                    <p class="mt-3 text-blue-600 leading-relaxed">
                        Temukan berbagai produk mulai dari kendaraan,
                        olahraga, pakaian, hingga elektronik.
                    </p>
                </div>

                <div class="bg-white border border-blue-200 rounded-2xl p-8 shadow-sm">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">
                        ✓
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-blue-900">
                        Produk Terverifikasi
                    </h3>

                    <p class="mt-3 text-blue-600 leading-relaxed">
                        Produk yang ditampilkan dalam katalog telah
                        melalui proses persetujuan Admin.
                    </p>
                </div>

            </div>

        </section>

        {{-- CARA KERJA SEKENOVA --}}

        <section class="bg-white border-y border-blue-200 mt-12">

            <div class="max-w-7xl mx-auto px-6 py-16">

                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-blue-950">
                        Bagaimana SEKENOVA Bekerja?
                    </h2>

                    <p class="mt-3 text-blue-600">
                        Proses jual beli yang mudah dalam beberapa langkah.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center text-2xl font-extrabold"
                             style="background-color:#123BA5;color:#ffffff;">
                            1
                        </div>

                        <h3 class="mt-5 font-bold text-xl text-blue-900">
                            Daftar Akun
                        </h3>

                        <p class="mt-3 text-blue-600">
                            Buat akun untuk menikmati layanan
                            SEKENOVA sebagai pengguna.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center text-2xl font-extrabold"
                             style="background-color:#123BA5;color:#ffffff;">
                            2
                        </div>

                        <h3 class="mt-5 font-bold text-xl text-blue-900">
                            Jelajahi Katalog
                        </h3>

                        <p class="mt-3 text-blue-600">
                            Cari dan pilih barang bekas sesuai
                            kebutuhan dan keinginan.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center text-2xl font-extrabold"
                             style="background-color:#123BA5;color:#ffffff;">
                            3
                        </div>

                        <h3 class="mt-5 font-bold text-xl text-blue-900">
                            Mulai Transaksi
                        </h3>

                        <p class="mt-3 text-blue-600">
                            Lanjutkan proses pembelian sesuai
                            mekanisme transaksi yang tersedia.
                        </p>
                    </div>

                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('catalog.index') }}"
                       class="inline-block px-8 py-4 rounded-xl text-white font-bold transition"
                       style="background-color:#123BA5;">
                        Lihat Katalog Sekarang
                    </a>
                </div>

            </div>

        </section>

    </main>

    {{-- FOOTER --}}

    <footer class="text-white" style="background-color:#0B1F4A;color:#ffffff;">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex flex-col md:flex-row justify-between gap-8">

                <div>
                    <h2 class="text-2xl font-extrabold tracking-widest">
                        SEKENOVA
                    </h2>

                    <p class="mt-3 max-w-md leading-relaxed" style="color:#DBEAFE;">
                        Marketplace barang bekas yang memberikan
                        kesempatan baru bagi setiap barang.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold text-lg">
                        Navigasi
                    </h3>

                    <div class="mt-4 flex flex-col gap-3" style="color:#DBEAFE;">
                        <a href="{{ url('/') }}" class="hover:text-white">
                            Beranda
                        </a>

                        <a href="{{ route('catalog.index') }}" class="hover:text-white">
                            Katalog
                        </a>

                        @guest
                            <a href="{{ route('login') }}" class="hover:text-white">
                                Masuk
                            </a>

                            <a href="{{ route('register') }}" class="hover:text-white">
                                Daftar
                            </a>
                        @endguest
                    </div>
                </div>

            </div>

            <div class="border-t mt-10 pt-6 text-center text-sm"
                 style="border-color:#29436F;color:#BFDBFE;">
                &copy; {{ date('Y') }} SEKENOVA.
                Every item deserves a second story.
            </div>

        </div>

    </footer>

    {{-- JAVASCRIPT CAROUSEL --}}

    <script>
        function geserPromo(arah) {
            const slider = document.getElementById('promoSlider');

            if (!slider) {
                return;
            }

            const card = slider.querySelector('.promo-card');

            const jarak = card
                ? card.offsetWidth + 20
                : slider.clientWidth * 0.85;

            slider.scrollBy({
                left: arah * jarak,
                behavior: 'smooth'
            });
        }
    </script>

</body>
</html>