<x-admin-keuangan-layout
    title="Verifikasi Iklan - SEKENOVA"
    header="Verifikasi Pembayaran Iklan"
>
    <style>
        .ads-verification-table {
            border-collapse: collapse;
            width: 100%;
        }

        .ads-verification-table th {
            padding: 16px 18px !important;
            vertical-align: middle;
            white-space: nowrap;
        }

        .ads-verification-table td {
            padding: 20px 18px !important;
            vertical-align: middle;
            line-height: 1.6;
        }

        .ads-verification-table td:nth-child(4) {
            min-width: 145px;
        }

        .ads-verification-table td:nth-child(5) {
            min-width: 115px;
            white-space: nowrap;
        }

        .ads-verification-table td:nth-child(6) {
            min-width: 245px;
        }

        .ads-verification-table td:nth-child(7) {
            min-width: 205px;
        }

        .ads-verification-table td:nth-child(8) {
            min-width: 180px;
        }

        .ads-verification-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }
    </style>

    <div class="space-y-6">

        {{-- ========================================= --}}
        {{-- HEADER --}}
        {{-- ========================================= --}}

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-950">
                    Verifikasi Pembayaran Iklan
                </h1>

                <p class="text-sm text-slate-600 mt-1">
                    Kelola pembayaran simulasi dan pantau antrean promosi produk.
                </p>

                <p class="text-xs text-blue-700 mt-2 font-semibold">
                    Mode Simulasi Proyek Akhir SEKENOVA
                </p>
            </div>

            <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
               style="background-color:#1d4ed8;color:#ffffff;"
               class="inline-flex items-center justify-center gap-2
                      font-semibold px-5 py-3 rounded-xl shadow-sm
                      hover:opacity-90 transition">
                Kelola Paket Iklan
            </a>
        </div>

        {{-- ========================================= --}}
        {{-- NOTIFIKASI --}}
        {{-- ========================================= --}}

        @if(session('error'))
            <div class="bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- ========================================= --}}
        {{-- RINGKASAN STATUS IKLAN --}}
        {{-- ========================================= --}}

        @php
            $totalPengajuan = $ads->total();

            $menungguPembayaran = collect($ads->items())
                ->where('status', 'menunggu_pembayaran')
                ->count();

            $antrean = collect($ads->items())
                ->where('status', 'menunggu_verifikasi')
                ->count();

            $aktif = collect($ads->items())
                ->where('status', 'aktif')
                ->count();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- TOTAL PENGAJUAN --}}
            <div class="bg-white border border-slate-200
                        rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-blue-950">
                    Total Pengajuan
                </p>

                <h2 class="text-3xl font-bold text-blue-950 mt-2">
                    {{ $totalPengajuan }}
                </h2>
            </div>

            {{-- MENUNGGU PEMBAYARAN --}}
            <div class="bg-white border border-slate-200
                        rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-blue-950">
                    Menunggu Pembayaran
                </p>

                <h2 class="text-3xl font-bold text-amber-600 mt-2">
                    {{ $menungguPembayaran }}
                </h2>
            </div>

            {{-- DALAM ANTREAN --}}
            <div class="bg-white border border-slate-200
                        rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-blue-950">
                    Dalam Antrean
                </p>

                <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $antrean }}
                </h2>
            </div>

            {{-- IKLAN AKTIF --}}
            <div class="bg-white border border-slate-200
                        rounded-2xl p-6 shadow-sm">

                <p class="text-sm text-blue-950">
                    Iklan Aktif
                </p>

                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $aktif }}
                </h2>
            </div>

        </div>

        {{-- ========================================= --}}
        {{-- TABEL VERIFIKASI IKLAN --}}
        {{-- ========================================= --}}

        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm overflow-hidden">

            <div class="px-7 py-6 border-b border-slate-200">

                <h2 class="text-lg font-bold text-blue-950">
                    Daftar Pengajuan Iklan
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Verifikasi pembayaran simulasi yang diajukan User.
                    Seluruh transaksi digunakan untuk demonstrasi proyek akhir SEKENOVA.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1150px] table-auto
                              text-sm ads-verification-table">

                    <thead class="bg-blue-50 text-blue-950">

                        <tr class="border-b border-slate-200">

                            <th class="text-left">No</th>

                            <th class="text-left">Produk</th>

                            <th class="text-left">Penjual</th>

                            <th class="text-left">Paket</th>

                            <th class="text-left">Harga</th>

                            <th class="text-left">Pembayaran</th>

                            <th class="text-left">Status Iklan</th>

                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        @forelse($ads as $ad)

                            @php
                                $sellerName = data_get($ad, 'seller_name')
                                    ?? data_get($ad, 'user.name')
                                    ?? 'Pengguna tidak tersedia';

                                $sudahSimulasi =
                                    $ad->transfer_reported_at !== null
                                    && $ad->transfer_method === 'simulasi';

                                $statusLabel = match($ad->status) {
                                    'aktif' => 'Aktif',
                                    'menunggu_verifikasi' => 'Dalam Antrean',
                                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                    'selesai' => 'Selesai',
                                    default => ucwords(
                                        str_replace('_', ' ', $ad->status)
                                    )
                                };

                                $statusClass = match($ad->status) {
                                    'aktif' => 'bg-green-100 text-green-700',
                                    'menunggu_verifikasi' => 'bg-indigo-100 text-indigo-700',
                                    'menunggu_pembayaran' => 'bg-amber-100 text-amber-700',
                                    'selesai' => 'bg-slate-100 text-slate-600',
                                    default => 'bg-slate-100 text-slate-600'
                                };
                            @endphp

                            <tr class="hover:bg-blue-50/40 transition">

                                {{-- NOMOR --}}
                                <td class="text-slate-600">
                                    {{ $ads->firstItem() + $loop->index }}
                                </td>

                                {{-- PRODUK --}}
                                <td>
                                    <p class="font-semibold text-blue-950">
                                        {{ $ad->product_name }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        Pengajuan #{{ $ad->id }}
                                    </p>
                                </td>

                                {{-- PENJUAL --}}
                                <td class="text-slate-700">
                                    {{ $sellerName }}
                                </td>

                                {{-- PAKET --}}
                                <td>
                                    <p class="font-semibold text-blue-950">
                                        {{ $ad->package_name }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $ad->duration_days }} Hari
                                    </p>
                                </td>

                                {{-- HARGA --}}
                                <td class="font-semibold text-blue-950 whitespace-nowrap">
                                    Rp{{ number_format($ad->price, 0, ',', '.') }}
                                </td>

                                {{-- ================================= --}}
                                {{-- STATUS PEMBAYARAN SIMULASI --}}
                                {{-- ================================= --}}

                                <td>

                                    @if($ad->payment_status === 'lunas')

                                        <span class="inline-flex px-3 py-1
                                                     rounded-full bg-green-100
                                                     text-green-700 text-xs
                                                     font-semibold">
                                            Lunas (Simulasi)
                                        </span>

                                        @if($ad->paid_at)
                                            <p class="text-xs text-slate-500 mt-2">
                                                Dikonfirmasi:
                                                {{ \Illuminate\Support\Carbon::parse($ad->paid_at)->format('d/m/Y H:i') }}
                                            </p>
                                        @endif

                                    @elseif($sudahSimulasi)

                                        <span class="inline-flex px-3 py-1
                                                     rounded-full bg-indigo-100
                                                     text-indigo-700 text-xs
                                                     font-semibold">
                                            Simulasi Dilaporkan
                                        </span>

                                        <div class="text-xs text-slate-600 mt-3 space-y-1">

                                            <p>
                                                <span class="font-semibold">
                                                    Metode:
                                                </span>
                                                Simulasi
                                            </p>

                                            <p>
                                                <span class="font-semibold">
                                                    Referensi:
                                                </span>
                                                {{ $ad->transfer_reference ?: '-' }}
                                            </p>

                                            <p>
                                                <span class="font-semibold">
                                                    Waktu:
                                                </span>
                                                {{ \Illuminate\Support\Carbon::parse($ad->transfer_reported_at)->format('d/m/Y H:i') }}
                                            </p>

                                        </div>

                                    @else

                                        <span class="inline-flex px-3 py-1
                                                     rounded-full bg-amber-100
                                                     text-amber-700 text-xs
                                                     font-semibold">
                                            Belum Simulasi
                                        </span>

                                        <p class="text-xs text-slate-500 mt-2">
                                            Menunggu tindakan User
                                        </p>

                                    @endif

                                </td>

                                {{-- ================================= --}}
                                {{-- STATUS IKLAN --}}
                                {{-- ================================= --}}

                                <td>

                                    <span class="inline-flex px-3 py-1
                                                 rounded-full text-xs
                                                 font-semibold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    @if($ad->starts_at && $ad->ends_at)

                                        <div class="text-xs text-slate-500
                                                    mt-2 leading-5">

                                            <div>
                                                Mulai:
                                                {{ \Illuminate\Support\Carbon::parse($ad->starts_at)->format('d/m/Y H:i') }}
                                            </div>

                                            <div>
                                                Berakhir:
                                                {{ \Illuminate\Support\Carbon::parse($ad->ends_at)->format('d/m/Y H:i') }}
                                            </div>

                                        </div>

                                    @endif

                                </td>

                                {{-- ================================= --}}
                                {{-- AKSI ADMIN KEUANGAN --}}
                                {{-- ================================= --}}

                                <td class="text-center">

                                    @if(
                                        $ad->status === 'menunggu_pembayaran'
                                        && $sudahSimulasi
                                    )

                                        <form
                                            method="POST"
                                            action="{{ route('admin-keuangan.verifikasi-iklan.confirm', $ad->id) }}"
                                            class="space-y-3"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <label class="flex items-start
                                                          gap-2 text-left
                                                          text-xs text-slate-600">

                                                <input
                                                    type="checkbox"
                                                    name="payment_confirmed"
                                                    value="1"
                                                    required
                                                    class="mt-0.5 rounded
                                                           border-slate-300"
                                                >

                                                <span>
                                                    Saya sudah memeriksa
                                                    pembayaran simulasi ini.
                                                </span>

                                            </label>

                                            <button
                                                type="submit"
                                                style="background-color:#1d4ed8;color:#ffffff;"
                                                class="w-full px-4 py-2
                                                       rounded-lg text-xs
                                                       font-semibold
                                                       hover:opacity-90 transition"
                                                onclick="return confirm('Konfirmasi pembayaran simulasi ini?')"
                                            >
                                                Konfirmasi Simulasi
                                            </button>

                                        </form>

                                    @elseif($ad->status === 'menunggu_pembayaran')

                                        <span class="text-xs font-semibold
                                                     text-amber-700">
                                            Menunggu Simulasi User
                                        </span>

                                    @elseif($ad->status === 'aktif')

                                        <span class="text-xs font-semibold
                                                     text-green-700">
                                            Sedang Tayang
                                        </span>

                                    @elseif($ad->status === 'menunggu_verifikasi')

                                        <span class="text-xs font-semibold
                                                     text-indigo-700">
                                            Menunggu Slot
                                        </span>

                                    @else

                                        <span class="text-xs text-slate-500">
                                            Tidak Ada Aksi
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="px-6 py-16 text-center">

                                    <div class="flex flex-col
                                                items-center gap-3">

                                        <div class="w-14 h-14 rounded-2xl
                                                    bg-blue-50 flex
                                                    items-center
                                                    justify-center text-2xl">
                                            📢
                                        </div>

                                        <p class="font-semibold text-blue-950">
                                            Belum Ada Pengajuan Iklan
                                        </p>

                                        <p class="text-sm text-slate-500">
                                            Pengajuan promosi dari pengguna
                                            akan muncul di sini.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if($ads->hasPages())

                <div class="px-6 py-5 border-t border-slate-200">
                    {{ $ads->links() }}
                </div>

            @endif

        </div>

        {{-- ========================================= --}}
        {{-- INFORMASI SISTEM PROMOSI --}}
        {{-- ========================================= --}}

        <div class="bg-blue-50 border border-blue-200
                    rounded-2xl p-5">

            <h3 class="font-bold text-blue-950">
                Informasi Sistem Promosi
            </h3>

            <p class="text-sm text-blue-800 mt-2 leading-relaxed">
                SEKENOVA membatasi maksimal 3 iklan aktif
                secara bersamaan. Jika seluruh slot terisi,
                iklan yang sudah dikonfirmasi pembayarannya
                akan masuk antrean otomatis.

                Durasi promosi dihitung sejak iklan mulai
                tayang, bukan sejak pembayaran simulasi.
            </p>

            <p class="text-xs text-blue-700 mt-3">
                Seluruh pembayaran dan pendapatan iklan
                merupakan data simulasi proyek akhir.
            </p>

        </div>

    </div>

</x-admin-keuangan-layout>