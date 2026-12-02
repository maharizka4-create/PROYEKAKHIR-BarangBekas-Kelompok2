
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Seller Center | SEKENOVA</title>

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
    $persen = fn ($n) => $totalProduk > 0
        ? round(($n / $totalProduk) * 100)
        : 0;

    $jumlahPesanan = fn ($status) => (int) ($pesananPerStatus[$status] ?? 0);
    $perluDikirim = $jumlahPesanan(\App\Models\Order::DIBAYAR);

    $badgeBarang = [
        \App\Models\Product::DISETUJUI => ['Disetujui', 'bg-emerald-50 text-emerald-700'],
        \App\Models\Product::MENUNGGU => ['Menunggu', 'bg-amber-50 text-amber-700'],
        \App\Models\Product::DITOLAK => ['Ditolak', 'bg-red-50 text-red-700'],
    ];

    $statusPesanan = [
        \App\Models\Order::MENUNGGU_PEMBAYARAN => ['Belum dibayar', 'bg-amber-400'],
        \App\Models\Order::DIBAYAR => ['Perlu dikirim', 'bg-blue-500'],
        \App\Models\Order::DIKIRIM => ['Dikirim', 'bg-violet-500'],
        \App\Models\Order::SELESAI => ['Selesai', 'bg-emerald-500'],
        \App\Models\Order::DIBATALKAN => ['Dibatalkan', 'bg-red-500'],
    ];

    $statistik = [
        [
            'judul' => 'Total Barang',
            'jumlah' => $totalProduk,
            'ikon' => '▦',
            'warna' => 'bg-blue-50 text-blue-700',
        ],
        [
            'judul' => 'Disetujui',
            'jumlah' => $produkDisetujui,
            'ikon' => '✓',
            'warna' => 'bg-emerald-50 text-emerald-700',
        ],
        [
            'judul' => 'Menunggu',
            'jumlah' => $produkMenunggu,
            'ikon' => '◷',
            'warna' => 'bg-amber-50 text-amber-700',
        ],
        [
            'judul' => 'Ditolak',
            'jumlah' => $produkDitolak,
            'ikon' => '!',
            'warna' => 'bg-red-50 text-red-700',
        ],
        [
            'judul' => 'Terjual',
            'jumlah' => $produkTerjual,
            'ikon' => '↗',
            'warna' => 'bg-violet-50 text-violet-700',
        ],
    ];
