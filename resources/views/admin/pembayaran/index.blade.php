
<x-admin-keuangan-layout>

    <x-slot name="header">
        Verifikasi Pembayaran QRIS
    </x-slot>

    <div class="space-y-6">

        {{-- JUDUL --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Verifikasi Pembayaran QRIS
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Periksa bukti pembayaran dari pembeli sebelum menyetujui pesanan.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <p class="font-semibold">Terjadi kesalahan:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Menunggu Verifikasi</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">
                    {{ $orders->total() }}
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Pengajuan pembayaran masuk
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Total Nominal</p>
                <h2 class="mt-2 text-2xl font-bold text-blue-700">
                    Rp{{ number_format(
                        $orders->getCollection()->sum(
                            fn ($order) => $order->payment?->nominal ?? $order->total_harga
                        ),
                        0,
                        ',',
                        '.'
                    ) }}
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Nominal pada halaman aktif
                </p>
            </div>

        </div>

        {{-- DAFTAR PEMBAYARAN --}}
        @forelse ($orders as $order)

            @php
                $payment = $order->payment;
                $status = $payment->status ?? '-';
            @endphp

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- HEADER --}}
                <div class="flex flex-col justify-between gap-4 border-b border-blue-100 bg-blue-50 px-6 py-6 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                            Kode Pembayaran
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-slate-900">
                            {{ $payment->kode ?? '-' }}
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Kode Pesanan: {{ $order->kode }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Diajukan:
                            {{ $payment->diajukan_pada?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        @if ($status === 'menunggu_verifikasi')
                            <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800">
                                Menunggu Verifikasi
                            </span>
                        @elseif ($status === 'dibayar')
                            <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-800">
                                Disetujui
                            </span>
                        @elseif ($status === 'ditolak')
                            <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-800">
                                Ditolak
                            </span>
                        @endif
                    </div>

                </div>

                {{-- DETAIL --}}
                <div class="space-y-6 p-6">

                    {{-- INFORMASI PEMBELI --}}
                    <div>
                        <h3 class="mb-3 font-semibold text-slate-900">
                            Informasi Pembeli
                        </h3>

                        <div class="space-y-2 text-sm text-slate-600">
                            <p>
                                Nama:
                                <strong class="text-slate-900">
                                    {{ $order->user->name ?? '-' }}
                                </strong>
                            </p>

                            <p>
                                Email: {{ $order->user->email ?? '-' }}
                            </p>

                            <p>
                                Metode Pembayaran:
                                <strong class="text-blue-700">QRIS</strong>
                            </p>
                        </div>
                    </div>

                    {{-- NOMINAL --}}
                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                            Total Pembayaran
                        </p>

                        <p class="mt-2 text-3xl font-bold text-blue-800">
                            Rp{{ number_format(
                                $payment->nominal ?? $order->total_harga,
                                0,
                                ',',
                                '.'
                            ) }}
                        </p>

                        <p class="mt-2 text-xs text-slate-500">
                            Tanggal Pesanan:
                            {{ $order->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    {{-- BUKTI PEMBAYARAN --}}
                    <div class="border-t border-slate-200 pt-5">
                        <h3 class="mb-3 font-semibold text-slate-900">
                            Bukti Pembayaran QRIS
                        </h3>

                        @if ($payment && $payment->bukti_pembayaran)

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="mb-3 text-sm text-slate-600">
                                    Bukti pembayaran yang diunggah oleh pembeli:
                                </p>

                                <a
                                    href="{{ \Illuminate\Support\Facades\Storage::disk('supabase')
                                    ->url($payment->bukti_pembayaran) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('supabase')
                                        ->url($payment->bukti_pembayaran) }}"
                                        alt="Bukti pembayaran QRIS"
                                        class="max-h-96 w-auto rounded-xl border border-slate-200 object-contain"
                                    >
                                </a>

                                <p class="mt-2 text-xs text-slate-500">
                                    Klik gambar untuk melihat ukuran penuh.
                                </p>
                            </div>

                        @else

                            <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
                                Pembeli belum mengunggah bukti pembayaran.
                            </div>

                        @endif
                    </div>

                    {{-- BARANG --}}
                    <div class="border-t border-slate-200 pt-5">
                        <h3 class="mb-4 font-semibold text-slate-900">
                            Barang yang Dipesan
                        </h3>

                        <div class="space-y-3">
                            @forelse ($order->items as $item)

                                <div class="flex flex-col justify-between gap-2 rounded-xl bg-slate-50 p-4 sm:flex-row sm:items-center">
                                    <div>
                                        <p class="font-semibold text-slate-900">
                                            {{ $item->nama_barang }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $item->jumlah }} barang
                                            × Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="font-bold text-slate-800">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>

                            @empty
                                <p class="text-sm text-slate-500">
                                    Tidak ada detail barang.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- ALAMAT --}}
                    <div class="border-t border-slate-200 pt-5">
                        <h3 class="mb-2 font-semibold text-slate-900">
                            Alamat Pengiriman
                        </h3>

                        <p class="text-sm leading-relaxed text-slate-600">
                            {{ $order->alamat_pengiriman ?? '-' }}
                        </p>
                    </div>

                    {{-- ALASAN PENOLAKAN --}}
                    @if ($status === 'ditolak' && $payment->catatan)
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                            <p class="font-semibold text-red-800">
                                Alasan Penolakan
                            </p>

                            <p class="mt-1 text-sm text-red-700">
                                {{ $payment->catatan }}
                            </p>
                        </div>
                    @endif

                    {{-- TINDAKAN ADMIN --}}
                    @if ($status === 'menunggu_verifikasi')

                        <div class="border-t border-slate-200 pt-5">
                            <h3 class="mb-4 font-semibold text-slate-900">
                                Tindakan Verifikasi
                            </h3>

                            {{-- SETUJUI --}}
                            <form
                                method="POST"
                                action="{{ route('admin-keuangan.pembayaran.setujui', $order->id) }}"
                                onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-blue-700 px-5 py-4 font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                >
                                    ✓ Setujui Pembayaran
                                </button>
                            </form>

                            {{-- TOLAK --}}
                            <form
                                method="POST"
                                action="{{ route('admin-keuangan.pembayaran.tolak', $order->id) }}"
                                class="mt-4 space-y-4"
                                onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label
                                        for="catatan_{{ $order->id }}"
                                        class="mb-2 block text-sm font-semibold text-slate-700"
                                    >
                                        Alasan Penolakan
                                    </label>

                                    <textarea
                                        id="catatan_{{ $order->id }}"
                                        name="catatan"
                                        rows="3"
                                        required
                                        maxlength="1000"
                                        placeholder="Tuliskan alasan penolakan pembayaran..."
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:ring-blue-500"
                                    ></textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-red-600 px-5 py-4 font-semibold text-white transition hover:bg-red-700"
                                >
                                    ✕ Tolak Pembayaran
                                </button>
                            </form>
                        </div>

                    @elseif ($status === 'dibayar')

                        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">
                            Pembayaran sudah disetujui oleh Admin. Penjual dapat memproses pesanan.
                        </div>

                    @elseif ($status === 'ditolak')

                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                            Pengajuan pembayaran ini telah ditolak. Pembeli dapat mengunggah ulang bukti pembayaran.
                        </div>

                    @endif

                </div>
            </div>

        @empty

            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mb-5 flex justify-center">
                    <div class="rounded-2xl bg-blue-100 p-5 text-blue-700">
                        <svg class="h-10 w-10" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24"
                             stroke-width="1.5">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20"/>
                            <path d="M6 15h4"/>
                        </svg>
                    </div>
                </div>

                <h3 class="text-xl font-bold text-slate-900">
                    Belum Ada Pembayaran Masuk
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Pengajuan pembayaran QRIS dari pembeli akan muncul di halaman ini.
                </p>
            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if ($orders->hasPages())
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</x-admin-keuangan-layout>
