<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Jual</h2>
    </x-slot>

    @php
        $fotoBarang = fn ($p) => $p?->imageUrl();

        $badge = [
            'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'pending'  => ['Menunggu',  'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'rejected' => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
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
            ['Total Barang', $totalProduk, 'bg-blue-500'],
            ['Disetujui', $produkDisetujui, 'bg-emerald-500'],
            ['Menunggu', $produkMenunggu, 'bg-amber-400'],
            ['Ditolak', $produkDitolak, 'bg-red-500'],
            ['Pendapatan', 'Rp' . number_format($totalPendapatan, 0, ',', '.'), 'bg-violet-500'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TOMBOL CEPAT --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('user.products.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">
                    + Tambah barang
                </a>

                <a href="{{ route('user.products.index') }}"
                   class="rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                    Barang saya
                </a>

                <a href="{{ route('user.sales.orders.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                    Pesanan masuk
                    @if ($perluDikirim > 0)
                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold text-white">{{ $perluDikirim }}</span>
                    @endif
                </a>

                <a href="{{ route('user.iklan.index') }}"
                   class="rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                    Iklan saya
                </a>
            </div>

            {{-- STATISTIK --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
                @foreach ($kartu as [$judul, $nilai, $warna])
                    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-semibold text-slate-500">{{ $judul }}</p>
                        <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $nilai }}</p>
                        <span class="mt-3 inline-block h-1.5 w-10 rounded-full {{ $warna }}"></span>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                {{-- KOLOM KIRI --}}
                <div class="space-y-6 xl:col-span-2">

                    {{-- PESANAN PERLU DIKIRIM --}}
                    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-blue-100 bg-blue-50 px-5 py-4">
                            <h3 class="font-extrabold text-blue-950">Pesanan Masuk yang Perlu Dikirim</h3>
                            <a href="{{ route('user.sales.orders.index') }}" class="text-sm font-bold text-blue-700 hover:text-blue-900">
                                Lihat semua →
                            </a>
                        </div>

                        @forelse ($pesananPerluDikirim as $order)
                            <div class="flex flex-col gap-3 border-b border-blue-50 px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="font-extrabold text-slate-900">{{ $order->kode }}</p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Pembeli: <span class="font-semibold text-slate-700">{{ $order->pembeli->name ?? 'Pembeli' }}</span>
                                    </p>
                                    <p class="mt-1 truncate text-sm text-slate-600">
                                        {{ $order->items->pluck('nama_barang')->join(', ') }}
                                    </p>
                                    <p class="mt-1 font-extrabold text-blue-800">
                                        Rp{{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('user.sales.orders.kirim', $order) }}"
                                      onsubmit="return confirm('Tandai pesanan {{ $order->kode }} sudah dikirim?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="whitespace-nowrap rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-800">
                                        Tandai Dikirim
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center">
                                <p class="font-bold text-slate-800">Belum ada pesanan yang perlu dikirim</p>
                                <p class="mt-1 text-sm text-slate-500">Pesanan dari pembeli akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </section>

                    {{-- BARANG DITOLAK --}}
                    @if ($barangDitolak->isNotEmpty())
                        <section class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">
                            <div class="border-b border-red-100 bg-red-50 px-5 py-4">
                                <h3 class="font-extrabold text-red-800">Barang Perlu Diperbaiki</h3>
                                <p class="mt-1 text-sm text-red-600">Ada barang yang belum lolos verifikasi admin.</p>
                            </div>

                            <div class="space-y-4 p-5">
                                @foreach ($barangDitolak as $product)
                                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-800">{{ $product->name }}</p>
                                            <p class="mt-1 text-sm text-slate-600">
                                                {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
                                            </p>
                                        </div>
                                        <a href="{{ route('user.products.edit', $product) }}"
                                           class="whitespace-nowrap text-sm font-bold text-red-700 hover:text-red-900">
                                            Perbaiki barang →
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- BARANG TERBARU --}}
                    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-blue-100 bg-blue-50 px-5 py-4">
                            <h3 class="font-extrabold text-blue-950">Barang Terbaru</h3>
                            <a href="{{ route('user.products.index') }}" class="text-sm font-bold text-blue-700 hover:text-blue-900">
                                Lihat semua →
                            </a>
                        </div>

                        @forelse ($produkTerbaru as $product)
                            @php
                                [$label, $kelas] = $badge[$product->status] ?? ['Tidak diketahui', 'bg-gray-50 text-gray-700 ring-gray-500/20'];
                                $foto = $fotoBarang($product);
                            @endphp

                            <div class="flex items-center gap-4 border-b border-blue-50 px-5 py-4 last:border-0">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-blue-50 text-xl font-bold text-blue-300 ring-1 ring-blue-100">
                                    @if ($foto)
                                        <img src="{{ $foto }}" alt="{{ $product->name }}"
                                             class="h-full w-full object-cover" onerror="this.style.display='none'">
                                    @else
                                        {{ strtoupper(substr($product->name, 0, 1)) }}
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-slate-800">{{ $product->name }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $product->category ?: 'Tanpa kategori' }}</p>
                                    <span class="mt-1 inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $kelas }}">
                                        {{ $label }}
                                    </span>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="font-extrabold text-slate-900">Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}</p>
                                    <a href="{{ route('user.products.show', $product) }}"
                                       class="mt-1 inline-block text-xs font-semibold text-blue-700 hover:text-blue-900">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center">
                                <p class="font-bold text-slate-800">Belum ada barang</p>
                                <a href="{{ route('user.products.create') }}"
                                   class="mt-3 inline-flex rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-800">
                                    + Tambah barang
                                </a>
                            </div>
                        @endforelse
                    </section>
                </div>

                {{-- KOLOM KANAN --}}
                <aside class="space-y-6">

                    {{-- RINGKASAN PESANAN --}}
                    <section class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <h3 class="font-extrabold text-blue-950">Ringkasan Pesanan Masuk</h3>

                        <ul class="mt-4 space-y-4">
                            @foreach ($statusPesanan as $kode => [$nama, $titik])
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex items-center gap-3 text-sm text-slate-600">
                                        <span class="h-2.5 w-2.5 rounded-full {{ $titik }}"></span>
                                        {{ $nama }}
                                    </span>
                                    <span class="font-extrabold text-slate-900">{{ $jumlahPesanan($kode) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('user.sales.orders.index') }}"
                           class="mt-5 block rounded-xl bg-blue-50 py-2.5 text-center text-sm font-bold text-blue-800 hover:bg-blue-100">
                            Kelola Pesanan Masuk
                        </a>
                    </section>

                    {{-- IKLAN --}}
                    <section class="rounded-2xl bg-gradient-to-br from-blue-700 to-blue-900 p-5 text-white shadow-md">
                        <p class="text-xs font-bold tracking-widest text-blue-200">PROMOSI</p>
                        <h3 class="mt-1 text-lg font-extrabold">Iklan Barangmu</h3>

                        <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl bg-white/10 py-3">
                                <p class="text-xl font-extrabold">{{ $iklanAktif }}</p>
                                <p class="text-[11px] text-blue-100">Aktif</p>
                            </div>
                            <div class="rounded-xl bg-white/10 py-3">
                                <p class="text-xl font-extrabold">{{ $iklanMenunggu }}</p>
                                <p class="text-[11px] text-blue-100">Menunggu</p>
                            </div>
                            <div class="rounded-xl bg-white/10 py-3">
                                <p class="text-xl font-extrabold">{{ $totalIklan }}</p>
                                <p class="text-[11px] text-blue-100">Total</p>
                            </div>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('user.iklan.create') }}"
                               class="flex-1 rounded-lg bg-white py-2 text-center text-sm font-bold text-blue-800 hover:bg-blue-50">
                                Pasang Iklan
                            </a>
                            <a href="{{ route('user.iklan.index') }}"
                               class="flex-1 rounded-lg border border-white/40 py-2 text-center text-sm font-bold text-white hover:bg-white/10">
                                Iklan Saya
                            </a>
                        </div>
                    </section>

                    {{-- PROFIL --}}
                    <a href="{{ route('profile.edit') }}"
                       class="block rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md">
                        <p class="font-extrabold text-slate-800">Profil Saya</p>
                        <p class="mt-1 text-sm text-slate-500">Perbarui nama, nomor WhatsApp, dan alamat.</p>
                    </a>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>