@endphp

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    {{-- OVERLAY MOBILE --}}
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform duration-300 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        {{-- LOGO --}}
        <div class="flex h-20 items-center justify-between border-b border-slate-100 px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-800 text-xl font-extrabold text-white shadow-lg shadow-blue-900/20">
                    S
                </div>

                <div>
                    <h1 class="text-lg font-extrabold tracking-widest text-slate-900">
                        SEKENOVA
                    </h1>
                    <p class="text-[10px] font-bold tracking-[0.2em] text-blue-700">
                        SELLER CENTER
                    </p>
                </div>
            </a>

            <button
                type="button"
                @click="sidebarOpen = false"
                class="text-2xl text-slate-400 hover:text-slate-700 lg:hidden">
                &times;
            </button>
        </div>

        {{-- MENU --}}
        <div class="flex-1 overflow-y-auto px-4 py-6">

            <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-400">
                Menu Utama
            </p>

            <nav class="space-y-1">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-xl bg-blue-50 px-4 py-3 text-sm font-bold text-blue-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/>
                    </svg>
                    Beranda
                </a>

                <a href="{{ route('penjual.products.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M4 7h16l-1.5 13h-13L4 7Zm4 0a4 4 0 0 1 8 0"/>
                    </svg>
                    Barang Saya
                </a>

                <a href="{{ route('penjual.products.create') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M12 5v14m-7-7h14"/>
                    </svg>
                    Jual Barang
                </a>

                <a href="{{ route('penjual.orders.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                    Pesanan

                    @if ($perluDikirim > 0)
                        <span class="ml-auto rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700">
                            {{ $perluDikirim }}
                        </span>
                    @endif
                </a>
            </nav>

            <p class="mb-3 mt-8 px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-400">
                Akun
            </p>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                          d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 9a7 7 0 0 0-14 0"/>
                </svg>
                Profil Penjual
            </a>

            <a href="{{ route('home') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                          d="M3 10.5 12 3l9 7.5M5 9v12h14V9"/>
                </svg>
                Lihat Marketplace
            </a>
        </div>

        {{-- AKUN LOGIN --}}
        <div class="border-t border-slate-100 p-4">
            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-800 font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-500">Akun Penjual</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17l5-5-5-5M20 12H9m4 5v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- AREA KONTEN --}}
    <div class="min-h-screen lg:ml-64">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-8">

            <div class="flex items-center gap-4">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="rounded-xl p-2 text-slate-600 transition hover:bg-slate-100 lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">
                        Beranda Penjual
                    </h2>
                    <p class="hidden text-xs text-slate-500 sm:block">
                        Kelola toko dan pantau aktivitas jualanmu
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}"
                   class="hidden items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800 sm:inline-flex">
                    Lihat Marketplace
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="M7 17 17 7M7 7h10v10"/>
                    </svg>
                </a>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-800 font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-[1600px] p-4 sm:p-6 lg:p-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- HERO / SAPAAN --}}
            <section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-600 p-6 text-white shadow-lg shadow-blue-900/10 sm:p-8 lg:p-10">

                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-28 right-40 h-64 w-64 rounded-full bg-white/5"></div>

                <div class="relative flex flex-col justify-between gap-7 md:flex-row md:items-center">

                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[11px] font-bold tracking-wider text-blue-100">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            SELLER CENTER SEKENOVA
                        </span>

                        <h1 class="mt-5 text-2xl font-extrabold leading-tight sm:text-3xl lg:text-4xl">
                            Halo, {{ auth()->user()->name }}!
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100 sm:text-base">
                            @if ($perluDikirim > 0)
                                Kamu memiliki
                                <strong class="text-white">{{ $perluDikirim }} pesanan</strong>
                                yang perlu segera diproses. Yuk, selesaikan pesanan pembelimu!
                            @else
                                Selamat datang kembali! Saatnya mengelola barang dan mengembangkan tokomu bersama SEKENOVA.
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('penjual.products.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-blue-900 shadow-md transition hover:-translate-y-0.5 hover:bg-blue-50">
                            <span class="text-xl leading-none">+</span>
                            Jual Barang
                        </a>

                        <a href="{{ route('penjual.orders.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            Lihat Pesanan
                        </a>
                    </div>
                </div>
            </section>

            {{-- STATISTIK TOKO --}}
            <section class="mb-8">

                <div class="mb-5">
                    <h3 class="text-lg font-extrabold text-slate-900">
                        Ringkasan Toko
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Pantau perkembangan barang jualanmu.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 xl:grid-cols-5">
                    @foreach ($statistik as $item)
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/50">

                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-slate-500">
                                    {{ $item['judul'] }}
                                </p>

                                <span class="flex h-10 w-10 items-center justify-center rounded-xl text-lg font-extrabold {{ $item['warna'] }}">
                                    {{ $item['ikon'] }}
                                </span>
                            </div>

                            <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">
                                {{ $item['jumlah'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- KONTEN UTAMA --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                {{-- KOLOM KIRI --}}
                <div class="space-y-6 xl:col-span-2">

                    {{-- PESANAN PERLU DIKIRIM --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div>
                                <h3 class="font-extrabold text-slate-900">
                                    Pesanan Perlu Dikirim
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pesanan yang perlu kamu proses.
                                </p>
                            </div>

                            <a href="{{ route('penjual.orders.index') }}"
                               class="whitespace-nowrap text-sm font-bold text-blue-700 transition hover:text-blue-900">
                                Lihat semua →
                            </a>
                        </div>

                        @forelse ($pesananPerluDikirim as $order)
                            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-5 py-5 transition last:border-0 hover:bg-slate-50 sm:flex-row sm:items-center sm:px-6">

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-extrabold text-slate-900">
                                            {{ $order->kode }}
                                        </p>

                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700">
                                            Siap dikirim
                                        </span>
                                    </div>

                                    <p class="mt-2 text-sm text-slate-500">
                                        Pembeli:
                                        <span class="font-semibold text-slate-700">
                                            {{ $order->pembeli->name ?? 'Pembeli' }}
                                        </span>
                                    </p>

                                    <p class="mt-1 truncate text-sm text-slate-600">
                                        {{ $order->items->pluck('nama_barang')->join(', ') }}
                                    </p>

                                    <p class="mt-2 font-extrabold text-blue-800">
                                        Rp{{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </p>
                                </div>

                                <form method="POST"
                                      action="{{ route('penjual.orders.kirim', $order) }}"
                                      onsubmit="return confirm('Tandai pesanan {{ $order->kode }} sudah dikirim?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="w-full whitespace-nowrap rounded-xl bg-blue-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900 sm:w-auto">
                                        Tandai Dikirim
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-3xl">
                                    📦
                                </div>

                                <p class="mt-4 font-bold text-slate-800">
                                    Belum ada pesanan yang perlu dikirim
                                </p>

                                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                                    Pesanan akan muncul di sini setelah pembayaran pembeli diverifikasi.
                                </p>
                            </div>
                        @endforelse
                    </section>

                    {{-- BARANG DITOLAK --}}
                    @if ($barangDitolak->isNotEmpty())
                        <section class="overflow-hidden rounded-2xl border border-red-200 bg-white">

                            <div class="border-b border-red-100 bg-red-50 px-5 py-5 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-lg text-red-700">
                                        !
                                    </div>

                                    <div>
                                        <h3 class="font-extrabold text-red-800">
                                            Barang Perlu Diperbaiki
                                        </h3>
                                        <p class="mt-1 text-sm text-red-600">
                                            Ada barang yang belum lolos verifikasi admin.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4 p-5 sm:p-6">
                                @foreach ($barangDitolak as $product)
                                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">
                                                {{ $product->name }}
                                            </p>

                                            <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                                {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
                                            </p>
                                        </div>

                                        <a href="{{ route('penjual.products.edit', $product) }}"
                                           class="whitespace-nowrap text-sm font-bold text-red-700 hover:text-red-900">
                                            Perbaiki barang →
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- BARANG TERBARU --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                            <div>
                                <h3 class="font-extrabold text-slate-900">
                                    Barang Terbaru
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Barang yang baru kamu tambahkan.
                                </p>
                            </div>

                            <a href="{{ route('penjual.products.index') }}"
                               class="whitespace-nowrap text-sm font-bold text-blue-700 transition hover:text-blue-900">
                                Lihat semua →
                            </a>
                        </div>

                        @forelse ($produkTerbaru as $product)
                            @php
                                [$label, $kelas] = $badgeBarang[$product->status]
                                    ?? [ucfirst($product->status), 'bg-slate-100 text-slate-700'];

                                $fotoProduk = $product->image
                                    ? \Illuminate\Support\Facades\Storage::disk('supabase')->url($product->image)
                                    : null;
                            @endphp

                            <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-4 transition last:border-0 hover:bg-slate-50 sm:px-6">

                                @if ($fotoProduk)
                                    <img
                                        src="{{ $fotoProduk }}"
                                        alt="{{ $product->name }}"
                                        class="h-16 w-16 shrink-0 rounded-xl border border-slate-200 object-cover sm:h-20 sm:w-20">
                                @else
                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-2xl text-slate-400 sm:h-20 sm:w-20">
                                        📦
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <h4 class="truncate font-bold text-slate-800">
                                        {{ $product->name }}
                                    </h4>

                                    <p class="mt-1 truncate text-sm text-slate-500">
                                        {{ $product->category ?: 'Tanpa kategori' }}
                                    </p>

                                    <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $kelas }}">
                                        {{ $label }}
                                    </span>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-extrabold text-slate-900 sm:text-base">
                                        Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                    </p>

                                    <a href="{{ route('penjual.products.edit', $product) }}"
                                       class="mt-2 inline-block text-xs font-semibold text-blue-700 hover:text-blue-900">
                                        Lihat barang
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                                    🛍️
                                </div>

                                <p class="mt-4 font-bold text-slate-800">
                                    Belum ada barang
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Mulai jual barang bekasmu sekarang.
                                </p>

                                <a href="{{ route('penjual.products.create') }}"
                                   class="mt-4 inline-flex rounded-xl bg-blue-800 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                                    + Jual Barang
                                </a>
                            </div>
                        @endforelse
                    </section>
                </div>

                {{-- KOLOM KANAN --}}
                <aside class="space-y-6">

                    {{-- RINGKASAN PESANAN --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                        <div class="mb-5">
                            <h3 class="font-extrabold text-slate-900">
                                Ringkasan Pesanan
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Pantau status pesananmu.
                            </p>
                        </div>

                        <ul class="space-y-5">
                            @foreach ($statusPesanan as $kode => [$nama, $titik])
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-3 text-sm text-slate-600">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $titik }}"></span>
                                        {{ $nama }}
                                    </span>

                                    <span class="font-extrabold text-slate-900">
                                        {{ $jumlahPesanan($kode) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('penjual.orders.index') }}"
                           class="mt-6 block rounded-xl bg-blue-50 py-3 text-center text-sm font-bold text-blue-800 transition hover:bg-blue-100">
                            Kelola Pesanan
                        </a>
                    </section>

                    {{-- STATUS BARANG --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                        <h3 class="font-extrabold text-slate-900">
                            Status Barang
                        </h3>

                        <p class="mb-5 mt-1 text-sm text-slate-500">
                            Progres verifikasi barangmu.
                        </p>

                        @if ($totalProduk > 0)
                            <div class="flex h-3 overflow-hidden rounded-full bg-slate-100">
                                <div class="bg-emerald-500 transition-all"
                                     style="width: {{ $persen($produkDisetujui) }}%"></div>

                                <div class="bg-amber-400 transition-all"
                                     style="width: {{ $persen($produkMenunggu) }}%"></div>

                                <div class="bg-red-500 transition-all"
                                     style="width: {{ $persen($produkDitolak) }}%"></div>
                            </div>

                            <ul class="mt-6 space-y-4 text-sm">
                                <li class="flex justify-between">
                                    <span class="flex items-center gap-2 text-slate-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                        Disetujui
                                    </span>
                                    <strong class="text-slate-900">{{ $produkDisetujui }}</strong>
                                </li>

                                <li class="flex justify-between">
                                    <span class="flex items-center gap-2 text-slate-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                        Menunggu
                                    </span>
                                    <strong class="text-slate-900">{{ $produkMenunggu }}</strong>
                                </li>

                                <li class="flex justify-between">
                                    <span class="flex items-center gap-2 text-slate-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                                        Ditolak
                                    </span>
                                    <strong class="text-slate-900">{{ $produkDitolak }}</strong>
                                </li>
                            </ul>
                        @else
                            <div class="rounded-xl bg-slate-50 px-4 py-6 text-center">
                                <p class="text-2xl">📦</p>
                                <p class="mt-2 text-sm text-slate-500">
                                    Kamu belum memiliki barang.
                                </p>
                            </div>
                        @endif
                    </section>

                    {{-- PROFIL PENJUAL --}}
                    <a href="{{ route('profile.edit') }}"
                       class="block rounded-2xl border border-slate-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-md sm:p-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 9a7 7 0 0 0-14 0"/>
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-extrabold text-slate-800">
                                    Profil Penjual
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Perbarui informasi akunmu.
                                </p>
                            </div>

                            <span class="text-xl text-slate-400">›</span>
                        </div>
                    </a>
                </aside>
            </div>

            {{-- FOOTER --}}
            <footer class="mt-10 border-t border-slate-200 pt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SEKENOVA. Every item deserves a second story.
            </footer>

        </main>
    </div>
</div>

</body>
</html>
