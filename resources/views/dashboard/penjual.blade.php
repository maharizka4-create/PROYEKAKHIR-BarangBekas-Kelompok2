<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Dashboard Penjual</h2>
    </x-slot>

    @php
        $persen = fn ($n) => $totalProduk > 0 ? round(($n / $totalProduk) * 100) : 0;
        $jumlahPesanan = fn ($status) => (int) ($pesananPerStatus[$status] ?? 0);
        $perluDikirim = $jumlahPesanan(\App\Models\Order::DIBAYAR);

        // Badge status barang
        $badgeBarang = [
            \App\Models\Product::DISETUJUI => ['Disetujui', 'bg-green-50 text-green-700 ring-green-600/20'],
            \App\Models\Product::MENUNGGU  => ['Menunggu',  'bg-yellow-50 text-yellow-700 ring-yellow-600/20'],
            \App\Models\Product::DITOLAK   => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
        ];

        // Badge dan titik warna status pesanan
        $statusPesanan = [
            \App\Models\Order::MENUNGGU_PEMBAYARAN => ['Belum dibayar', 'bg-yellow-400'],
            \App\Models\Order::DIBAYAR             => ['Perlu dikirim', 'bg-blue-500'],
            \App\Models\Order::DIKIRIM             => ['Dikirim',       'bg-purple-500'],
            \App\Models\Order::SELESAI             => ['Selesai',       'bg-green-500'],
            \App\Models\Order::DIBATALKAN          => ['Dibatalkan',    'bg-red-500'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ===== Sapaan + aksi ===== --}}
            <section class="bg-gradient-to-r from-coklat-900 to-coklat-600 rounded-3xl p-6 sm:p-8 text-white shadow-sm
                            flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}!</h1>
                    <p class="text-coklat-100 mt-1">
                        @if ($perluDikirim > 0)
                            Ada {{ $perluDikirim }} pesanan yang sudah dibayar dan menunggu kamu kirim.
                        @else
                            Belum ada pesanan yang perlu dikirim saat ini.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('penjual.products.create') }}"
                       class="inline-flex items-center gap-2 bg-white text-coklat-900 px-5 py-2.5 rounded-xl
                              font-semibold text-sm hover:bg-coklat-50 transition
                              focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah barang
                    </a>
                    <a href="{{ route('penjual.orders.index') }}"
                       class="inline-flex items-center px-5 py-2.5 rounded-xl font-semibold text-sm text-white
                              ring-1 ring-inset ring-white/40 hover:bg-white/10 transition
                              focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Pesanan masuk
                    </a>
                </div>
            </section>

            {{-- ===== Statistik barang ===== --}}
            <section aria-label="Ringkasan barang" class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-5">
                    <p class="text-sm text-coklat-600">Total barang</p>
                    <p class="text-3xl font-bold text-coklat-900 mt-2">{{ $totalProduk }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-5">
                    <p class="text-sm text-coklat-600">Disetujui</p>
                    <p class="text-3xl font-bold text-green-700 mt-2">{{ $produkDisetujui }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-5">
                    <p class="text-sm text-coklat-600">Menunggu verifikasi</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $produkMenunggu }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-5">
                    <p class="text-sm text-coklat-600">Ditolak</p>
                    <p class="text-3xl font-bold text-red-600 mt-2">{{ $produkDitolak }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-5 col-span-2 lg:col-span-1">
                    <p class="text-sm text-coklat-600">Terjual</p>
                    <p class="text-3xl font-bold text-coklat-700 mt-2">{{ $produkTerjual }}</p>
                </div>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ===== Kolom kiri ===== --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Pesanan perlu dikirim --}}
                    <section class="bg-white rounded-3xl border border-coklat-100 shadow-sm">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-coklat-100">
                            <h3 class="text-lg font-bold text-coklat-900">Pesanan perlu dikirim</h3>
                            <a href="{{ route('penjual.orders.index') }}"
                               class="text-sm font-semibold text-coklat-700 hover:text-coklat-900">
                                Lihat semua pesanan
                            </a>
                        </div>

                        @forelse ($pesananPerluDikirim as $order)
                            <div class="px-6 py-4 border-b border-coklat-100 last:border-0
                                        flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-coklat-950">{{ $order->kode }}</p>
                                    <p class="text-sm text-coklat-600 truncate">
                                        Untuk {{ $order->pembeli->name ?? 'Pembeli' }}:
                                        {{ $order->items->pluck('nama_barang')->join(', ') }}
                                    </p>
                                    <p class="text-sm font-semibold text-coklat-800 mt-1">
                                        Rp{{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('penjual.orders.kirim', $order) }}"
                                      onsubmit="return confirm('Tandai pesanan {{ $order->kode }} sudah dikirim?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="bg-coklat-800 hover:bg-coklat-900 text-white px-4 py-2 rounded-xl
                                                   text-sm font-semibold transition
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-coklat-500 focus-visible:ring-offset-2">
                                        Tandai dikirim
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-10 px-6">
                                <p class="font-semibold text-coklat-800">Tidak ada pesanan yang perlu dikirim</p>
                                <p class="text-sm text-coklat-600 mt-1">
                                    Pesanan akan muncul di sini setelah pembayaran pembeli diverifikasi admin.
                                </p>
                            </div>
                        @endforelse
                    </section>

                    {{-- Barang ditolak + alasan --}}
                    @if ($barangDitolak->isNotEmpty())
                        <section class="bg-red-50 border border-red-200 rounded-3xl p-6">
                            <h3 class="text-lg font-bold text-red-900 mb-3">Barang ditolak, perlu diperbaiki</h3>
                            <ul class="space-y-3">
                                @foreach ($barangDitolak as $product)
                                    <li class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-red-950">{{ $product->name }}</p>
                                            <p class="text-sm text-red-800">
                                                {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
                                            </p>
                                        </div>
                                        <a href="{{ route('penjual.products.edit', $product) }}"
                                           class="text-sm font-semibold text-red-900 underline underline-offset-2 whitespace-nowrap">
                                            Perbaiki barang
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Barang terbaru --}}
                    <section class="bg-white rounded-3xl border border-coklat-100 shadow-sm">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-coklat-100">
                            <h3 class="text-lg font-bold text-coklat-900">Barang terbaru</h3>
                            <a href="{{ route('penjual.products.index') }}"
                               class="text-sm font-semibold text-coklat-700 hover:text-coklat-900">
                                Lihat semua barang
                            </a>
                        </div>

                        @forelse ($produkTerbaru as $product)
                            @php
                                [$label, $kelas] = $badgeBarang[$product->status]
                                    ?? [ucfirst($product->status), 'bg-gray-50 text-gray-700 ring-gray-500/20'];
                            @endphp
                            <div class="flex items-center gap-4 px-6 py-4 border-b border-coklat-100 last:border-0">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                         class="w-14 h-14 object-cover rounded-xl flex-shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-coklat-50 text-coklat-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5" />
                                        </svg>
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <h4 class="font-semibold text-coklat-950 truncate">{{ $product->name }}</h4>
                                    <p class="text-sm text-coklat-600 truncate">{{ $product->category ?: 'Tanpa kategori' }}</p>
                                </div>

                                <div class="text-right flex-shrink-0">
                                    <p class="font-semibold text-coklat-800">
                                        Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                    </p>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $kelas }}">
                                        {{ $label }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 px-6">
                                <p class="font-semibold text-coklat-800">Belum ada barang</p>
                                <p class="text-sm text-coklat-600 mt-1">Tambahkan barang pertamamu untuk mulai berjualan.</p>
                                <a href="{{ route('penjual.products.create') }}"
                                   class="inline-block mt-4 bg-coklat-800 hover:bg-coklat-900 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
                                    Tambah barang
                                </a>
                            </div>
                        @endforelse
                    </section>
                </div>

                {{-- ===== Kolom kanan ===== --}}
                <aside class="space-y-6">

                    {{-- Ringkasan pesanan --}}
                    <section class="bg-white rounded-3xl border border-coklat-100 shadow-sm p-6">
                        <h3 class="text-lg font-bold text-coklat-900 mb-4">Pesanan</h3>
                        <ul class="space-y-2 text-sm">
                            @foreach ($statusPesanan as $kode => [$nama, $titik])
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-coklat-700">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $titik }}"></span>
                                        {{ $nama }}
                                    </span>
                                    <span class="font-semibold text-coklat-950">{{ $jumlahPesanan($kode) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- Status barang --}}
                    <section class="bg-white rounded-3xl border border-coklat-100 shadow-sm p-6">
                        <h3 class="text-lg font-bold text-coklat-900 mb-4">Status barang</h3>

                        @if ($totalProduk > 0)
                            <div class="flex h-2.5 rounded-full overflow-hidden bg-coklat-100" role="img"
                                 aria-label="Disetujui {{ $persen($produkDisetujui) }}%, menunggu {{ $persen($produkMenunggu) }}%, ditolak {{ $persen($produkDitolak) }}%">
                                <div class="bg-green-500"  style="width: {{ $persen($produkDisetujui) }}%"></div>
                                <div class="bg-yellow-400" style="width: {{ $persen($produkMenunggu) }}%"></div>
                                <div class="bg-red-500"    style="width: {{ $persen($produkDitolak) }}%"></div>
                            </div>
                            <ul class="mt-4 space-y-2 text-sm">
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-coklat-700"><span class="w-2.5 h-2.5 rounded-full bg-green-500"></span> Disetujui</span>
                                    <span class="font-semibold text-coklat-950">{{ $produkDisetujui }}</span>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-coklat-700"><span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span> Menunggu</span>
                                    <span class="font-semibold text-coklat-950">{{ $produkMenunggu }}</span>
                                </li>
                                <li class="flex items-center justify-between">
                                    <span class="flex items-center gap-2 text-coklat-700"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Ditolak</span>
                                    <span class="font-semibold text-coklat-950">{{ $produkDitolak }}</span>
                                </li>
                            </ul>
                        @else
                            <p class="text-sm text-coklat-600">Belum ada data untuk ditampilkan.</p>
                        @endif
                    </section>

                    <a href="{{ route('profile.edit') }}"
                       class="block bg-white rounded-3xl border border-coklat-100 shadow-sm p-6 hover:bg-coklat-50 transition">
                        <p class="font-bold text-coklat-900">Edit profil</p>
                        <p class="text-sm text-coklat-600 mt-1">Perbarui nama, email, dan password akunmu.</p>
                    </a>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>