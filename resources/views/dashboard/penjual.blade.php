
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Penjual | SEKENOVA</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: Figtree, sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

@php
    $user = auth()->user();

    $jumlahPesanan = fn ($status) => (int) ($pesananPerStatus[$status] ?? 0);

    $perluDikirim = $jumlahPesanan(\App\Models\Order::DIBAYAR);
    $sedangDikirim = $jumlahPesanan(\App\Models\Order::DIKIRIM);
    $pesananSelesai = $jumlahPesanan(\App\Models\Order::SELESAI);

    $badgeBarang = [
        \App\Models\Product::DISETUJUI => ['Aktif', 'bg-emerald-100 text-emerald-700'],
        \App\Models\Product::MENUNGGU => ['Menunggu', 'bg-amber-100 text-amber-700'],
        \App\Models\Product::DITOLAK => ['Ditolak', 'bg-red-100 text-red-700'],
    ];

    $badgePesanan = [
        \App\Models\Order::MENUNGGU_PEMBAYARAN => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-700'],
        \App\Models\Order::DIBAYAR => ['Diproses', 'bg-blue-100 text-blue-700'],
        \App\Models\Order::DIKIRIM => ['Dikirim', 'bg-violet-100 text-violet-700'],
        \App\Models\Order::SELESAI => ['Selesai', 'bg-emerald-100 text-emerald-700'],
        \App\Models\Order::DIBATALKAN => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];

    $iklanRoute = collect([
        'penjual.iklan.index',
        'penjual.iklan.create',
        'penjual.ads.create',
    ])->first(fn ($route) => \Illuminate\Support\Facades\Route::has($route));

    $fotoBarang = function ($path) {
        if (! $path) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        try {
            return \Illuminate\Support\Facades\Storage::disk('supabase')->url($path);
        } catch (\Throwable $e) {
            return null;
        }
    };

    $statistik = [
        [
            'judul' => 'Total Produk',
            'jumlah' => $totalProduk,
            'ikon' => 'shopping-bag',
            'warna' => 'bg-blue-100 text-blue-700',
            'kartu' => 'bg-blue-50',
            'link' => route('penjual.products.index'),
            'aksi' => 'Lihat Detail',
        ],
        [
            'judul' => 'Total Pesanan',
            'jumlah' => $totalPesanan,
            'ikon' => 'shopping-cart',
            'warna' => 'bg-emerald-100 text-emerald-700',
            'kartu' => 'bg-emerald-50',
            'link' => route('user.sales.orders.index'),
            'aksi' => 'Lihat Detail',
        ],
        [
            'judul' => 'Iklan Aktif',
            'jumlah' => $iklanAktif,
            'ikon' => 'megaphone',
            'warna' => 'bg-violet-100 text-violet-700',
            'kartu' => 'bg-violet-50',
            'link' => $iklanRoute ? route($iklanRoute) : null,
            'aksi' => 'Kelola Iklan',
        ],
        [
            'judul' => 'Total Pendapatan',
            'jumlah' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
            'ikon' => 'wallet',
            'warna' => 'bg-emerald-100 text-emerald-700',
            'kartu' => 'bg-green-50',
            'link' => null,
            'aksi' => null,
        ],
    ];
