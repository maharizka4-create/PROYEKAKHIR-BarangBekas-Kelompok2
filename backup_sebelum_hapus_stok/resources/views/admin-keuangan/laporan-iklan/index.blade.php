<x-admin-keuangan-layout
    title="Laporan Iklan - SEKENOVA"
    header="Laporan Iklan"
>
    <div class="space-y-6">

        {{-- JUDUL HALAMAN --}}
        <div>
            <h1 class="text-2xl font-bold text-blue-950">
                Laporan Pendapatan Iklan
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                Pantau pemasukan dari promosi produk SEKENOVA.
            </p>
        </div>

        {{-- FILTER TANGGAL --}}
        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm p-6">

            <form method="GET"
                  action="{{ route('admin-keuangan.laporan-iklan.index') }}"
                  class="flex flex-wrap items-end gap-4">

                <div class="flex-1 min-w-[180px]">
                    <label class="block text-sm font-semibold
                                  text-blue-950 mb-2">
                        Tanggal Mulai
                    </label>

                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ $tanggalMulai }}"
                           class="w-full border border-slate-300
                                  rounded-xl px-4 py-3 text-sm">
                </div>

                <div class="flex-1 min-w-[180px]">
                    <label class="block text-sm font-semibold
                                  text-blue-950 mb-2">
                        Tanggal Akhir
                    </label>

                    <input type="date"
                           name="tanggal_akhir"
                           value="{{ $tanggalAkhir }}"
                           class="w-full border border-slate-300
                                  rounded-xl px-4 py-3 text-sm">
                </div>

                <button type="submit"
                        style="background-color:#1d4ed8;color:#fff;"
                        class="px-6 py-3 rounded-xl text-sm
                               font-semibold hover:opacity-90">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin-keuangan.laporan-iklan.index') }}"
                   class="px-6 py-3 border border-slate-300
                          rounded-xl text-sm font-semibold
                          text-blue-950 hover:bg-slate-50">
                    Reset
                </a>
            </form>

            @if($errors->any())
                <p class="text-red-600 text-sm mt-3">
                    {{ $errors->first() }}
                </p>
            @endif
        </div>

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2
                    xl:grid-cols-4 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200
                        shadow-sm p-6">
                <p class="text-sm text-slate-600">
                    Total Pendapatan
                </p>
                <h2 class="text-2xl font-extrabold
                           text-blue-950 mt-3">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    Sesuai filter tanggal
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200
                        shadow-sm p-6">
                <p class="text-sm text-slate-600">
                    Transaksi Berhasil
                </p>
                <h2 class="text-3xl font-extrabold
                           text-green-600 mt-3">
                    {{ $transaksiBerhasil }}
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    Pembayaran terkonfirmasi
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200
                        shadow-sm p-6">
                <p class="text-sm text-slate-600">
                    Pendapatan Bulan Ini
                </p>
                <h2 class="text-2xl font-extrabold
                           text-blue-700 mt-3">
                    Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    Bulan berjalan, tanpa filter
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200
                        shadow-sm p-6">
                <p class="text-sm text-slate-600">
                    Menunggu Pembayaran
                </p>
                <h2 class="text-3xl font-extrabold
                           text-amber-600 mt-3">
                    {{ $menungguPembayaran }}
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    Seluruh pengajuan belum lunas
                </p>
            </div>
        </div>

        {{-- REKAP BERDASARKAN PAKET --}}
        <div class="bg-white rounded-2xl border
                    border-slate-200 shadow-sm overflow-hidden">

        <div class="px-7 py-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-blue-950">
                Pendapatan Berdasarkan Paket
            </h2>

            <p class="text-sm text-slate-500 mt-3">
                Rekap transaksi paket promosi yang sudah dibayar.
            </p>
        </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-sm">
                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="w-[40%] px-6 py-4 text-left">
                                Paket
                            </th>

                            <th class="w-[20%] px-6 py-4 text-left">
                                Durasi
                            </th>

                            <th class="w-[20%] px-6 py-4 text-center">
                                Transaksi
                            </th>

                            <th class="w-[20%] px-6 py-4 text-right">
                                Pendapatan
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        @forelse($rekapPaket as $paket)
                            <tr class="hover:bg-blue-50/40">
                                <td class="px-5 py-4 font-semibold text-blue-950">
                                    {{ $paket->package_name }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $paket->duration_days }} Hari
                                </td>
                                <td class="px-5 py-4 text-center">
                                    {{ $paket->jumlah_transaksi }}
                                </td>
                                <td class="px-5 py-4 text-right
                                           font-bold text-blue-950">
                                    Rp{{ number_format($paket->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="px-6" style="padding-top: 28px; padding-bottom: 44px; text-align: center;">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-blue-50
                                                    flex items-center justify-center text-blue-600">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <path d="M7 14l3-3 3 2 4-5"/>
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-blue-950 text-sm">
                                            Belum Ada Pendapatan
                                        </p>
                                        <p class="text-xs text-slate-500 text-center">
                                            Data pendapatan akan muncul setelah pembayaran iklan dikonfirmasi.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RIWAYAT PEMBAYARAN --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-7 py-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-blue-950">
                Riwayat Pembayaran Iklan
            </h2>

            <p class="text-sm text-slate-500 mt-3">
                Daftar pembayaran promosi yang telah dikonfirmasi.
            </p>
        </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-sm">

                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="px-5 py-4 text-left">No</th>
                            <th class="px-5 py-4 text-left">Tanggal</th>
                            <th class="px-5 py-4 text-left">Pengguna</th>
                            <th class="px-5 py-4 text-left">Produk</th>
                            <th class="px-5 py-4 text-left">Paket</th>
                            <th class="px-5 py-4 text-right">Nominal</th>
                            <th class="px-5 py-4 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        @forelse($riwayat as $item)
                            <tr class="hover:bg-blue-50/40">
                                <td class="px-5 py-4">
                                    {{ $riwayat->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($item->paid_at)->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $item->nama_pengguna ?? 'Pengguna tidak tersedia' }}
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ $item->product_name }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $item->package_name }}
                                    <div class="text-xs text-slate-500">
                                        {{ $item->duration_days }} hari
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-right
                                           font-semibold text-blue-950">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex px-3 py-1
                                                 rounded-full bg-green-100
                                                 text-green-700 text-xs
                                                 font-semibold">
                                        Lunas
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <p class="font-semibold text-blue-950 text-sm">
                                            Belum Ada Riwayat Pembayaran
                                        </p>

                                        <p class="text-xs text-slate-500">
                                            Transaksi iklan yang sudah dikonfirmasi akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            @if($riwayat->hasPages())
                <div class="px-6 py-5 border-t border-slate-200">
                    {{ $riwayat->links() }}
                </div>
            @endif
        </div>

        <div class="mt-8 bg-blue-50 border border-blue-200
                    rounded-2xl p-6">
            <p class="text-sm text-blue-900 leading-relaxed">
                <strong>Catatan:</strong>
                Pendapatan iklan hanya dihitung setelah pembayaran
                dikonfirmasi oleh Admin Keuangan. Pengajuan yang masih
                menunggu pembayaran tidak menambah pendapatan.
                Nilai transaksi jual beli barang tidak termasuk
                pendapatan promosi SEKENOVA.
            </p>
        </div>

    </div>
</x-admin-keuangan-layout>