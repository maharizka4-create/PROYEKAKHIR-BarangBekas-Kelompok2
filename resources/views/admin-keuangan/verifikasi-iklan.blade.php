
<x-admin-keuangan-layout
    title="Verifikasi Iklan - SEKENOVA"
    header="Verifikasi Pembayaran Iklan"
>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-950">
                    Verifikasi Pembayaran Iklan
                </h1>

                <p class="text-sm text-slate-600 mt-1">
                    Periksa bukti pembayaran QRIS dari penjual sebelum menyetujui iklan.
                </p>

                <p class="text-xs text-blue-700 mt-2 font-semibold">
                    Sistem Pembayaran QRIS SEKENOVA
                </p>
            </div>

            <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
               style="background-color:#1d4ed8;color:#ffffff;"
               class="inline-flex items-center justify-center font-semibold px-5 py-3 rounded-xl shadow-sm hover:opacity-90 transition">
                Kelola Paket Iklan
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- RINGKASAN --}}
        @php
            $menungguPembayaran = $ads->getCollection()
                ->where('status', 'menunggu_pembayaran')
                ->count();

            $menungguVerifikasi = $ads->getCollection()
                ->filter(fn($ad) =>
                    $ad->status === 'menunggu_pembayaran'
                    && $ad->transfer_reported_at !== null
                    && $ad->transfer_method === 'qris'
                )
                ->count();

            $antrean = $ads->getCollection()
                ->where('status', 'menunggu_verifikasi')
                ->count();

            $aktif = $ads->getCollection()
                ->where('status', 'aktif')
                ->count();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-600">Total Pengajuan</p>
                <h2 class="text-3xl font-bold text-blue-950 mt-2">
                    {{ $ads->total() }}
                </h2>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-600">Menunggu Pembayaran</p>
                <h2 class="text-3xl font-bold text-amber-600 mt-2">
                    {{ $menungguPembayaran }}
                </h2>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-600">Perlu Verifikasi</p>
                <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $menungguVerifikasi }}
                </h2>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-600">Iklan Aktif</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $aktif }}
                </h2>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-bold text-blue-950">
                    Daftar Pengajuan Iklan
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Periksa bukti QRIS sebelum menyetujui atau menolak pembayaran.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1200px] text-sm">

                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="text-left px-5 py-4">No</th>
                            <th class="text-left px-5 py-4">Produk</th>
                            <th class="text-left px-5 py-4">Penjual</th>
                            <th class="text-left px-5 py-4">Paket</th>
                            <th class="text-left px-5 py-4">Harga</th>
                            <th class="text-left px-5 py-4">Pembayaran</th>
                            <th class="text-left px-5 py-4">Status Iklan</th>
                            <th class="text-center px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        @forelse($ads as $ad)

                            @php
                                $sudahUpload =
                                    $ad->transfer_reported_at !== null
                                    && $ad->transfer_method === 'qris'
                                    && !empty($ad->bukti_pembayaran);

                                $statusLabel = match($ad->status) {
                                    'aktif' => 'Aktif',
                                    'menunggu_verifikasi' => 'Dalam Antrean',
                                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak',
                                    default => ucwords(str_replace('_', ' ', $ad->status))
                                };

                                $statusClass = match($ad->status) {
                                    'aktif' => 'bg-green-100 text-green-700',
                                    'menunggu_verifikasi' => 'bg-indigo-100 text-indigo-700',
                                    'menunggu_pembayaran' => 'bg-amber-100 text-amber-700',
                                    'ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-600'
                                };
                            @endphp

                            <tr class="hover:bg-blue-50/40">

                                <td class="px-5 py-5 text-slate-600">
                                    {{ $ads->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-5">
                                    <p class="font-semibold text-blue-950">
                                        {{ $ad->product_name }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Pengajuan #{{ $ad->id }}
                                    </p>
                                </td>

                                <td class="px-5 py-5 text-slate-700">
                                    {{ $ad->user->name ?? 'Pengguna tidak tersedia' }}
                                </td>

                                <td class="px-5 py-5">
                                    <p class="font-semibold text-blue-950">
                                        {{ $ad->package_name }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $ad->duration_days }} Hari
                                    </p>
                                </td>

                                <td class="px-5 py-5 font-semibold text-blue-950 whitespace-nowrap">
                                    Rp{{ number_format($ad->price, 0, ',', '.') }}
                                </td>

                                {{-- PEMBAYARAN --}}
                                <td class="px-5 py-5">

                                    @if($ad->payment_status === 'dibayar')

                                        <span class="inline-flex px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                            Lunas
                                        </span>

                                        @if($ad->paid_at)
                                            <p class="text-xs text-slate-500 mt-2">
                                                {{ \Illuminate\Support\Carbon::parse($ad->paid_at)->format('d/m/Y H:i') }}
                                            </p>
                                        @endif

                                    @elseif($sudahUpload)

                                        <span class="inline-flex px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-semibold">
                                            Bukti QRIS Dikirim
                                        </span>

                                        <div class="mt-2 text-xs text-slate-600 space-y-1">
                                            <p>
                                                Pengirim:
                                                {{ $ad->transfer_sender_name ?: '-' }}
                                            </p>
                                            <p>
                                                Metode: QRIS
                                            </p>
                                            <p>
                                                {{ \Illuminate\Support\Carbon::parse($ad->transfer_reported_at)->format('d/m/Y H:i') }}
                                            </p>
                                        </div>

                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('supabase')->url($ad->bukti_pembayaran) }}"
                                           target="_blank"
                                           class="inline-block mt-3 text-blue-700 font-semibold underline">
                                            Lihat Bukti Pembayaran
                                        </a>

                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('supabase')->url($ad->bukti_pembayaran) }}"
                                            alt="Bukti pembayaran QRIS"
                                            class="mt-3 w-32 h-32 object-cover rounded-xl border border-slate-200"
                                        >

                                    @elseif($ad->payment_status === 'ditolak')

                                        <span class="inline-flex px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                            Pembayaran Ditolak
                                        </span>

                                        <p class="text-xs text-slate-500 mt-2">
                                            Menunggu unggahan ulang dari penjual.
                                        </p>

                                    @else

                                        <span class="inline-flex px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                            Belum Dibayar
                                        </span>

                                        <p class="text-xs text-slate-500 mt-2">
                                            Menunggu pembayaran penjual.
                                        </p>

                                    @endif

                                </td>

                                {{-- STATUS IKLAN --}}
                                <td class="px-5 py-5">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    @if($ad->starts_at && $ad->ends_at)
                                        <div class="text-xs text-slate-500 mt-2 leading-5">
                                            Mulai:
                                            {{ \Illuminate\Support\Carbon::parse($ad->starts_at)->format('d/m/Y H:i') }}
                                            <br>
                                            Berakhir:
                                            {{ \Illuminate\Support\Carbon::parse($ad->ends_at)->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-5 text-center">

                                    @if(
                                        $ad->status === 'menunggu_pembayaran'
                                        && $sudahUpload
                                        && $ad->payment_status === 'menunggu_pembayaran'
                                    )

                                        <div class="space-y-3">

                                            <form method="POST"
                                                  action="{{ route('admin-keuangan.verifikasi-iklan.confirm', $ad->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menyetujui pembayaran QRIS ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <label class="flex items-start gap-2 text-left text-xs text-slate-600 mb-2">
                                                    <input
                                                        type="checkbox"
                                                        name="payment_confirmed"
                                                        value="1"
                                                        required
                                                        class="mt-0.5 rounded border-slate-300"
                                                    >
                                                    <span>
                                                        Saya sudah memeriksa bukti QRIS.
                                                    </span>
                                                </label>

                                                <button type="submit"
                                                        style="background-color:#15803d;color:white;"
                                                        class="w-full px-3 py-2 rounded-lg text-xs font-semibold hover:opacity-90">
                                                    Setujui Pembayaran
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin-keuangan.verifikasi-iklan.reject', $ad->id) }}"
                                                  onsubmit="return confirm('Tolak bukti pembayaran ini? Penjual harus mengunggah ulang.')">

                                                @csrf
                                                @method('PATCH')

                                                <label class="flex items-start gap-2 text-left text-xs text-slate-600 mb-2">
                                                    <input
                                                        type="checkbox"
                                                        name="payment_rejected"
                                                        value="1"
                                                        required
                                                        class="mt-0.5 rounded border-slate-300"
                                                    >
                                                    <span>
                                                        Saya yakin bukti pembayaran tidak valid.
                                                    </span>
                                                </label>

                                                <button type="submit"
                                                        style="background-color:#dc2626;color:white;"
                                                        class="w-full px-3 py-2 rounded-lg text-xs font-semibold hover:opacity-90">
                                                    Tolak Pembayaran
                                                </button>
                                            </form>

                                        </div>

                                    @elseif($ad->status === 'menunggu_pembayaran' && !$sudahUpload)

                                        <span class="text-xs font-semibold text-amber-700">
                                            Menunggu Bukti QRIS
                                        </span>

                                    @elseif($ad->status === 'aktif')

                                        <span class="text-xs font-semibold text-green-700">
                                            Sedang Tayang
                                        </span>

                                    @elseif($ad->status === 'menunggu_verifikasi')

                                        <span class="text-xs font-semibold text-indigo-700">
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
                                <td colspan="8" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-2xl">
                                            📢
                                        </div>

                                        <p class="font-semibold text-blue-950">
                                            Belum Ada Pengajuan Iklan
                                        </p>

                                        <p class="text-sm text-slate-500">
                                            Pengajuan promosi dari penjual akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            @if($ads->hasPages())
                <div class="px-6 py-5 border-t border-slate-200">
                    {{ $ads->links() }}
                </div>
            @endif

        </div>

        {{-- INFORMASI ANTREAN --}}
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">
            <h3 class="font-bold text-blue-950">
                Informasi Sistem Promosi
            </h3>

            <p class="text-sm text-blue-800 mt-2 leading-relaxed">
                SEKENOVA membatasi maksimal 3 iklan aktif secara bersamaan.
                Setelah pembayaran QRIS disetujui, iklan akan masuk antrean.
                Jika slot tersedia, iklan akan aktif secara otomatis.
                Durasi promosi dihitung sejak iklan mulai tayang.
            </p>
        </div>

    </div>
</x-admin-keuangan-layout>
