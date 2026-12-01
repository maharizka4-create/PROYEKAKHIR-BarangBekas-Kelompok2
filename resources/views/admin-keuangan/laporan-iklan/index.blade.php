<x-admin-keuangan-layout
    title="Laporan Iklan - SEKENOVA"
    header="Laporan Iklan"
>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-blue-950">
                Laporan Iklan
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                Pantau aktivitas promosi, pembelian paket, dan pendapatan iklan SEKENOVA.
            </p>
        </div>

        {{-- STATISTIK IKLAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Total Iklan</p>
                <h2 class="text-3xl font-bold text-blue-950 mt-2">
                    {{ number_format($totalIklan, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Jumlah iklan tercatat</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Iklan Aktif</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ number_format($iklanAktif, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Iklan yang sedang berjalan</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Iklan Selesai</p>
                <h2 class="text-3xl font-bold text-amber-600 mt-2">
                    {{ number_format($iklanSelesai, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Promosi telah berakhir</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Total Pendapatan</p>
                <h2 class="text-2xl font-bold text-blue-700 mt-2">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Dari pembayaran yang sudah dibayar</p>
            </div>

        </div>

        {{-- STATISTIK PAKET --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="border-b border-slate-200"
                 style="padding: 20px 28px; min-height: 65px; display: flex; align-items: center;">
                <h3 class="text-lg font-bold text-blue-950">
                    Statistik Paket Iklan
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 p-6">

                <div class="rounded-xl bg-blue-50 border border-blue-100 p-5">
                    <p class="text-sm text-blue-700">Total Paket</p>
                    <h3 class="text-2xl font-bold text-blue-950 mt-2">
                        {{ number_format($totalPaket, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="rounded-xl bg-green-50 border border-green-100 p-5">
                    <p class="text-sm text-green-700">Paket Aktif</p>
                    <h3 class="text-2xl font-bold text-green-700 mt-2">
                        {{ number_format($paketAktif, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="rounded-xl bg-red-50 border border-red-100 p-5">
                    <p class="text-sm text-red-700">Paket Nonaktif</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2">
                        {{ number_format($paketNonaktif, 0, ',', '.') }}
                    </h3>
                </div>

            </div>
        </div>

        {{-- FILTER LAPORAN --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <div class="mb-5">
                <h3 class="text-lg font-bold text-blue-950">
                    Filter Laporan
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Pilih periode dan status untuk menyaring data iklan.
                </p>
            </div>

            <form action="{{ route('admin-keuangan.laporan-iklan.index') }}"
                  method="GET"
                  class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- TANGGAL DARI --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Dari
                    </label>

                    <input type="date"
                           name="dari"
                           value="{{ request('dari') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                {{-- TANGGAL SAMPAI --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Sampai
                    </label>

                    <input type="date"
                           name="sampai"
                           value="{{ request('sampai') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                {{-- STATUS IKLAN --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status Iklan
                    </label>

                    <select name="status"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <option value="">Semua Status</option>

                        <option value="menunggu_pembayaran" @selected(request('status') === 'menunggu_pembayaran')>
                            Menunggu Pembayaran
                        </option>

                        <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>
                            Menunggu Verifikasi
                        </option>

                        <option value="aktif" @selected(request('status') === 'aktif')>
                            Aktif
                        </option>

                        <option value="selesai" @selected(request('status') === 'selesai')>
                            Selesai
                        </option>

                        <option value="ditolak" @selected(request('status') === 'ditolak')>
                            Ditolak
                        </option>

                        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>
                            Dibatalkan
                        </option>

                    </select>
                </div>

                {{-- STATUS PEMBAYARAN --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status Pembayaran
                    </label>

                    <select name="payment_status"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <option value="">Semua Pembayaran</option>

                        <option value="menunggu_pembayaran" @selected(request('payment_status') === 'menunggu_pembayaran')>
                            Menunggu Pembayaran
                        </option>

                        <option value="dibayar" @selected(request('payment_status') === 'dibayar')>
                            Dibayar
                        </option>

                        <option value="ditolak" @selected(request('payment_status') === 'ditolak')>
                            Ditolak
                        </option>

                    </select>
                </div>

                {{-- TOMBOL FILTER RATA KANAN --}}
                <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end; align-items: center; gap: 12px; padding-top: 12px;">

                    <a href="{{ route('admin-keuangan.laporan-iklan.index') }}"
                       class="px-5 py-3 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 font-semibold transition">
                        Reset
                    </a>

                    <button type="submit"
                            style="background-color: #1d4ed8 !important; color: #ffffff !important;"
                            class="px-5 py-3 rounded-xl font-semibold transition hover:bg-blue-800">
                        Terapkan Filter
                    </button>

                </div>

            </form>
        </div>

        {{-- TABEL PEMBELIAN IKLAN --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="border-b border-slate-200"
                 style="padding: 20px 28px; min-height: 65px; display: flex; align-items: center;">
                <div>
                    <h3 class="text-lg font-bold text-blue-950">
                        Daftar Pembelian Iklan
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Riwayat pembelian dan aktivitas promosi pengguna.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left border-collapse">

                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="px-5 py-4 border border-slate-200">No</th>
                            <th class="px-5 py-4 border border-slate-200">Pengguna</th>
                            <th class="px-5 py-4 border border-slate-200">Produk</th>
                            <th class="px-5 py-4 border border-slate-200">Paket</th>
                            <th class="px-5 py-4 border border-slate-200">Harga</th>
                            <th class="px-5 py-4 border border-slate-200">Periode Iklan</th>
                            <th class="px-5 py-4 border border-slate-200">Status Iklan</th>
                            <th class="px-5 py-4 border border-slate-200">Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ads as $ad)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-5 py-4 border border-slate-200 text-slate-600">
                                    {{ $ads->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 border border-slate-200">
                                    <p class="font-semibold text-slate-800">
                                        {{ $ad->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 border border-slate-200 text-slate-700">
                                    {{ $ad->product_name }}
                                </td>

                                <td class="px-5 py-4 border border-slate-200 text-slate-700">
                                    {{ $ad->package_name }}

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $ad->duration_days }} Hari
                                    </p>
                                </td>

                                <td class="px-5 py-4 border border-slate-200 font-semibold text-slate-800 whitespace-nowrap">
                                    Rp{{ number_format($ad->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 border border-slate-200 text-slate-700 whitespace-nowrap">
                                    <p>
                                        Mulai: {{ $ad->starts_at?->format('d/m/Y') ?? '-' }}
                                    </p>
                                    <p class="mt-1">
                                        Akhir: {{ $ad->ends_at?->format('d/m/Y') ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 border border-slate-200">

                                    @if($ad->status === 'aktif')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Aktif
                                        </span>

                                    @elseif($ad->status === 'selesai')
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">
                                            Selesai
                                        </span>

                                    @elseif($ad->status === 'ditolak')
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Ditolak
                                        </span>

                                    @elseif($ad->status === 'dibatalkan')
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                            Dibatalkan
                                        </span>

                                    @elseif($ad->status === 'menunggu_verifikasi')
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                            Menunggu Verifikasi
                                        </span>

                                    @else
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif

                                </td>

                                <td class="px-5 py-4 border border-slate-200">

                                    @if($ad->payment_status === 'dibayar')
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Dibayar
                                        </span>

                                    @elseif($ad->payment_status === 'ditolak')
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Ditolak
                                        </span>

                                    @else
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="px-6 py-16 text-center border border-slate-200">

                                    <div class="text-4xl mb-3">📢</div>

                                    <h4 class="font-bold text-slate-800">
                                        Belum Ada Data Pembelian Iklan
                                    </h4>

                                    <p class="text-sm text-slate-500 mt-2">
                                        Data laporan akan muncul setelah pengguna melakukan pembelian iklan.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $ads->links() }}
            </div>

        </div>

        {{-- TABEL STATISTIK PAKET --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="border-b border-slate-200"
                 style="padding: 20px 28px; min-height: 65px; display: flex; align-items: center;">
                <div>
                    <h3 class="text-lg font-bold text-blue-950">
                        Laporan Statistik Paket
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan harga, durasi, dan jumlah pembelian setiap paket.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left border-collapse">

                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="px-6 py-4 border border-slate-200">No</th>
                            <th class="px-6 py-4 border border-slate-200">Nama Paket</th>
                            <th class="px-6 py-4 border border-slate-200">Durasi</th>
                            <th class="px-6 py-4 border border-slate-200">Harga</th>
                            <th class="px-6 py-4 border border-slate-200">Jumlah Pembelian</th>
                            <th class="px-6 py-4 border border-slate-200">Status Paket</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($packages as $package)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 border border-slate-200">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 border border-slate-200 font-semibold text-slate-800">
                                    {{ $package->name }}
                                </td>

                                <td class="px-6 py-4 border border-slate-200">
                                    {{ $package->duration_days }} Hari
                                </td>

                                <td class="px-6 py-4 border border-slate-200 font-semibold">
                                    Rp{{ number_format($package->price, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 border border-slate-200">
                                    {{ number_format($purchaseCounts->get($package->id, 0), 0, ',', '.') }} kali
                                </td>

                                <td class="px-6 py-4 border border-slate-200">

                                    @if($package->is_active)
                                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Nonaktif
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="px-6 py-12 text-center border border-slate-200">
                                    <p class="font-semibold text-slate-700">
                                        Belum ada paket iklan.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</x-admin-keuangan-layout>