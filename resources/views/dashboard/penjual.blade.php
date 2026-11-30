<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-950 leading-tight">
            Dashboard Penjual
        </h2>
    </x-slot>

    @php
        // Persentase untuk ringkasan status (aman dari pembagian nol)
        $persen = fn ($n) => $totalProduk > 0 ? round(($n / $totalProduk) * 100) : 0;

        $statusBadge = [
            'approved' => ['Disetujui', 'bg-green-50 text-green-700 ring-green-600/20'],
            'pending'  => ['Menunggu',  'bg-yellow-50 text-yellow-700 ring-yellow-600/20'],
            'rejected' => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
        ];
    @endphp

    <div class="py-8 bg-stone-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- ============ 1. Sapaan + Aksi Cepat ============ --}}
            <section class="bg-gradient-to-r from-amber-950 to-amber-700 rounded-2xl
                            p-6 sm:p-8 text-white shadow-sm
                            flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}!</h1>
                    <p class="text-amber-100 mt-1 max-w-xl">
                        Kelola produk dan pantau pesananmu di SEKENOVA.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('penjual.products.create') }}"
                       class="inline-flex items-center gap-2 bg-white text-amber-950
                              px-5 py-2.5 rounded-lg font-semibold text-sm shadow-sm
                              hover:bg-amber-50 transition
                              focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-amber-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah produk
                    </a>
                    <a href="{{ route('penjual.products.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-lg font-semibold text-sm
                              text-white ring-1 ring-inset ring-white/40 hover:bg-white/10 transition
                              focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Kelola produk
                    </a>
                </div>
            </section>

            {{-- ============ 2. Statistik ============ --}}
            <section aria-label="Ringkasan statistik"
                     class="grid grid-cols-2 lg:grid-cols-5 gap-4">

                {{-- Total --}}
                <div class="bg-white rounded-xl border border-stone-200 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Total produk</p>
                        <span class="w-9 h-9 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-amber-950 mt-3">{{ $totalProduk }}</p>
                </div>

                {{-- Disetujui --}}
                <div class="bg-white rounded-xl border border-stone-200 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Disetujui</p>
                        <span class="w-9 h-9 rounded-lg bg-green-100 text-green-700 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-green-700 mt-3">{{ $produkDisetujui }}</p>
                </div>

                {{-- Menunggu --}}
                <div class="bg-white rounded-xl border border-stone-200 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Menunggu verifikasi</p>
                        <span class="w-9 h-9 rounded-lg bg-yellow-100 text-yellow-700 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" d="M12 7v5l3 2" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-yellow-600 mt-3">{{ $produkMenunggu }}</p>
                </div>

                {{-- Ditolak --}}
                <div class="bg-white rounded-xl border border-stone-200 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Ditolak</p>
                        <span class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-red-600 mt-3">{{ $produkDitolak }}</p>
                </div>

                {{-- Pesanan --}}
                <div class="bg-white rounded-xl border border-stone-200 p-5 col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500">Pesanan masuk</p>
                        <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h15l-1.5 9h-12L6 6zm0 0L5 3H2m6 17a1 1 0 100-2 1 1 0 000 2zm9 0a1 1 0 100-2 1 1 0 000 2z" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-bold text-blue-700 mt-3">{{ $totalPesanan }}</p>
                </div>
            </section>

            {{-- ============ 3. Konten utama ============ --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Produk terbaru (2/3) --}}
                <section class="lg:col-span-2 bg-white rounded-xl border border-stone-200">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-stone-100">
                        <h3 class="text-lg font-bold text-amber-950">Produk terbaru</h3>
                        <a href="{{ route('penjual.products.index') }}"
                           class="text-sm font-semibold text-amber-800 hover:text-amber-950">
                            Lihat semua
                        </a>
                    </div>

                    @forelse ($produkTerbaru as $product)
                        @php
                            [$label, $kelas] = $statusBadge[$product->status]
                                ?? [ucfirst($product->status), 'bg-gray-50 text-gray-700 ring-gray-500/20'];
                        @endphp

                        <div class="flex items-center gap-4 px-6 py-4 border-b border-stone-100 last:border-0">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-lg bg-amber-50 text-amber-700
                                            flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5" />
                                    </svg>
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <h4 class="font-semibold text-gray-800 truncate">{{ $product->name }}</h4>
                                <p class="text-sm text-gray-500 truncate">
                                    {{ $product->category ?: 'Tanpa kategori' }}
                                </p>
                            </div>

                            <div class="text-right flex-shrink-0">
                                <p class="font-semibold text-amber-900">
                                    Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </p>
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $kelas }}">
                                    {{ $label }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 px-6">
                            <div class="mx-auto w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5" />
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-700">Belum ada produk</p>
                            <p class="text-sm text-gray-500 mt-1">Tambahkan produk pertamamu untuk mulai berjualan.</p>
                            <a href="{{ route('penjual.products.create') }}"
                               class="inline-block mt-4 bg-amber-900 hover:bg-amber-950 text-white
                                      px-5 py-2 rounded-lg text-sm font-semibold transition">
                                Tambah produk
                            </a>
                        </div>
                    @endforelse
                </section>

                {{-- Panel samping (1/3) --}}
                <aside class="space-y-6">

                    {{-- Ringkasan status --}}
                    <section class="bg-white rounded-xl border border-stone-200 p-6">
                        <h3 class="text-lg font-bold text-amber-950 mb-4">Status produk</h3>

                        @if ($totalProduk > 0)
                            {{-- Bar bertumpuk --}}
                            <div class="flex h-2.5 rounded-full overflow-hidden bg-stone-100"
                                 role="img"
                                 aria-label="Disetujui {{ $persen($produkDisetujui) }}%, menunggu {{ $persen($produkMenunggu) }}%, ditolak {{ $persen($produkDitolak) }}%">
                                <div class="bg-green-500"  style="width: {{ $persen($produkDisetujui) }}%"></div>
                                <div class="bg-yellow-400" style="width: {{ $persen($produkMenunggu) }}%"></div>
                                <div class="bg-red-500"    style="width: {{ $persen($produkDitolak) }}%"></div>
                            </div>

                            <ul class="mt-4 space-y-2 text-sm">
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-gray-600">
                                        <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span> Disetujui
                                    </span>
                                    <span class="font-semibold text-gray-800">{{ $produkDisetujui }}</span>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-gray-600">
                                        <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span> Menunggu
                                    </span>
                                    <span class="font-semibold text-gray-800">{{ $produkMenunggu }}</span>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-gray-600">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Ditolak
                                    </span>
                                    <span class="font-semibold text-gray-800">{{ $produkDitolak }}</span>
                                </li>
                            </ul>
                        @else
                            <p class="text-sm text-gray-500">Belum ada data untuk ditampilkan.</p>
                        @endif
                    </section>

                    {{-- Perlu perhatian (hanya tampil jika ada) --}}
                    @if ($produkDitolak > 0 || $produkMenunggu > 0)
                        <section class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                            <h3 class="text-base font-bold text-amber-950 mb-2">Perlu perhatian</h3>
                            <ul class="text-sm text-amber-900 space-y-1.5">
                                @if ($produkDitolak > 0)
                                    <li>{{ $produkDitolak }} produk ditolak. Periksa dan perbaiki datanya.</li>
                                @endif
                                @if ($produkMenunggu > 0)
                                    <li>{{ $produkMenunggu }} produk sedang menunggu verifikasi admin.</li>
                                @endif
                            </ul>
                            <a href="{{ route('penjual.products.index') }}"
                               class="inline-block mt-3 text-sm font-semibold text-amber-900 underline underline-offset-2 hover:text-amber-950">
                                Buka daftar produk
                            </a>
                        </section>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>