@endphp

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    {{-- OVERLAY MOBILE --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-[#142b4d] text-white transition-transform duration-300 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        <div class="flex h-24 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 shadow-lg shadow-blue-950/30">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M3 10h18l-2 10H5L3 10Zm2 0 2-6h10l2 6M9 10V7m6 3V7"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-wide">SEKENOVA</h1>
                    <p class="text-sm text-blue-200">Penjual</p>
                </div>
            </a>

            <button @click="sidebarOpen = false" class="text-2xl text-white/70 lg:hidden">&times;</button>
        </div>

        <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-7">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 rounded-xl bg-blue-600 px-4 py-3.5 font-bold text-white shadow-lg shadow-blue-950/20">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/>
                </svg>
                Beranda
            </a>

            <a href="{{ route('penjual.products.index') }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/>
                </svg>
                Barang Saya
            </a>

            <a href="{{ route('penjual.products.create') }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2.5" stroke-linecap="round" d="M12 5v14m-7-7h14"/>
                </svg>
                Jual Barang
            </a>

            @if ($iklanRoute)
                <a href="{{ route($iklanRoute) }}"
                   class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="m3 11 18-5-5 18-4-8-9-5Zm9 5 5-5"/>
                    </svg>
                    Promosi Saya
                </a>
            @endif

            <a href="{{ route('user.sales.orders.index') }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
                Pesanan
                @if ($perluDikirim > 0)
                    <span class="ml-auto rounded-full bg-red-500 px-2.5 py-1 text-xs font-bold text-white">
                        {{ $perluDikirim }}
                    </span>
                @endif
            </a>

            <a href="{{ route('user.sales.orders.index') }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M3 7h12v11H3zM15 11h4l3 4v3h-7M7 18a2 2 0 1 0 4 0m7 0a2 2 0 1 0 4 0"/>
                </svg>
                Pengiriman
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-sm text-blue-100 transition hover:bg-white/10 hover:text-white">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 9a7 7 0 0 0-14 0"/>
                </svg>
                Profil Penjual
            </a>

            <div class="my-6 border-t border-white/15"></div>

            <div class="rounded-2xl border border-white/10 bg-white/10 p-5 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-400/20 text-3xl">
                    📣
                </div>
                <h3 class="mt-3 font-extrabold">Promosikan Produkmu!</h3>
                <p class="mt-2 text-xs leading-relaxed text-blue-100">
                    Tingkatkan peluang barangmu dilihat pembeli melalui iklan produk.
                </p>
                @if ($iklanRoute)
                    <a href="{{ route($iklanRoute) }}"
                       class="mt-4 inline-flex rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-blue-900 hover:bg-blue-50">
                        Lihat Promosi →
                    </a>
                @endif
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="mb-3 flex items-center gap-3 rounded-xl bg-white/10 p-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500 font-extrabold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold">{{ $user->name }}</p>
                    <p class="truncate text-xs text-blue-200">Akun Penjual</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-blue-100 transition hover:bg-red-500/20 hover:text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17l5-5-5-5M20 12H9m4 5v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN --}}
    <div class="min-h-screen lg:ml-64">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-8">

            <div class="flex min-w-0 flex-1 items-center gap-3">
                <button @click="sidebarOpen = true" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="flex w-full max-w-xl items-center gap-3 rounded-full bg-slate-100 px-5 py-3">
                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="2"/>
                        <path stroke-width="2" stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                    <span class="truncate text-sm text-slate-400">Kelola produk dan pesanan tokomu...</span>
                </div>
            </div>

            <div class="ml-4 flex items-center gap-3 sm:gap-5">
                <a href="{{ route('home') }}" title="Lihat marketplace" class="rounded-full p-2 text-slate-600 hover:bg-slate-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M3 10h18l-2 10H5L3 10Zm2 0 2-6h10l2 6"/>
                    </svg>
                </a>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-extrabold text-blue-800">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="hidden sm:block">
                    <p class="text-sm font-bold text-slate-800">{{ $user->name }}</p>
                    <p class="text-xs text-slate-500">Penjual SEKENOVA</p>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1600px] space-y-5 p-4 sm:p-6 lg:p-7">

            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- HERO --}}
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-100 via-sky-100 to-emerald-100 px-6 py-8 sm:px-8 lg:py-9">
                <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full bg-white/40"></div>
                <div class="pointer-events-none absolute bottom-0 right-1/3 h-36 w-36 rounded-full bg-blue-200/30 blur-2xl"></div>

                <div class="relative flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-widest text-blue-700">Seller Center SEKENOVA</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#142b4d] sm:text-4xl">
                            Halo, {{ $user->name }}! 👋
                        </h1>
                        <p class="mt-2 text-base text-slate-700">
                            Kelola tokomu dengan mudah di sini.
                        </p>

                        <a href="{{ route('penjual.products.index') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#142b4d] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-blue-900">
                            Lihat Produk <span>→</span>
                        </a>
                    </div>

                    <div class="hidden items-center gap-4 pr-5 md:flex">
                        <div class="flex h-24 w-24 items-center justify-center rounded-3xl bg-blue-600/10 text-6xl">🛍️</div>
                        <div class="text-6xl">🏪</div>
                        <div class="flex h-20 w-20 items-end justify-center gap-1">
                            <span class="h-7 w-3 rounded-t bg-blue-500"></span>
                            <span class="h-12 w-3 rounded-t bg-emerald-500"></span>
                            <span class="h-16 w-3 rounded-t bg-blue-700"></span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- STATISTIK --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
                @foreach ($statistik as $item)
                    <div class="rounded-2xl border border-slate-100 {{ $item['kartu'] }} p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-600">{{ $item['judul'] }}</p>
                                <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                                    {{ is_numeric($item['jumlah']) ? number_format($item['jumlah'], 0, ',', '.') : $item['jumlah'] }}
                                </p>
                            </div>

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full {{ $item['warna'] }}">
                                @if ($item['ikon'] === 'shopping-bag')
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Zm4 0a3 3 0 0 1 6 0"/>
                                    </svg>
                                @elseif ($item['ikon'] === 'shopping-cart')
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.5 12h10L21 7H6M9 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                    </svg>
                                @elseif ($item['ikon'] === 'megaphone')
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 11v2a2 2 0 0 0 2 2h2l3 5h3l-2-6 8 3V7L7 10H5a2 2 0 0 0-2 1Z"/>
                                    </svg>
                                @else
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 8h18M5 8l1 12h12l1-12M8 8V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"/>
                                    </svg>
                                @endif
                            </div>
                        </div>

                        @if ($item['link'])
                            <a href="{{ $item['link'] }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-blue-800 hover:text-blue-950">
                                {{ $item['aksi'] }} →
                            </a>
                        @else
                            <p class="mt-4 text-sm text-slate-500">Dari transaksi berhasil</p>
                        @endif
                    </div>
                @endforeach
            </section>

            {{-- PRODUK DAN PESANAN --}}
            <section class="grid grid-cols-1 gap-5 2xl:grid-cols-2">

                {{-- PRODUK TERBARU --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-blue-50 p-2.5 text-blue-800">📦</div>
                            <h2 class="font-extrabold text-slate-900">Produk Terbaru</h2>
                        </div>
                        <a href="{{ route('penjual.products.index') }}" class="text-sm font-bold text-blue-700 hover:text-blue-900">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-3">
                        @forelse ($produkTerbaru->take(3) as $product)
                            @php
                                [$label, $kelas] = $badgeBarang[$product->status]
                                    ?? [ucfirst($product->status), 'bg-slate-100 text-slate-700'];

                                $foto = $fotoBarang($product->image);
                            @endphp

                            <a href="{{ route('penjual.products.edit', $product) }}"
                               class="overflow-hidden rounded-xl border border-slate-200 p-2 transition hover:-translate-y-1 hover:shadow-md">
                                @if ($foto)
                                    <img src="{{ $foto }}" alt="{{ $product->name }}" class="h-36 w-full rounded-lg bg-slate-100 object-cover">
                                @else
                                    <div class="flex h-36 items-center justify-center rounded-lg bg-slate-100 text-4xl">📦</div>
                                @endif

                                <h3 class="mt-3 truncate text-sm font-bold text-slate-800">{{ $product->name }}</h3>
                                <p class="mt-1 font-extrabold text-slate-900">
                                    Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </p>
                                <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $kelas }}">
                                    {{ $label }}
                                </span>
                            </a>
                        @empty
                            <div class="col-span-full py-10 text-center">
                                <div class="text-4xl">🛍️</div>
                                <p class="mt-3 font-bold text-slate-700">Belum ada produk</p>
                                <a href="{{ route('penjual.products.create') }}" class="mt-3 inline-block rounded-lg bg-blue-800 px-4 py-2 text-sm font-bold text-white">
                                    + Jual Barang
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- PESANAN TERBARU --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-blue-50 p-2.5 text-blue-800">🧾</div>
                            <h2 class="font-extrabold text-slate-900">Pesanan Terbaru</h2>
                        </div>
                        <a href="{{ route('user.sales.orders.index') }}" class="text-sm font-bold text-blue-700 hover:text-blue-900">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500">
                                <tr>
                                    <th class="px-4 py-3 font-bold">No. Pesanan</th>
                                    <th class="px-4 py-3 font-bold">Pembeli</th>
                                    <th class="px-4 py-3 font-bold">Metode</th>
                                    <th class="px-4 py-3 font-bold">Status</th>
                                    <th class="px-4 py-3 font-bold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($pesananTerbaru as $order)
                                    @php
                                        [$statusLabel, $statusClass] = $badgePesanan[$order->status]
                                            ?? [ucfirst($order->status), 'bg-slate-100 text-slate-700'];
                                    @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-4 py-4 font-bold text-slate-800">{{ $order->kode }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">{{ $order->pembeli->name ?? 'Pembeli' }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">{{ strtoupper($order->metode_pembayaran ?? '-') }}</td>
                                        <td class="px-4 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-4 text-slate-500">{{ $order->created_at?->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-12 text-center text-slate-500">
                                            Belum ada pesanan masuk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- PROMOSI, PENGIRIMAN, PROFIL --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                {{-- PROMOSI --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-violet-50 p-2.5 text-violet-700">📣</div>
                            <h2 class="font-extrabold text-slate-900">Promosi Saya</h2>
                        </div>
                        @if ($iklanRoute)
                            <a href="{{ route($iklanRoute) }}" class="text-sm font-bold text-blue-700">Lihat Semua →</a>
                        @endif
                    </div>

                    @forelse ($iklanTerbaru as $iklan)
                        @php
                            $fotoIklan = $fotoBarang($iklan->product->image ?? null);
                            $iklanMasihAktif = $iklan->status === \App\Models\Ad::AKTIF
                                && $iklan->starts_at
                                && $iklan->ends_at
                                && $iklan->starts_at->lte(now())
                                && $iklan->ends_at->gte(now());
                        @endphp

                        <div class="mb-4 flex gap-3 border-b border-slate-100 pb-4 last:mb-0 last:border-0 last:pb-0">
                            @if ($fotoIklan)
                                <img src="{{ $fotoIklan }}" alt="Produk iklan" class="h-16 w-16 rounded-xl object-cover">
                            @else
                                <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-slate-100 text-2xl">📦</div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-800">
                                    {{ $iklan->product->name ?? $iklan->product_name ?? 'Promosi Produk' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $iklan->package_name ?? 'Paket Iklan' }}
                                </p>
                                <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $iklanMasihAktif ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $iklanMasihAktif ? 'Aktif' : ucfirst(str_replace('_', ' ', $iklan->status)) }}
                                </span>
                                @if ($iklan->ends_at)
                                    <p class="mt-2 text-xs text-slate-500">
                                        Berakhir: {{ $iklan->ends_at->format('d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl bg-slate-50 px-4 py-8 text-center">
                            <div class="text-3xl">📢</div>
                            <p class="mt-2 text-sm font-bold text-slate-700">Belum ada promosi</p>
                            <p class="mt-1 text-xs text-slate-500">Pasang iklan agar produk lebih dikenal.</p>
                        </div>
                    @endforelse

                    @if ($iklanRoute)
                        <a href="{{ route($iklanRoute) }}" class="mt-4 block rounded-xl bg-[#142b4d] px-4 py-3 text-center text-sm font-bold text-white hover:bg-blue-900">
                            Kelola Iklan →
                        </a>
                    @endif
                </div>

                {{-- PENGIRIMAN --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-blue-50 p-2.5 text-blue-700">🚚</div>
                            <h2 class="font-extrabold text-slate-900">Pengiriman</h2>
                        </div>
                        <a href="{{ route('user.sales.orders.index') }}" class="text-sm font-bold text-blue-700">Lihat Semua →</a>
                    </div>

                    <div class="flex items-center justify-between px-1">
                        <div class="text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">✓</div>
                            <p class="mt-2 text-xs font-bold text-slate-700">Diterima</p>
                            <p class="text-lg font-extrabold text-slate-900">{{ $perluDikirim }}</p>
                        </div>

                        <div class="mx-2 h-1 flex-1 rounded-full bg-slate-200">
                            <div class="h-1 w-1/2 rounded-full bg-blue-500"></div>
                        </div>

                        <div class="text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-700">🚚</div>
                            <p class="mt-2 text-xs font-bold text-slate-700">Dikirim</p>
                            <p class="text-lg font-extrabold text-slate-900">{{ $sedangDikirim }}</p>
                        </div>

                        <div class="mx-2 h-1 flex-1 rounded-full bg-slate-200"></div>

                        <div class="text-center">
                            <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">✓</div>
                            <p class="mt-2 text-xs font-bold text-slate-700">Selesai</p>
                            <p class="text-lg font-extrabold text-slate-900">{{ $pesananSelesai }}</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-blue-50 p-4">
                        <p class="text-sm font-bold text-blue-900">Pesanan perlu diproses</p>
                        <p class="mt-1 text-2xl font-extrabold text-blue-800">{{ $perluDikirim }}</p>
                        <p class="mt-1 text-xs text-blue-700">Pesanan yang siap untuk dikirim.</p>
                    </div>

                    @if ($pesananPerluDikirim->isNotEmpty())
                        <div class="mt-4 space-y-3">
                            @foreach ($pesananPerluDikirim->take(2) as $order)
                                <div class="flex items-center justify-between gap-2 text-sm">
                                    <span class="truncate font-semibold text-slate-700">{{ $order->kode }}</span>
                                    <span class="shrink-0 text-xs text-blue-700">Siap dikirim</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- PROFIL PENJUAL --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-5 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-xl bg-blue-50 p-2.5 text-blue-700">👤</div>
                            <h2 class="font-extrabold text-slate-900">Profil Penjual</h2>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="text-sm font-bold text-blue-700">Edit Profil →</a>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border-4 border-blue-50 bg-blue-100 text-3xl font-extrabold text-blue-800">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="truncate font-extrabold text-slate-900">{{ $user->name }}</h3>
                            <p class="mt-1 text-sm text-slate-500">Penjual SEKENOVA</p>
                            <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                Akun Penjual
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="text-slate-400">✉</span>
                            <span class="break-all text-slate-600">{{ $user->email }}</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-slate-400">🏪</span>
                            <span class="text-slate-600">Kelola informasi toko melalui halaman profil.</span>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="mt-5 block rounded-xl bg-slate-100 px-4 py-3 text-center text-sm font-bold text-slate-700 transition hover:bg-blue-50 hover:text-blue-800">
                        Perbarui Profil
                    </a>
                </div>
            </section>

            <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
                © {{ date('Y') }} SEKENOVA. Every item deserves a second story.
            </footer>
        </main>
    </div>
</div>

</body>
</html>
