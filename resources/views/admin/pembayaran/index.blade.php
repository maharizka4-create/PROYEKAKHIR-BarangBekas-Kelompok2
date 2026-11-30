<x-admin-layout>

    <div class="space-y-6">

        {{-- JUDUL HALAMAN --}}
        <div>
            <h1 class="text-2xl font-bold text-coklat-950">
                Pembayaran Masuk
            </h1>
            <p class="mt-1 text-sm text-coklat-600">
                Periksa pengajuan pembayaran Pembeli sebelum memberikan persetujuan.
            </p>
        </div>

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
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

        {{-- DAFTAR PEMBAYARAN --}}
        @forelse ($orders as $order)

            @php
                $payment = $order->payment;
                $status = $payment->status ?? '-';
            @endphp

            <div class="overflow-hidden rounded-2xl border border-coklat-200 bg-white shadow-sm">

                {{-- HEADER PEMBAYARAN --}}
                <div class="flex flex-col justify-between gap-4 border-b border-coklat-200 bg-coklat-50 px-7 py-7 sm:flex-row sm:items-center">

                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-coklat-500">
                            Kode Pembayaran
                        </p>

                        <h2 class="text-xl font-bold text-coklat-950">
                            {{ $payment->kode ?? '-' }}
                        </h2>

                        <p class="text-sm text-coklat-600">
                            Kode pesanan: {{ $order->kode }}
                        </p>

                        <p class="text-sm text-coklat-600">
                            Diajukan:
                            {{ $payment->diajukan_pada?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        @if ($status === 'menunggu_verifikasi')
                            <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800">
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

                {{-- INFORMASI PEMBELI --}}
                <div class="space-y-6 p-6">

                    <div>
                        <h3 class="mb-3 font-semibold text-coklat-950">
                            Informasi Pembeli
                        </h3>

                        <div class="space-y-2 text-sm text-coklat-700">
                            <p>
                                Nama:
                                <strong>{{ $order->user->name ?? '-' }}</strong>
                            </p>

                            <p>
                                Email:
                                {{ $order->user->email ?? '-' }}
                            </p>

                            <p>
                                Metode pembayaran:
                                <strong>Transfer Simulasi</strong>
                            </p>
                        </div>
                    </div>

                    {{-- DETAIL PEMBAYARAN --}}
                    <div>
                        <h3 class="mb-3 font-semibold text-coklat-950">
                            Detail Pembayaran
                        </h3>

                        <p class="text-xs uppercase tracking-wide text-coklat-500">
                            Total Pembayaran
                        </p>

                        <p class="mt-1 text-2xl font-bold text-coklat-700">
                            Rp{{ number_format($payment->nominal ?? $order->total_harga, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-coklat-500">
                            Tanggal pesanan:
                            {{ $order->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                    {{-- BARANG YANG DIPESAN --}}
                    <div class="border-t border-coklat-200 pt-4">

                        <h3 class="mb-4 font-semibold text-coklat-950">
                            Barang yang Dipesan
                        </h3>

                        <div class="space-y-3">

                            @forelse ($order->items as $item)

                                <div class="flex flex-col justify-between gap-2 rounded-xl bg-coklat-50 p-4 sm:flex-row sm:items-center">

                                    <div>
                                        <p class="font-semibold text-coklat-950">
                                            {{ $item->nama_barang }}
                                        </p>

                                        <p class="mt-1 text-sm text-coklat-600">
                                            {{ $item->jumlah }} barang
                                            × Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="font-bold text-coklat-800">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>

                                </div>

                            @empty

                                <p class="text-sm text-coklat-500">
                                    Tidak ada detail barang.
                                </p>

                            @endforelse

                        </div>
                    </div>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <div class="border-t border-coklat-200 pt-4">

                        <h3 class="mb-2 font-semibold text-coklat-950">
                            Alamat Pengiriman
                        </h3>

                        <p class="text-sm leading-relaxed text-coklat-700">
                            {{ $order->alamat_pengiriman ?? '-' }}
                        </p>

                    </div>

                    {{-- CATATAN PENOLAKAN --}}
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

                    {{-- TINDAKAN VERIFIKASI --}}
                    @if ($status === 'menunggu_verifikasi')

                        <div class="border-t border-coklat-200 pt-5">

                            <h3 class="mb-4 font-semibold text-coklat-950">
                                Tindakan Verifikasi
                            </h3>

                            {{-- TOMBOL SETUJUI --}}
                            <form
                                method="POST"
                                action="{{ route('admin.pembayaran.setujui', $order->id) }}"
                                onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-green-600 px-5 py-4 font-semibold text-white transition hover:bg-green-700"
                                >
                                    ✓ Setujui Pembayaran
                                </button>
                            </form>

                            {{-- FORM TOLAK --}}
                            <form
                                method="POST"
                                action="{{ route('admin.pembayaran.tolak', $order->id) }}"
                                class="mt-4 space-y-4"
                                onsubmit="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label
                                        for="catatan_{{ $order->id }}"
                                        class="mb-2 block text-sm font-semibold text-coklat-900"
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
                                        class="w-full rounded-xl border border-coklat-200 px-4 py-3 text-sm text-coklat-900 focus:border-coklat-600 focus:ring-coklat-600"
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
                            Pembayaran sudah disetujui oleh Admin.
                            Penjual dapat memproses pesanan.
                        </div>

                    @elseif ($status === 'ditolak')

                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800">
                            Pengajuan pembayaran ini telah ditolak.
                        </div>

                    @endif

                </div>

            </div>

        @empty

            {{-- JIKA TIDAK ADA PEMBAYARAN --}}
            <div class="rounded-2xl border border-coklat-200 bg-white px-6 py-16 text-center shadow-sm">

                <div class="mb-4 text-4xl">
                    💳
                </div>

                <h3 class="text-xl font-bold text-coklat-950">
                    Belum Ada Pembayaran Masuk
                </h3>

                <p class="mt-2 text-sm text-coklat-600">
                    Pengajuan pembayaran dari Pembeli akan muncul di halaman ini.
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

</x-admin-layout>