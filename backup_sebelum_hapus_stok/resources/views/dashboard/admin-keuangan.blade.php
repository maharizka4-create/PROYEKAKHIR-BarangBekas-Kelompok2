<x-admin-keuangan-layout header="Financial Dashboard">

    @php
        // Data statistik dashboard
        $jumlahTransaksi = $totalTransaksi ?? 0;
        $jumlahMenunggu = $menungguPembayaran ?? 0;
        $jumlahBerhasil = $transaksiBerhasil ?? 0;

        // Gunakan nama variabel yang sesuai dengan DashboardController
        $nilaiTransaksi = $totalPendapatan ?? $totalNilaiTransaksi ?? $pendapatan ?? 0;

        // Data transaksi terbaru
        $dataTransaksi = $transaksiTerbaru
            ?? $latestTransactions
            ?? $latestOrders
            ?? collect();
    @endphp

    {{-- JUDUL DASHBOARD --}}
    <div class="mb-7">
        <h1 class="text-2xl font-bold text-slate-900">
            Financial Dashboard
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola pembayaran dan keuangan SEKENOVA di sini.
        </p>
    </div>


    {{-- STATISTIK KEUANGAN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

        {{-- TOTAL TRANSAKSI --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Transaksi
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900 mt-3">
                        {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-4">
                        Seluruh pesanan yang tercatat
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-100
                            text-blue-700 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M7 8h10M7 12h10M7 16h5"/>
                    </svg>

                </div>
            </div>
        </div>


        {{-- MENUNGGU PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Menunggu Pembayaran
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900 mt-3">
                        {{ number_format($jumlahMenunggu, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-4">
                        Pesanan yang belum dibayar
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-100
                            text-amber-600 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>

                </div>
            </div>
        </div>


        {{-- TRANSAKSI BERHASIL --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Transaksi Berhasil
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900 mt-3">
                        {{ number_format($jumlahBerhasil, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-4">
                        Pesanan yang sudah dibayar atau diproses
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-100
                            text-green-600 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>

                </div>
            </div>
        </div>


        {{-- TOTAL NILAI TRANSAKSI --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Nilai Transaksi
                    </p>

                    <h2 class="text-3xl font-bold text-blue-900 mt-3">
                        Rp{{ number_format($nilaiTransaksi, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-4">
                        Akumulasi nilai pesanan yang berhasil
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-100
                            text-blue-700 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                    </svg>

                </div>
            </div>
        </div>

    </div>


    {{-- MENU PENGELOLAAN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">

        {{-- KELOLA PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex justify-between items-start">

                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Kelola Pembayaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Periksa dan kelola transaksi pembayaran pembeli.
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-100
                            text-blue-700 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <path d="M2 10h20M6 15h4"/>
                    </svg>

                </div>

            </div>

            <a href="{{ route('admin-keuangan.pembayaran.index') }}"
               class="inline-flex items-center gap-2 mt-6
                      text-sm font-bold text-blue-700 hover:text-blue-900">

                Buka pembayaran
                <span>→</span>

            </a>

        </div>


        {{-- PENGELOLAAN IKLAN --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-6">

            <div class="flex justify-between items-start">

                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Pengelolaan Iklan
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Paket promosi dan pembayaran iklan akan dikelola
                        melalui fitur ini.
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-indigo-100
                            text-indigo-700 flex items-center justify-center">

                    <svg class="w-6 h-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <path d="M3 11v2a2 2 0 002 2h2l8 5V4l-8 5H5a2 2 0 00-2 2z"/>
                        <path d="M17 9a5 5 0 010 6"/>
                    </svg>

                </div>

            </div>

            <span class="inline-block mt-6 px-3 py-1 rounded-full
                         bg-indigo-50 text-indigo-700 text-xs font-semibold">
                Dalam pengembangan
            </span>

        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm
                overflow-hidden">

        <div class="p-6 flex flex-col sm:flex-row
                    sm:items-center sm:justify-between gap-3">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Transaksi Terbaru
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan pesanan terbaru SEKENOVA.
                </p>
            </div>

            <a href="{{ route('admin-keuangan.pembayaran.index') }}"
               class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                Lihat pembayaran →
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">ID Pesanan</th>
                        <th class="px-6 py-4 font-semibold">Pembeli</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Total</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($dataTransaksi as $transaksi)

                        @php
                            $status = $transaksi->status ?? '-';

                            $statusClass = match ($status) {
                                'dibayar', 'dikirim', 'selesai' =>
                                    'bg-green-50 text-green-700',
                                'menunggu_pembayaran' =>
                                    'bg-amber-50 text-amber-700',
                                'dibatalkan' =>
                                    'bg-red-50 text-red-700',
                                default =>
                                    'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                #{{ $transaksi->id }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $transaksi->user->name
                                    ?? $transaksi->pembeli->name
                                    ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $transaksi->created_at
                                    ? $transaksi->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                Rp{{ number_format($transaksi->total_harga ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 rounded-full
                                             text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-6 py-12 text-center text-slate-500">

                                Belum ada transaksi terbaru.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-admin-keuangan-layout>