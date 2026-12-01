@php
    // Ambil alamat foto barang (aman: kalau gagal, tampil kotak kosong)
    $fotoBarang = function ($barang) {
        if (! $barang->image) {
            return null;
        }
        if (filter_var($barang->image, FILTER_VALIDATE_URL)) {
            return $barang->image;
        }
        try {
            return \Illuminate\Support\Facades\Storage::disk('supabase')->url($barang->image);
        } catch (\Throwable $e) {
            return null;
        }
    };

    $badge = [
        'pending'  => 'bg-orange-50 text-orange-700',
        'approved' => 'bg-emerald-100 text-emerald-700',
        'rejected' => 'bg-rose-50 text-rose-700',
    ];

    $labelStatus = [
        'pending'  => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $kartu = [
        [
            'label' => 'Total Barang',
            'nilai' => $totalBarang,
            'info'  => null,
            'ikon'  => 'M20 7l-8-4-8 4m16 0v10l-8 4m-8-14v10l8 4m0-10L4 7m8 4l8-4',
        ],
        [
            'label' => 'Total User',
            'nilai' => $totalPembeli + $totalPenjual,
            'info'  => $totalPembeli . ' pembeli, ' . $totalPenjual . ' penjual',
            'ikon'  => 'M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm4 13v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75',
        ],
        [
            'label' => 'Transaksi',
            'nilai' => $totalPesanan,
            'info'  => 'Pendapatan Rp ' . number_format($pendapatan, 0, ',', '.'),
            'ikon'  => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3a1 1 0 00.7 1.7H17M9 20a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z',
        ],
        [
            'label' => 'Menunggu Verifikasi',
            'nilai' => $menungguVerifikasi,
            'info'  => null,
            'ikon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];
@endphp

<x-admin-layout>
    <div class="space-y-6">

        {{-- JUDUL --}}
        <div>
            <h1 class="text-4xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-1 text-lg text-slate-600">Selamat datang, {{ auth()->user()->name }}! 👋</p>
        </div>

        {{-- KARTU STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($kartu as $k)
                <div class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['ikon'] }}"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500">{{ $k['label'] }}</p>
                        <p class="text-3xl font-bold text-slate-900">{{ $k['nilai'] }}</p>
                        @if ($k['info'])
                            <p class="truncate text-xs font-medium text-emerald-600">{{ $k['info'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- BARANG TERBARU + USER TERBARU --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- Barang Terbaru --}}
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">Barang Terbaru</h3>
                    <a href="{{ url('/admin/products') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">
                        Lihat Semua →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($barangTerbaru as $p)
                        @php $foto = $fotoBarang($p); @endphp
                        <div class="flex items-center gap-3 py-3">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-lg font-bold text-slate-400">
                                @if ($foto)
                                    <img src="{{ $foto }}" alt="{{ $p->name }}" class="h-full w-full object-cover"
                                         onerror="this.style.display='none'">
                                @else
                                    {{ strtoupper(substr($p->name, 0, 1)) }}
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-slate-900">{{ $p->name }}</p>
                                <p class="truncate text-sm text-slate-500">
                                    {{ $p->category?->name ?? '-' }} • Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex flex-col items-end gap-1">
                                <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $badge[$p->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $labelStatus[$p->status] ?? $p->status }}
                                </span>
                                <span class="text-xs text-slate-500">{{ $p->created_at?->diffForHumans() ?? '-' }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-400">Belum ada barang.</p>
                    @endforelse
                </div>
            </div>

            {{-- User Terbaru --}}
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">User Terbaru</h3>
                    <a href="{{ url('/admin/users') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">
                        Lihat Semua →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($latestUsers as $u)
                        <div class="flex items-center gap-3 py-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-700">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-slate-900">{{ $u->name }}</p>
                                <p class="truncate text-sm text-slate-500">
                                    {{ ucfirst($u->getRoleNames()->first() ?? '-') }}
                                </p>
                            </div>

                            <span class="text-xs text-slate-500">{{ $u->created_at?->diffForHumans() ?? '-' }}</span>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-slate-400">Belum ada pengguna.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- BARANG MENUNGGU VERIFIKASI --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900">Barang Menunggu Verifikasi</h3>
                <a href="{{ url('/admin/verifikasi') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">
                    Lihat Semua →
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($barangMenunggu as $b)
                    @php $foto = $fotoBarang($b); @endphp
                    <div class="flex flex-col gap-3 py-3 sm:flex-row sm:items-center">

                        <div class="flex min-w-0 flex-1 items-center gap-3">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-xl font-bold text-slate-400">
                                @if ($foto)
                                    <img src="{{ $foto }}" alt="{{ $b->name }}" class="h-full w-full object-cover"
                                         onerror="this.style.display='none'">
                                @else
                                    {{ strtoupper(substr($b->name, 0, 1)) }}
                                @endif
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-slate-900">{{ $b->name }}</p>
                                <p class="truncate text-sm text-slate-500">
                                    {{ $b->category?->name ?? '-' }} • Rp {{ number_format($b->price ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <p class="text-sm text-slate-500 sm:w-48">
                            Dari: <span class="font-semibold text-slate-800">{{ $b->penjual->name ?? '-' }}</span>
                        </p>

                        <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                            Menunggu
                        </span>

                        <div class="flex gap-2">
                            <a href="{{ url('/admin/products/' . $b->id) }}"
                               class="rounded-lg border border-blue-700 px-5 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                                Detail
                            </a>
                            <a href="{{ url('/admin/verifikasi') }}"
                               class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                                Verifikasi
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-400">
                        Tidak ada barang yang menunggu verifikasi.
                    </p>
                @endforelse
            </div>
        </div>

    </div>
</x-admin-layout>