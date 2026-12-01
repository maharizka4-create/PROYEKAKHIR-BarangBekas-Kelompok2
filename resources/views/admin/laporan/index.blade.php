
<x-admin-layout>
    <x-slot name="header">
        <h2>Laporan Transaksi</h2>
        <p>Pantau seluruh pesanan dan pendapatan SEKENOVA.</p>
    </x-slot>

    @php
        $label = [
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'dibayar' => 'Dibayar',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $warna = [
            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
            'dibayar' => 'bg-blue-100 text-blue-800',
            'dikirim' => 'bg-purple-100 text-purple-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <style>
        .paging p { display: none; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-area { box-shadow: none !important; }
        }
    </style>

    <div class="space-y-6">

        {{-- FILTER LAPORAN --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="bg-blue-900 px-5 py-3.5 text-white">
                <h3 class="font-semibold">Filter Laporan</h3>
                <p class="mt-1 text-xs text-blue-100">
                    Atur periode dan status transaksi.
                </p>
            </div>

            <form method="GET" class="flex flex-col gap-4 p-5 lg:flex-row lg:items-end">
                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Dari tanggal
                    </label>
                    <input type="date" name="dari"
                           value="{{ request('dari') }}"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Sampai tanggal
                    </label>
                    <input type="date" name="sampai"
                           value="{{ request('sampai') }}"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Status transaksi
                    </label>
                    <select name="status"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua status</option>
                        @foreach ($label as $key => $value)
                            <option value="{{ $key }}" @selected(request('status') === $key)>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap gap-2 no-print">
                    <button type="submit"
                            class="rounded-xl bg-blue-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-900">
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="rounded-xl border border-blue-700 px-5 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                        Reset
                    </a>

                    <button type="button" onclick="window.print()"
                            class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cetak
                    </button>
                </div>
            </form>
        </div>

        <div class="print-area space-y-6">

            {{-- RINGKASAN LAPORAN --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
                <div class="flex items-center justify-between bg-blue-900 px-5 py-3.5 text-white">
                    <div>
                        <h3 class="font-semibold">Ringkasan Laporan</h3>
                        <p class="mt-1 text-xs text-blue-100">
                            Informasi jumlah pesanan dan pendapatan.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-slate-900">
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Keterangan</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white hover:bg-blue-50">
                                <td class="border border-blue-200 px-4 py-3 font-medium">Jumlah pesanan</td>
                                <td class="border border-blue-200 px-4 py-3 font-semibold">
                                    {{ $jumlahPesanan }} pesanan
                                </td>
                            </tr>
                            <tr class="bg-blue-50/50 hover:bg-blue-50">
                                <td class="border border-blue-200 px-4 py-3 font-medium">Total pendapatan (sudah dibayar)</td>
                                <td class="border border-blue-200 px-4 py-3 font-bold text-blue-800">
                                    Rp {{ number_format($pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- REKAP STATUS --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
                <div class="bg-blue-900 px-5 py-3.5 text-white">
                    <h3 class="font-semibold">Rekap Status Transaksi</h3>
                    <p class="mt-1 text-xs text-blue-100">
                        Jumlah transaksi berdasarkan status.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-slate-900">
                                <th class="border border-blue-200 px-4 py-3 font-semibold">No</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Status</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Jumlah transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($label as $key => $value)
                                <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} hover:bg-blue-50">
                                    <td class="border border-blue-200 px-4 py-3 text-slate-500">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="border border-blue-200 px-4 py-3">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$key] }}">
                                            {{ $value }}
                                        </span>
                                    </td>
                                    <td class="border border-blue-200 px-4 py-3 font-semibold">
                                        {{ $perStatus[$key] ?? 0 }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- DAFTAR TRANSAKSI --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
                <div class="flex items-center justify-between bg-blue-900 px-5 py-3.5 text-white">
                    <div>
                        <h3 class="font-semibold">Daftar Transaksi</h3>
                        <p class="mt-1 text-xs text-blue-100">
                            Riwayat pesanan berdasarkan filter yang dipilih.
                        </p>
                    </div>
                    <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                        Total: {{ $orders->total() }} Transaksi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-slate-900">
                                <th class="border border-blue-200 px-3 py-3 text-center font-semibold">No</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Kode</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Tanggal</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Pembeli</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Barang</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Total</th>
                                <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($orders as $o)
                                <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} text-slate-900 transition hover:bg-blue-50">
                                    <td class="border border-blue-200 px-3 py-3 text-center text-slate-500">
                                        {{ $orders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="whitespace-nowrap border border-blue-200 px-4 py-3 font-semibold text-blue-800">
                                        {{ $o->kode }}
                                    </td>

                                    <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-slate-600">
                                        {{ $o->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="border border-blue-200 px-4 py-3 font-medium">
                                        {{ $o->pembeli->name ?? '-' }}
                                    </td>

                                    <td class="border border-blue-200 px-4 py-3">
                                        <div class="min-w-36 space-y-1">
                                            @foreach ($o->items as $item)
                                                <div class="text-slate-700">
                                                    {{ $item->nama_barang }}
                                                    <span class="font-semibold text-blue-800">
                                                        x{{ $item->jumlah }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap border border-blue-200 px-4 py-3 font-semibold">
                                        Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-center">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$o->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $label[$o->status] ?? ucfirst(str_replace('_', ' ', $o->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border border-blue-200 px-4 py-10 text-center text-slate-400">
                                        Tidak ada transaksi yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-blue-200 px-5 py-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                    <span>
                        Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
                        dari {{ $orders->total() }} data
                    </span>
                    <div class="paging no-print">
                        {{ $orders->links() }}
                    </div>
                </div>

                <div class="hidden print:block border-t border-blue-200 px-5 py-3 text-sm text-slate-600">
                    Dicetak pada {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
