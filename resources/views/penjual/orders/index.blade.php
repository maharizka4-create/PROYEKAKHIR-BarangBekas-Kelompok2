<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">
                Pesanan Masuk
            </h2>
            <p class="text-sm text-amber-100 mt-1">
                Kelola pesanan pembeli di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-coklat-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 border border-green-200 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- JUDUL HALAMAN --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-extrabold text-coklat-950">
                        Daftar Pesanan
                    </h1>
                    <p class="text-sm text-coklat-600 mt-2">
                        Periksa pesanan dan proses pengiriman barang.
                    </p>
                </div>

                <a href="{{ route(request()->routeIs('user.*') ? 'user.jual' : 'penjual.dashboard') }}"
                   class="px-5 py-3 rounded-xl bg-white border border-coklat-200 text-coklat-800 font-semibold hover:bg-coklat-100 transition">
                    ← Kembali
                </a>
            </div>

            {{-- DAFTAR PESANAN --}}
            @forelse ($orders as $order)

                @php
                    $payment = $order->payment;

                    $statusLabel = [
                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                        'dibayar' => 'Sudah Dibayar',
                        'dikirim' => 'Sedang Dikirim',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];

                    $statusColor = [
                        'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
                        'dibayar' => 'bg-blue-100 text-blue-800',
                        'dikirim' => 'bg-purple-100 text-purple-800',
                        'selesai' => 'bg-green-100 text-green-800',
                        'dibatalkan' => 'bg-red-100 text-red-800',
                    ];

                    $paymentLabel = [
                        'menunggu_pembayaran' => 'Belum Mengajukan Pembayaran',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi Admin',
                        'dibayar' => 'Pembayaran Disetujui',
                        'ditolak' => 'Pembayaran Ditolak',
                    ];

                    $paymentColor = [
                        'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
                        'menunggu_verifikasi' => 'bg-blue-100 text-blue-800',
                        'dibayar' => 'bg-green-100 text-green-800',
                        'ditolak' => 'bg-red-100 text-red-800',
                    ];

                    // Validasi apakah pesanan boleh dikirim.
                    $bolehDikirim =
                        (
                            $order->metode_pembayaran === 'transfer'
                            && $order->status === 'dibayar'
                            && $payment?->status === 'dibayar'
                        )
                        ||
                        (
                            $order->metode_pembayaran === 'cod'
                            && $order->status === 'menunggu_pembayaran'
                        );
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-coklat-200 mb-7 overflow-hidden">

                    {{-- HEADER PESANAN --}}
                    <div class="p-6 bg-coklat-50 border-b border-coklat-200">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

                            <div>
                                <p class="text-xs text-coklat-500 font-semibold">
                                    KODE PESANAN
                                </p>

                                <h3 class="text-lg font-bold text-coklat-950 mt-1">
                                    {{ $order->kode }}
                                </h3>

                                <p class="text-sm text-coklat-600 mt-1">
                                    {{ $order->created_at?->format('d F Y, H:i') }}
                                </p>
                            </div>

                            <span class="inline-block w-fit px-4 py-2 rounded-full text-xs font-bold
                                {{ $statusColor[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $statusLabel[$order->status] ?? $order->status }}
                            </span>

                        </div>
                    </div>

                    {{-- ISI PESANAN --}}
                    <div class="p-6">

                        {{-- INFORMASI PEMBELI --}}
                        <div class="mb-6">
                            <h4 class="font-bold text-coklat-950 mb-3">
                                Informasi Pembeli
                            </h4>

                            <p class="text-sm text-gray-500">
                                Nama Pembeli
                            </p>

                            <p class="font-semibold text-coklat-950">
                                {{ $order->pembeli?->name ?? '-' }}
                            </p>

                            <p class="text-sm text-gray-500 mt-3">
                                Email
                            </p>

                            <p class="text-sm text-coklat-800">
                                {{ $order->pembeli?->email ?? '-' }}
                            </p>

                            <p class="text-sm text-gray-500 mt-3">
                                Alamat Pengiriman
                            </p>

                            <p class="text-sm text-coklat-800">
                                {{ $order->alamat_pengiriman ?? '-' }}
                            </p>
                        </div>

                        {{-- DETAIL BARANG --}}
                        <div class="border-t border-coklat-200 pt-5">
                            <h4 class="font-bold text-coklat-950 mb-4">
                                Barang yang Dipesan
                            </h4>

                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="bg-coklat-50">
                                        <tr>
                                            <th class="p-3 text-left">Nama Barang</th>
                                            <th class="p-3 text-center">Harga</th>
                                            <th class="p-3 text-center">Jumlah</th>
                                            <th class="p-3 text-right">Subtotal</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($order->items as $item)
                                            <tr class="border-b border-gray-100">
                                                <td class="p-3 font-semibold text-coklat-950">
                                                    {{ $item->nama_barang }}
                                                </td>

                                                <td class="p-3 text-center">
                                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                                </td>

                                                <td class="p-3 text-center">
                                                    {{ $item->jumlah }}
                                                </td>

                                                <td class="p-3 text-right font-semibold">
                                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- INFORMASI PEMBAYARAN --}}
                        <div class="mt-6 p-5 rounded-xl bg-amber-50 border border-amber-200">
                            <h4 class="font-bold text-coklat-950">
                                Informasi Pembayaran
                            </h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-4">
                                <div>
                                    <p class="text-xs text-gray-500">
                                        METODE PEMBAYARAN
                                    </p>

                                    <p class="font-bold text-coklat-950 mt-1">
                                        {{ strtoupper($order->metode_pembayaran ?? '-') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">
                                        TOTAL BARANG MILIK ANDA
                                    </p>

                                    <p class="text-xl font-extrabold text-amber-900 mt-1">
                                        Rp{{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            {{-- INFORMASI TRANSFER --}}
                            @if ($order->metode_pembayaran === 'transfer')
                                <div class="mt-5 pt-5 border-t border-amber-200">
                                    <h5 class="font-bold text-coklat-950 mb-3">
                                        Detail Pembayaran Transfer
                                    </h5>

                                    @if ($payment)
                                        <div class="space-y-3">

                                            <div>
                                                <p class="text-xs text-gray-500">
                                                    KODE PEMBAYARAN
                                                </p>

                                                <p class="font-bold text-coklat-950 mt-1">
                                                    {{ $payment->kode }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-gray-500">
                                                    NOMINAL PEMBAYARAN
                                                </p>

                                                <p class="font-bold text-lg text-amber-900 mt-1">
                                                    Rp{{ number_format($payment->nominal, 0, ',', '.') }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-gray-500 mb-2">
                                                    STATUS PEMBAYARAN
                                                </p>

                                                <span class="inline-block px-3 py-2 rounded-full text-xs font-bold
                                                    {{ $paymentColor[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                                    {{ $paymentLabel[$payment->status] ?? $payment->status }}
                                                </span>
                                            </div>

                                            @if ($payment->diajukan_pada)
                                                <p class="text-xs text-gray-500">
                                                    Waktu pengajuan:
                                                    {{ $payment->diajukan_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif

                                            @if ($payment->diverifikasi_pada)
                                                <p class="text-xs text-gray-500">
                                                    Waktu verifikasi:
                                                    {{ $payment->diverifikasi_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif

                                            {{-- ALASAN PENOLAKAN --}}
                                            @if ($payment->status === 'ditolak' && $payment->catatan)
                                                <div class="p-4 rounded-xl bg-red-100 border border-red-200">
                                                    <p class="text-sm font-bold text-red-800">
                                                        Pembayaran Ditolak
                                                    </p>

                                                    <p class="text-sm text-red-700 mt-1">
                                                        {{ $payment->catatan }}
                                                    </p>
                                                </div>
                                            @endif

                                        </div>
                                    @else
                                        <p class="text-sm text-red-700">
                                            Data pembayaran belum tersedia.
                                        </p>
                                    @endif

                                    {{-- INFORMASI STATUS TRANSFER --}}
                                    @if ($payment?->status === 'menunggu_pembayaran')
                                        <p class="mt-4 text-sm text-yellow-800">
                                            Pembeli belum mengajukan pembayaran kepada Admin.
                                            Pesanan belum dapat dikirim.
                                        </p>

                                    @elseif ($payment?->status === 'menunggu_verifikasi')
                                        <p class="mt-4 text-sm text-blue-800">
                                            Pembeli sudah mengajukan pembayaran.
                                            Menunggu verifikasi Admin sebelum barang dapat dikirim.
                                        </p>

                                    @elseif ($payment?->status === 'dibayar')
                                        <p class="mt-4 text-sm text-green-800 font-semibold">
                                            ✓ Pembayaran telah diverifikasi Admin.
                                            Pesanan dapat diproses untuk pengiriman.
                                        </p>

                                    @elseif ($payment?->status === 'ditolak')
                                        <p class="mt-4 text-sm text-red-800">
                                            Pembayaran ditolak Admin.
                                            Menunggu Pembeli mengajukan pembayaran kembali.
                                        </p>
                                    @endif

                                </div>
                            @endif

                            {{-- INFORMASI COD --}}
                            @if ($order->metode_pembayaran === 'cod')
                                <div class="mt-5 pt-5 border-t border-amber-200">
                                    <p class="text-sm text-coklat-800">
                                        Pembeli menggunakan metode
                                        <strong>Cash on Delivery (COD)</strong>.
                                        Pembayaran dilakukan ketika barang diterima.
                                    </p>
                                </div>
                            @endif

                        </div>

                        {{-- AKSI PENGIRIMAN --}}
                        <div class="mt-6">

                            @if ($bolehDikirim)
                                <form
                                    action="{{ route(request()->routeIs('user.*') ? 'user.sales.orders.kirim' : 'penjual.orders.kirim', $order) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah pesanan ini sudah siap dikirim?')">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="w-full sm:w-auto px-6 py-3 bg-coklat-800 hover:bg-coklat-950 text-white font-bold rounded-xl transition">

                                        📦 Proses Pengiriman

                                    </button>
                                </form>

                            @elseif ($order->status === 'dikirim')
                                <div class="p-4 rounded-xl bg-purple-50 border border-purple-200 text-purple-800">
                                    <p class="font-bold">
                                        ✓ Pesanan Sedang Dikirim
                                    </p>

                                    <p class="text-sm mt-1">
                                        Menunggu konfirmasi penerimaan dari Pembeli.
                                    </p>
                                </div>

                            @elseif ($order->status === 'selesai')
                                <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-800">
                                    <p class="font-bold">
                                        ✓ Pesanan Selesai
                                    </p>

                                    <p class="text-sm mt-1">
                                        Pembeli telah menyelesaikan transaksi.
                                    </p>
                                </div>

                            @elseif ($order->status === 'dibatalkan')
                                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
                                    Pesanan telah dibatalkan.
                                </div>

                            @else
                                <p class="text-sm text-gray-500">
                                    Pesanan belum dapat diproses untuk pengiriman.
                                </p>
                            @endif

                        </div>

                    </div>
                </div>

            @empty

                {{-- BELUM ADA PESANAN --}}
                <div class="bg-white rounded-2xl border border-coklat-200 p-12 text-center">
                    <div class="text-5xl mb-5">
                        📦
                    </div>

                    <h3 class="text-xl font-bold text-coklat-950">
                        Belum Ada Pesanan Masuk
                    </h3>

                    <p class="text-sm text-coklat-600 mt-3">
                        Pesanan dari Pembeli akan muncul di halaman ini.
                    </p>
                </div>

            @endforelse

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>