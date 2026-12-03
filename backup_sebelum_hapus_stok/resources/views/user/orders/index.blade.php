<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">
                Riwayat Pembelian
            </h2>
            <p class="text-sm text-blue-100 mt-1">
                Pantau seluruh transaksi pembelianmu di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-blue-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 border border-green-200 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-200 text-red-800">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- JUDUL --}}
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-extrabold text-blue-950">
                        Pesanan Saya
                    </h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Lihat status pembayaran dan pengiriman barang.
                    </p>
                </div>

                <a href="{{ route('catalog.index') }}"
                   class="text-sm font-semibold text-blue-700 hover:text-blue-950">
                    + Belanja Lagi
                </a>
            </div>

            {{-- DAFTAR PESANAN --}}
            @forelse($orders as $order)

                @php
                    $payment = $order->payment;

                    $statusPesanan = [
                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                        'dibayar' => 'Sudah Dibayar',
                        'dikirim' => 'Sedang Dikirim',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];

                    $statusPembayaran = [
                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi Admin',
                        'dibayar' => 'Pembayaran Disetujui',
                        'ditolak' => 'Pembayaran Ditolak',
                    ];
                @endphp

                <div class="bg-white rounded-2xl border border-blue-100 shadow-sm mb-6 overflow-hidden">

                    {{-- HEADER PESANAN --}}
                    <div class="p-6 bg-blue-50 border-b border-blue-100">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">

                            <div>
                                <p class="text-xs font-bold text-blue-700">
                                    KODE PESANAN
                                </p>

                                <h3 class="text-lg font-extrabold text-blue-950 mt-1">
                                    {{ $order->kode }}
                                </h3>

                                <p class="text-sm text-slate-600 mt-1">
                                    {{ $order->created_at?->format('d F Y, H:i') }}
                                </p>
                            </div>

                            <span class="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-800 text-xs font-bold">
                                {{ $statusPesanan[$order->status] ?? ucfirst($order->status) }}
                            </span>

                        </div>
                    </div>

                    <div class="p-6">

                        {{-- DETAIL BARANG --}}
                        <h4 class="font-bold text-blue-950 mb-4">
                            Detail Barang
                        </h4>

                        <div class="space-y-3">
                            @foreach($order->items as $item)

                                <div class="flex justify-between items-center gap-4 p-4 rounded-xl bg-blue-50 border border-blue-100">

                                    <div>
                                        <p class="font-bold text-blue-950">
                                            {{ $item->nama_barang }}
                                        </p>

                                        <p class="text-sm text-slate-600 mt-1">
                                            {{ $item->jumlah }} barang
                                            × Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="font-bold text-blue-900 whitespace-nowrap">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>

                                </div>

                            @endforeach
                        </div>

                        {{-- INFORMASI PENGIRIMAN --}}
                        <div class="mt-6 pt-4 border-t border-blue-100">

                            <h4 class="font-bold text-blue-950 mb-3">
                                Informasi Pengiriman
                            </h4>

                            <p class="text-xs text-slate-500">
                                ALAMAT PENGIRIMAN
                            </p>

                            <p class="text-sm text-slate-700 mt-1">
                                {{ $order->alamat_pengiriman }}
                            </p>

                            @if($order->diterima_pada)
                                <p class="text-sm text-green-700 mt-3">
                                    Diterima pada:
                                    {{ $order->diterima_pada->format('d-m-Y H:i') }}
                                </p>
                            @endif

                        </div>

                        {{-- INFORMASI PEMBAYARAN --}}
                        <div class="mt-6 p-5 rounded-xl bg-blue-50 border border-blue-200">

                            <h4 class="font-bold text-blue-900 mb-4">
                                Informasi Pembayaran
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <div>
                                    <p class="text-xs text-slate-500">
                                        METODE PEMBAYARAN
                                    </p>

                                    <p class="font-bold text-blue-950 mt-1 uppercase">
                                        {{ $order->metode_pembayaran }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">
                                        TOTAL PEMBAYARAN
                                    </p>

                                    <p class="text-lg font-extrabold text-blue-800 mt-1">
                                        Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- PEMBAYARAN TRANSFER --}}
                        @if($order->metode_pembayaran === 'transfer')

                            <div class="mt-5 p-5 rounded-xl bg-blue-50 border border-blue-200">

                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">

                                    <h4 class="font-bold text-blue-900">
                                        Informasi Kode Pembayaran
                                    </h4>

                                    @if($payment)
                                        <span class="px-3 py-2 rounded-full text-xs font-bold
                                            {{ $payment->status === 'dibayar'
                                                ? 'bg-green-100 text-green-800'
                                                : ($payment->status === 'ditolak'
                                                    ? 'bg-red-100 text-red-800'
                                                    : ($payment->status === 'menunggu_verifikasi'
                                                        ? 'bg-blue-100 text-blue-800'
                                                        : 'bg-yellow-100 text-yellow-800')) }}">
                                            {{ $statusPembayaran[$payment->status] ?? $payment->status }}
                                        </span>
                                    @endif

                                </div>

                                @if($payment)

                                    <p class="text-sm text-slate-600 mt-3">
                                        Gunakan kode pembayaran berikut sebagai identitas transaksi simulasi SEKENOVA.
                                        Tidak perlu mengunggah foto bukti transfer.
                                    </p>

                                    {{-- KODE PEMBAYARAN --}}
                                    <div class="mt-4 p-4 bg-white rounded-xl border border-blue-100">

                                        <p class="text-xs text-slate-500">
                                            KODE PEMBAYARAN
                                        </p>

                                        <p class="text-lg font-extrabold text-blue-950 mt-2 break-all">
                                            {{ $payment->kode }}
                                        </p>

                                    </div>

                                    {{-- NOMINAL DAN METODE --}}
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">

                                        <div>
                                            <p class="text-xs text-slate-500">
                                                NOMINAL PEMBAYARAN
                                            </p>

                                            <p class="font-bold text-blue-800 mt-1">
                                                Rp{{ number_format($payment->nominal, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500">
                                                METODE
                                            </p>

                                            <p class="font-bold text-blue-950 mt-1 uppercase">
                                                {{ $payment->metode_pembayaran }}
                                            </p>
                                        </div>

                                    </div>

                                    {{-- STATUS MENUNGGU PEMBAYARAN --}}
                                    @if($payment->status === 'menunggu_pembayaran')

                                        <div class="mt-5 p-4 rounded-lg bg-blue-100 border border-blue-200">

                                            <p class="text-sm text-blue-900">
                                                Ini merupakan simulasi pembayaran untuk proyek SEKENOVA.
                                                Setelah menyelesaikan langkah pembayaran simulasi, tekan tombol berikut agar pengajuan dikirim kepada Admin.
                                            </p>

                                        </div>

                                        <form
                                            action="{{ route('user.orders.ajukan-pembayaran', $order) }}"
                                            method="POST"
                                            class="mt-4"
                                            onsubmit="return confirm('Apakah kamu yakin ingin mengajukan pembayaran ini untuk diverifikasi Admin?')">

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="w-full px-5 py-3 rounded-xl bg-blue-800 hover:bg-blue-950 text-white font-bold transition">

                                                Ajukan Pembayaran untuk Verifikasi Admin

                                            </button>

                                        </form>

                                    {{-- MENUNGGU VERIFIKASI --}}
                                    @elseif($payment->status === 'menunggu_verifikasi')

                                        <div class="mt-5 p-4 rounded-xl bg-blue-50 border border-blue-200">

                                            <p class="font-bold text-blue-800">
                                                Pengajuan Pembayaran Sedang Diperiksa
                                            </p>

                                            <p class="text-sm text-blue-700 mt-1">
                                                Pengajuan pembayaran telah dikirim kepada Admin.
                                                Silakan tunggu hasil verifikasi.
                                            </p>

                                            @if($payment->diajukan_pada)
                                                <p class="text-xs text-blue-600 mt-2">
                                                    Diajukan pada:
                                                    {{ $payment->diajukan_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif

                                        </div>

                                    {{-- PEMBAYARAN DITOLAK --}}
                                    @elseif($payment->status === 'ditolak')

                                        <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200">

                                            <p class="font-bold text-red-800">
                                                Pengajuan Pembayaran Ditolak
                                            </p>

                                            <p class="text-sm text-red-700 mt-2">
                                                Alasan:
                                                {{ $payment->catatan ?? 'Tidak ada keterangan.' }}
                                            </p>

                                            <p class="text-sm text-red-700 mt-3">
                                                Silakan lakukan simulasi pembayaran kembali dan ajukan ulang kepada Admin.
                                            </p>

                                        </div>

                                        <form
                                            action="{{ route('user.orders.ajukan-pembayaran', $order) }}"
                                            method="POST"
                                            class="mt-4"
                                            onsubmit="return confirm('Ajukan kembali pembayaran ini?')">

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="w-full px-5 py-3 rounded-xl bg-blue-800 hover:bg-blue-950 text-white font-bold transition">

                                                Ajukan Ulang Pembayaran

                                            </button>

                                        </form>

                                    {{-- PEMBAYARAN DISETUJUI --}}
                                    @elseif($payment->status === 'dibayar')

                                        <div class="mt-5 p-4 rounded-xl bg-green-50 border border-green-200">

                                            <p class="font-bold text-green-800">
                                                ✓ Pembayaran Berhasil Diverifikasi
                                            </p>

                                            <p class="text-sm text-green-700 mt-2">
                                                Pembayaran telah disetujui Admin.
                                                Pesanan selanjutnya dapat diproses oleh Penjual.
                                            </p>

                                            @if($payment->diverifikasi_pada)
                                                <p class="text-xs text-green-700 mt-2">
                                                    Diverifikasi pada:
                                                    {{ $payment->diverifikasi_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif

                                        </div>

                                    @endif

                                @else

                                    <div class="mt-4 p-4 rounded-lg bg-red-50 border border-red-100">

                                        <p class="font-bold text-red-700">
                                            Data pembayaran belum tersedia
                                        </p>

                                        <p class="text-sm text-red-600 mt-1">
                                            Kode pembayaran untuk pesanan ini belum ditemukan.
                                            Silakan hubungi Admin.
                                        </p>

                                    </div>

                                @endif

                            </div>

                        {{-- PEMBAYARAN COD --}}
                        @elseif($order->metode_pembayaran === 'cod')

                            <div class="mt-5 p-5 rounded-xl bg-blue-50 border border-blue-200">

                                <h4 class="font-bold text-blue-800">
                                    Cash on Delivery (COD)
                                </h4>

                                <p class="text-sm text-slate-600 mt-2">
                                    Pembayaran dilakukan secara langsung ketika barang diterima.
                                    Pastikan alamat pengiriman sudah benar.
                                </p>

                                @if($order->status === 'dikirim')

                                    <form
                                        action="{{ route('user.orders.diterima', $order) }}"
                                        method="POST"
                                        class="mt-4"
                                        onsubmit="return confirm('Apakah kamu yakin barang sudah diterima?')">

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="w-full px-5 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold">

                                            Konfirmasi Barang Diterima dan Selesaikan Pesanan

                                        </button>

                                    </form>

                                @elseif($order->status === 'selesai')

                                    <p class="mt-4 text-sm font-bold text-green-700">
                                        ✓ Pesanan sudah selesai.
                                    </p>

                                @else

                                    <p class="mt-4 text-sm text-slate-600">
                                        Menunggu Penjual memproses dan mengirim barang.
                                    </p>

                                @endif

                            </div>

                        @endif

                        {{-- KONFIRMASI PENERIMAAN TRANSFER --}}
                        @if(
                            $order->metode_pembayaran === 'transfer' &&
                            $order->status === 'dikirim'
                        )

                            <div class="mt-5 p-5 rounded-xl bg-green-50 border border-green-200">

                                <h4 class="font-bold text-green-800">
                                    Pesanan Sedang Dikirim
                                </h4>

                                <p class="text-sm text-green-700 mt-2">
                                    Barang telah dikirim oleh Penjual.
                                    Jika sudah diterima, silakan konfirmasi penerimaan.
                                </p>

                                <form
                                    action="{{ route('user.orders.diterima', $order) }}"
                                    method="POST"
                                    class="mt-4"
                                    onsubmit="return confirm('Konfirmasi bahwa barang sudah diterima?')">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="w-full px-5 py-3 rounded-xl bg-green-700 hover:bg-green-800 text-white font-bold">

                                        Konfirmasi Barang Diterima

                                    </button>

                                </form>

                            </div>

                        @endif

                        {{-- PESANAN SELESAI --}}
                        @if($order->status === 'selesai')

                            <div class="mt-5 p-4 rounded-xl bg-green-50 border border-green-200">

                                <p class="font-bold text-green-800">
                                    ✓ Transaksi Selesai
                                </p>

                                <p class="text-sm text-green-700 mt-1">
                                    Terima kasih telah berbelanja di SEKENOVA!
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            @empty

                {{-- BELUM ADA PESANAN --}}
                <div class="bg-white rounded-2xl border border-blue-100 shadow-sm p-12 text-center">

                    <div class="text-5xl mb-4">🛍️</div>

                    <h3 class="text-xl font-bold text-blue-950">
                        Belum Ada Pesanan
                    </h3>

                    <p class="text-sm text-slate-600 mt-2">
                        Kamu belum memiliki riwayat pembelian.
                    </p>

                    <a href="{{ route('catalog.index') }}"
                       class="inline-block mt-5 px-6 py-3 rounded-xl bg-blue-800 text-white font-bold hover:bg-blue-950 transition">
                        Mulai Belanja
                    </a>

                </div>

            @endforelse

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</x-app-layout>