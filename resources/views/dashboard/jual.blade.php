<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold text-white">Dashboard Penjual</h2>
            <p class="mt-1 text-sm text-blue-100">
                Kelola barang, pesanan, dan promosi SEKENOVA.
            </p>
        </div>
    </x-slot>

    @php
        $fotoBarang = fn ($p) => $p?->imageUrl();

        $badge = [
            'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
            'pending'  => ['Menunggu', 'bg-amber-50 text-amber-700 ring-amber-200'],
            'rejected' => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200'],
        ];

        $jumlahPesanan = fn ($status) => (int) ($pesananPerStatus[$status] ?? 0);
        $perluDikirim = $jumlahPesanan(\App\Models\Order::DIBAYAR);

        $statusPesanan = [
            \App\Models\Order::MENUNGGU_PEMBAYARAN => ['Belum dibayar', 'bg-amber-400'],
            \App\Models\Order::DIBAYAR => ['Perlu dikirim', 'bg-blue-500'],
            \App\Models\Order::DIKIRIM => ['Dikirim', 'bg-violet-500'],
            \App\Models\Order::SELESAI => ['Selesai', 'bg-emerald-500'],
            \App\Models\Order::DIBATALKAN => ['Dibatalkan', 'bg-red-500'],
        ];

        $kartu = [
            ['Total Barang', $totalProduk, 'bg-blue-600'],
            ['Disetujui', $produkDisetujui, 'bg-emerald-500'],
            ['Menunggu', $produkMenunggu, 'bg-amber-400'],
            ['Ditolak', $produkDitolak, 'bg-red-500'],
            ['Pendapatan', 'Rp' . number_format($totalPendapatan, 0, ',', '.'), 'bg-violet-500'],
        ];
    @endphp

    <div class="min-h-screen bg-[#EFF4FF]">
        <div class="mx-auto w-full max-w-7xl space-y-7 px-4 py-8 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    <span class="text-lg">✓</span>
                    {{ session('success') }}
                </div>
            @endif


            {{-- HERO SECTION --}}
            <section
                class="relative isolate overflow-hidden rounded-3xl px-5 py-8 text-white shadow-lg sm:px-10 sm:py-10"
                style="background:linear-gradient(115deg,#0B1F4A 0%,#173D9C 52%,#2563EB 100%);"
            >
                {{-- Dekorasi --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -right-12 -top-20 h-72 w-72 rounded-full border-[40px] border-white/10">
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-32 right-1/3 h-64 w-64 rounded-full bg-white/5">
                </div>

                {{-- Konten Hero --}}
                <div class="relative z-10 max-w-2xl">

                    <span class="inline-flex items-center rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-bold tracking-wider text-blue-100">
                        SELLER CENTER
                    </span>

                    <h1 class="mt-5 text-3xl font-extrabold leading-tight sm:text-4xl">
                        Kelola Barangmu,<br>
                        Mulai Cerita Baru.
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-6 text-blue-100 sm:text-base">
                        Pantau penjualan, kelola pesanan pembeli, dan promosikan barangmu melalui SEKENOVA.
                    </p>

                    <a href="{{ route('user.products.create') }}"
                        class="relative z-20 mt-7 inline-flex min-h-14 items-center justify-center gap-3 rounded-xl border-2 border-white bg-white px-7 py-4 text-sm font-extrabold shadow-lg transition duration-200 hover:-translate-y-1 hover:bg-blue-50"
                        style="color: #0B1F4A;">

                        <span class="text-xl font-bold" style="color: #0B1F4A;">+</span>
                        <span class="font-extrabold" style="color: #0B1F4A;">Tambah Barang</span>
                    </a>
                </div>
            </section>


            {{-- NAVIGASI CEPAT --}}
            <section class="relative z-10 flex flex-wrap items-center gap-3 pt-7">

                <a href="{{ route('user.products.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-blue-900 shadow-sm transition hover:-translate-y-1 hover:border-blue-400 hover:bg-blue-50">
                    <span>▣</span>
                    Barang Saya
                </a>

                <a href="{{ route('user.sales.orders.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-blue-900 shadow-sm transition hover:-translate-y-1 hover:border-blue-400 hover:bg-blue-50">

                    <span>▤</span>
                    Pesanan Masuk

                    @if ($perluDikirim > 0)
                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs text-white">
                            {{ $perluDikirim }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('user.iklan.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-blue-900 shadow-sm transition hover:-translate-y-1 hover:border-blue-400 hover:bg-blue-50">

                    <span>◈</span>
                    Iklan Saya
                </a>

            </section>

            {{-- STATISTIK --}}
            <section class="mt-2">
                <div class="mb-5">
                    <h3 class="text-xl font-extrabold text-blue-950">
                        Ringkasan Penjualan
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Informasi aktivitas barangmu.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                    @foreach ($kartu as [$judul, $nilai, $warna])
                        <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <div class="absolute left-0 top-0 h-full w-1 {{ $warna }}"></div>

                            <p class="text-sm font-semibold text-slate-500">
                                {{ $judul }}
                            </p>

                            <p class="mt-3 break-words text-xl font-extrabold text-blue-950 sm:text-2xl">
                                {{ $nilai }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- KONTEN UTAMA --}}
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

                {{-- KOLOM KIRI --}}
                <div class="min-w-0 space-y-6 lg:col-span-2">

                    {{-- PESANAN PERLU DIKIRIM --}}
                    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-blue-100 bg-blue-50 px-5 py-4">
                            <div>
                                <h3 class="font-extrabold text-blue-950">Pesanan Perlu Dikirim</h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Pesanan yang sudah dibayar pembeli.
                                </p>
                            </div>

                            <a href="{{ route('user.sales.orders.index') }}"
                                class="text-xs font-bold text-blue-700 hover:text-blue-950 sm:text-sm">
                                Lihat Semua →
                            </a>
                        </div>

                        @forelse ($pesananPerluDikirim as $order)
                            <div class="flex flex-col justify-between gap-4 border-b border-blue-50 px-5 py-4 last:border-0 sm:flex-row sm:items-center">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-slate-900">
                                        {{ $order->kode }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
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
                                    action="{{ route('user.sales.orders.kirim', $order) }}"
                                    onsubmit="return confirm('Tandai pesanan {{ $order->kode }} sudah dikirim?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="whitespace-nowrap rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                                        Tandai Dikirim
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl">
                                    📦
                                </div>

                                <p class="mt-4 font-bold text-slate-800">Belum Ada Pesanan</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pesanan yang sudah dibayar akan muncul di sini.
                                </p>
                            </div>
                        @endforelse
                    </section>

                    {{-- BARANG DITOLAK --}}
                    @if ($barangDitolak->isNotEmpty())
                        <section class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">
                            <div class="border-b border-red-100 bg-red-50 px-5 py-4">
                                <h3 class="font-extrabold text-red-800">
                                    Barang Perlu Diperbaiki
                                </h3>
                                <p class="mt-1 text-sm text-red-600">
                                    Periksa kembali barang yang belum lolos verifikasi.
                                </p>
                            </div>

                            <div class="space-y-4 p-5">
                                @foreach ($barangDitolak as $product)
                                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">
                                                {{ $product->name }}
                                            </p>
                                            <p class="mt-1 text-sm text-slate-600">
                                                {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
                                            </p>
                                        </div>

                                        <a href="{{ route('user.products.edit', $product) }}"
                                            class="whitespace-nowrap text-sm font-bold text-red-700 hover:text-red-900">
                                            Perbaiki Barang →
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- BARANG TERBARU --}}
                    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-blue-100 bg-blue-50 px-5 py-4">
                            <div>
                                <h3 class="font-extrabold text-blue-950">Barang Terbaru</h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Daftar barang yang terakhir kamu tambahkan.
                                </p>
                            </div>

                            <a href="{{ route('user.products.index') }}"
                                class="text-sm font-bold text-blue-700 hover:text-blue-950">
                                Lihat Semua →
                            </a>
                        </div>

                        @forelse ($produkTerbaru as $product)
                            @php
                                [$label, $kelas] = $badge[$product->status] ?? [
                                    'Tidak diketahui',
                                    'bg-gray-50 text-gray-700 ring-gray-200'
                                ];

                                $foto = $fotoBarang($product);
                            @endphp

                            <div class="flex items-center gap-4 border-b border-blue-50 px-5 py-4 last:border-0">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-blue-50 text-xl font-bold text-blue-300">
                                    @if ($foto)
                                        <img src="{{ $foto }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover"
                                            onerror="this.style.display='none'">
                                    @else
                                        {{ strtoupper(substr($product->name, 0, 1)) }}
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-slate-800">
                                        {{ $product->name }}
                                    </p>

                                    <p class="truncate text-sm text-slate-500">
                                        {{ $product->category ?: 'Tanpa kategori' }}
                                    </p>

                                    <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $kelas }}">
                                        {{ $label }}
                                    </span>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-extrabold text-blue-950 sm:text-base">
                                        Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                    </p>

                                    <a href="{{ route('user.products.show', $product) }}"
                                        class="mt-2 inline-block text-xs font-bold text-blue-700 hover:text-blue-950">
                                        Detail →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <p class="font-bold text-slate-800">Belum Ada Barang</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Mulai jual barang pertamamu di SEKENOVA.
                                </p>

                                <a href="{{ route('user.products.create') }}"
                                    class="mt-4 inline-flex rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-900">
                                    + Tambah Barang
                                </a>
                            </div>
                        @endforelse
                    </section>
                </div>

                {{-- KOLOM KANAN / SIDEBAR --}}
                <aside class="min-w-0 space-y-6">

                    {{-- RINGKASAN PESANAN --}}
                    <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <h3 class="font-extrabold text-blue-950">
                            Ringkasan Pesanan
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            Status transaksi pembeli.
                        </p>

                        <ul class="mt-5 space-y-4">
                            @foreach ($statusPesanan as $kode => [$nama, $titik])
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-3 text-sm text-slate-600">
                                        <span class="h-2.5 w-2.5 rounded-full {{ $titik }}"></span>
                                        {{ $nama }}
                                    </span>

                                    <span class="font-extrabold text-blue-950">
                                        {{ $jumlahPesanan($kode) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('user.sales.orders.index') }}"
                            class="mt-6 block rounded-xl bg-blue-50 py-3 text-center text-sm font-bold text-blue-800 transition hover:bg-blue-100">
                            Kelola Pesanan Masuk →
                        </a>
                    </section>

                    {{-- IKLAN --}}
                    <section class="overflow-hidden rounded-2xl p-5 text-white shadow-lg"
                        style="background:linear-gradient(140deg,#0B1F4A,#1742A5,#2563EB);">

                        <p class="text-xs font-bold tracking-widest text-blue-200">
                            PROMOSI
                        </p>

                        <h3 class="mt-2 text-xl font-extrabold">
                            Iklan Barangmu
                        </h3>

                        <p class="mt-1 text-sm text-blue-100">
                            Jangkau lebih banyak calon pembeli.
                        </p>

                        <div class="mt-5 grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl border border-white/15 bg-white/10 p-3">
                                <p class="text-2xl font-extrabold">{{ $iklanAktif }}</p>
                                <p class="mt-1 text-xs text-blue-100">Aktif</p>
                            </div>

                            <div class="rounded-xl border border-white/15 bg-white/10 p-3">
                                <p class="text-2xl font-extrabold">{{ $iklanMenunggu }}</p>
                                <p class="mt-1 text-xs text-blue-100">Menunggu</p>
                            </div>

                            <div class="rounded-xl border border-white/15 bg-white/10 p-3">
                                <p class="text-2xl font-extrabold">{{ $totalIklan }}</p>
                                <p class="mt-1 text-xs text-blue-100">Total</p>
                            </div>
                        </div>

                        <div class="mt-5 space-y-2">
                            <a href="{{ route('user.iklan.create') }}"
                                class="block rounded-xl bg-white py-3 text-center text-sm font-extrabold text-blue-900 transition hover:bg-blue-50">
                                + Pasang Iklan
                            </a>

                            <a href="{{ route('user.iklan.index') }}"
                                class="block rounded-xl border border-white/40 bg-white/10 py-3 text-center text-sm font-bold text-white transition hover:bg-white/20">
                                Kelola Iklan Saya
                            </a>
                        </div>
                    </section>

                    {{-- PROFIL --}}
                    <a href="{{ route('profile.edit') }}"
                        class="group block rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">

                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl">
                                👤
                            </div>

                            <div class="min-w-0">
                                <p class="font-extrabold text-blue-950">Profil Saya</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Kelola informasi akun.
                                </p>
                            </div>

                            <span class="ml-auto font-bold text-blue-700 transition group-hover:translate-x-1">
                                →
                            </span>
                        </div>
                    </a>

                </aside>
            </div>
        </div>
    </div>
</x-app-layout>