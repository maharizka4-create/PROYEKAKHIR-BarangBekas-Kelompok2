
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">Riwayat Pembelian</h2>
            <p class="mt-1 text-sm text-blue-100">
                Pantau transaksi pembelianmu di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-blue-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-100 p-4 font-semibold text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-100 p-4 text-red-800">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-extrabold text-blue-950">Pesanan Saya</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Lihat status pembayaran dan pengiriman barang.
                    </p>
                </div>

                <a href="{{ route('catalog.index') }}"
                   class="text-sm font-semibold text-blue-700 hover:text-blue-950">
                    + Belanja Lagi
                </a>
            </div>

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

                <div class="mb-6 overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

                    {{-- HEADER PESANAN --}}
                    <div class="border-b border-blue-100 bg-blue-50 p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-bold text-blue-700">KODE PESANAN</p>

                                <h3 class="mt-1 text-lg font-extrabold text-blue-950">
                                    {{ $order->kode }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-600">
                                    {{ $order->created_at?->format('d F Y, H:i') }}
                                </p>
                            </div>

                            <span class="inline-block rounded-full px-4 py-2 text-xs font-bold
                                {{ $order->status === 'selesai'
                                    ? 'bg-green-100 text-green-800'
                                    : ($order->status === 'dikirim'
                                        ? 'bg-violet-100 text-violet-800'
                                        : 'bg-blue-100 text-blue-800') }}">
                                {{ $statusPesanan[$order->status] ?? ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">

                        {{-- DETAIL BARANG --}}
                        <h4 class="mb-4 font-bold text-blue-950">Detail Barang</h4>

                        <div class="space-y-3">
                            @foreach($order->items as $item)
                                <div class="flex flex-col gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="font-bold text-blue-950">
                                            {{ $item->nama_barang }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-600">
                                            {{ $item->jumlah }} barang ×
                                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="whitespace-nowrap font-bold text-blue-900">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- INFORMASI PENGIRIMAN --}}
                        <div class="mt-6 border-t border-blue-100 pt-4">
                            <h4 class="mb-4 font-bold text-blue-950">
                                Informasi Pengiriman
                            </h4>

                            <div class="mb-4">
                                <p class="text-xs font-bold text-slate-500">
                                    ALAMAT PENGIRIMAN
                                </p>

                                <p class="mt-1 text-sm text-slate-700">
                                    {{ $order->alamat_pengiriman ?? '-' }}
                                </p>
                            </div>

                            @if(in_array($order->status, ['dikirim', 'selesai'], true))
                                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-xs font-bold text-slate-500">KURIR</p>
                                        <p class="mt-2 font-bold text-blue-950">
                                            {{ $order->kurir ?: 'Belum diisi' }}
                                        </p>
                                    </div>

                                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-xs font-bold text-slate-500">NOMOR RESI</p>
                                        <p class="mt-2 break-all font-bold text-blue-950">
                                            {{ $order->nomor_resi ?: 'Belum diisi' }}
                                        </p>
                                    </div>
                                </div>

                                @if($order->dikirim_pada)
                                    <p class="mt-4 text-sm text-blue-700">
                                        Dikirim pada:
                                        {{ $order->dikirim_pada->format('d-m-Y H:i') }}
                                    </p>
                                @endif
                            @else
                                <div class="mt-3 rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                                    <p class="text-sm text-yellow-800">
                                        Informasi kurir dan nomor resi akan muncul setelah Penjual mengirim barang.
                                    </p>
                                </div>
                            @endif

                            @if($order->diterima_pada)
                                <p class="mt-3 text-sm text-green-700">
                                    Diterima pada:
                                    {{ $order->diterima_pada->format('d-m-Y H:i') }}
                                </p>
                            @endif
                        </div>

                        {{-- INFORMASI PEMBAYARAN --}}
                        <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-5">
                            <h4 class="mb-4 font-bold text-blue-900">
                                Informasi Pembayaran
                            </h4>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <p class="text-xs text-slate-500">METODE PEMBAYARAN</p>
                                    <p class="mt-1 font-bold uppercase text-blue-950">
                                        {{ $order->metode_pembayaran }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">TOTAL PEMBAYARAN</p>
                                    <p class="mt-1 text-lg font-extrabold text-blue-800">
                                        Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- PEMBAYARAN QRIS --}}
                        @if($order->metode_pembayaran === 'qris')
                            <div class="mt-5 rounded-xl border border-blue-200 bg-white p-5">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <h4 class="font-bold text-blue-900">Pembayaran QRIS</h4>

                                    @if($payment)
                                        <span class="rounded-full px-3 py-2 text-xs font-bold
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
                                    <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-xs text-slate-500">KODE PEMBAYARAN</p>
                                        <p class="mt-2 break-all text-lg font-extrabold text-blue-950">
                                            {{ $payment->kode }}
                                        </p>
                                    </div>

                                    <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-xs text-slate-500">TOTAL YANG HARUS DIBAYAR</p>
                                        <p class="mt-1 text-2xl font-extrabold text-blue-800">
                                            Rp{{ number_format($payment->nominal, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    @if(in_array($payment->status, ['menunggu_pembayaran', 'ditolak'], true))
                                        <div class="mt-5 rounded-xl border border-blue-200 bg-slate-50 p-5 text-center">
                                            <h5 class="text-lg font-bold text-blue-950">QRIS SEKENOVA</h5>

                                            <p class="mt-2 text-sm text-slate-600">
                                                Scan QRIS berikut untuk melakukan pembayaran.
                                            </p>

                                            @if(\Illuminate\Support\Facades\Storage::disk('supabase')->exists('pengaturan/qris.png'))
                                                <div class="mt-4 flex justify-center">
                                                    <img
                                                        src="{{ \Illuminate\Support\Facades\Storage::disk('supabase')->url('pengaturan/qris.png') }}"
                                                        alt="QRIS SEKENOVA"
                                                        class="w-full max-w-xs rounded-xl border border-blue-200 bg-white p-3 shadow-sm">
                                                </div>

                                                <p class="mt-3 text-xs font-semibold text-blue-700">
                                                    Pastikan nominal pembayaran sesuai dengan total pesanan.
                                                </p>
                                            @else
                                                <div class="mt-4 rounded-xl border border-yellow-200 bg-yellow-50 p-5">
                                                    <p class="font-bold text-yellow-800">QRIS Belum Tersedia</p>
                                                    <p class="mt-2 text-sm text-yellow-700">
                                                        Admin Keuangan belum memasang gambar QRIS.
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if($payment->status === 'menunggu_pembayaran')
                                        <div class="mt-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4">
                                            <p class="font-bold text-yellow-800">Menunggu Pembayaran</p>
                                            <p class="mt-1 text-sm text-yellow-700">
                                                Setelah membayar melalui QRIS, unggah bukti pembayaran.
                                            </p>
                                        </div>

                                        <form action="{{ route('user.orders.ajukan-pembayaran', $order) }}"
                                              method="POST"
                                              enctype="multipart/form-data"
                                              class="mt-5"
                                              onsubmit="return confirm('Yakin ingin mengirim bukti pembayaran?')">
                                            @csrf
                                            @method('PATCH')

                                            <label class="mb-2 block text-sm font-bold text-blue-950">
                                                Upload Bukti Pembayaran
                                            </label>

                                            <input type="file"
                                                   name="bukti_pembayaran"
                                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                   required
                                                   class="block w-full rounded-xl border border-blue-200 bg-white p-3 text-sm text-slate-600">

                                            <p class="mt-2 text-xs text-slate-500">
                                                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                            </p>

                                            <button type="submit"
                                                    class="mt-4 w-full rounded-xl bg-blue-800 px-5 py-3 font-bold text-white hover:bg-blue-950">
                                                Kirim Bukti Pembayaran
                                            </button>
                                        </form>

                                    @elseif($payment->status === 'menunggu_verifikasi')
                                        <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4">
                                            <p class="font-bold text-blue-800">
                                                Pengajuan Pembayaran Sedang Diperiksa
                                            </p>
                                            <p class="mt-1 text-sm text-blue-700">
                                                Bukti pembayaran sudah dikirim. Silakan tunggu verifikasi Admin.
                                            </p>

                                            @if($payment->bukti_pembayaran)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('supabase')->url($payment->bukti_pembayaran) }}"
                                                     alt="Bukti pembayaran"
                                                     class="mt-4 w-full max-w-xs rounded-xl border border-blue-200">
                                            @endif

                                            @if($payment->diajukan_pada)
                                                <p class="mt-3 text-xs text-blue-600">
                                                    Diajukan pada:
                                                    {{ $payment->diajukan_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif
                                        </div>

                                    @elseif($payment->status === 'ditolak')
                                        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4">
                                            <p class="font-bold text-red-800">
                                                Pengajuan Pembayaran Ditolak
                                            </p>
                                            <p class="mt-2 text-sm text-red-700">
                                                Alasan: {{ $payment->catatan ?? 'Tidak ada keterangan.' }}
                                            </p>
                                        </div>

                                        <form action="{{ route('user.orders.ajukan-pembayaran', $order) }}"
                                              method="POST"
                                              enctype="multipart/form-data"
                                              class="mt-5"
                                              onsubmit="return confirm('Yakin ingin mengirim ulang bukti pembayaran?')">
                                            @csrf
                                            @method('PATCH')

                                            <label class="mb-2 block text-sm font-bold text-blue-950">
                                                Upload Ulang Bukti Pembayaran
                                            </label>

                                            <input type="file"
                                                   name="bukti_pembayaran"
                                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                   required
                                                   class="block w-full rounded-xl border border-blue-200 bg-white p-3 text-sm text-slate-600">

                                            <button type="submit"
                                                    class="mt-4 w-full rounded-xl bg-blue-800 px-5 py-3 font-bold text-white hover:bg-blue-950">
                                                Kirim Ulang Bukti Pembayaran
                                            </button>
                                        </form>

                                    @elseif($payment->status === 'dibayar')
                                        <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4">
                                            <p class="font-bold text-green-800">
                                                ✓ Pembayaran Berhasil Diverifikasi
                                            </p>
                                            <p class="mt-2 text-sm text-green-700">
                                                Pembayaran telah disetujui Admin. Pesanan dapat diproses Penjual.
                                            </p>

                                            @if($payment->diverifikasi_pada)
                                                <p class="mt-2 text-xs text-green-700">
                                                    Diverifikasi pada:
                                                    {{ $payment->diverifikasi_pada->format('d-m-Y H:i') }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    <div class="mt-4 rounded-lg border border-red-100 bg-red-50 p-4">
                                        <p class="font-bold text-red-700">
                                            Data pembayaran belum tersedia
                                        </p>
                                        <p class="mt-1 text-sm text-red-600">
                                            Silakan hubungi Admin.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- INFORMASI COD --}}
                        @if($order->metode_pembayaran === 'cod')
                            <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-5">
                                <h4 class="font-bold text-blue-800">
                                    Cash on Delivery (COD)
                                </h4>

                                <p class="mt-2 text-sm text-slate-600">
                                    Bayar langsung kepada kurir ketika barang diterima.
                                    Setelah menerima barang dan membayar, konfirmasikan penerimaan di bawah.
                                </p>
                            </div>
                        @endif

                        {{-- KONFIRMASI PENERIMAAN --}}
                        @if($order->status === 'dikirim')
                            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-5">
                                <h4 class="font-bold text-green-800">
                                    Pesanan Sedang Dikirim
                                </h4>

                                @if($order->metode_pembayaran === 'cod')
                                    <p class="mt-2 text-sm text-green-700">
                                        Pastikan barang sudah diterima dan pembayaran COD sudah kamu berikan kepada kurir.
                                    </p>
                                @else
                                    <p class="mt-2 text-sm text-green-700">
                                        Jika barang sudah diterima, silakan konfirmasi penerimaan.
                                    </p>
                                @endif

                                <form action="{{ route('user.orders.diterima', $order) }}"
                                      method="POST"
                                      class="mt-4"
                                      onsubmit="return confirm('Pastikan barang sudah diterima. Untuk COD, pastikan pembayaran sudah diberikan kepada kurir. Lanjutkan konfirmasi?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="w-full rounded-xl bg-green-700 px-5 py-3 font-bold text-white hover:bg-green-800">
                                        {{ $order->metode_pembayaran === 'cod'
                                            ? 'Konfirmasi Barang Diterima & COD Dibayar'
                                            : 'Konfirmasi Barang Diterima' }}
                                    </button>
                                </form>
                            </div>
                        @endif

                        {{-- PESANAN SELESAI --}}
                        @if($order->status === 'selesai')
                            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-5">
                                @if($order->metode_pembayaran === 'cod')
                                    <p class="text-lg font-extrabold text-green-800">
                                        ✓ Pembelian Berhasil!
                                    </p>
                                    <p class="mt-2 text-sm text-green-700">
                                        Terima kasih sudah berbelanja di SEKENOVA!
                                        Pembayaran COD telah dikonfirmasi.
                                    </p>
                                @else
                                    <p class="font-bold text-green-800">
                                        ✓ Transaksi Selesai
                                    </p>
                                    <p class="mt-1 text-sm text-green-700">
                                        Terima kasih telah berbelanja di SEKENOVA!
                                    </p>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>

            @empty
                <div class="rounded-2xl border border-blue-100 bg-white p-12 text-center shadow-sm">
                    <div class="mb-4 text-5xl">🛍️</div>

                    <h3 class="text-xl font-bold text-blue-950">
                        Belum Ada Pesanan
                    </h3>

                    <p class="mt-2 text-sm text-slate-600">
                        Kamu belum memiliki riwayat pembelian.
                    </p>

                    <a href="{{ route('catalog.index') }}"
                       class="mt-5 inline-block rounded-xl bg-blue-800 px-6 py-3 font-bold text-white hover:bg-blue-950">
                        Mulai Belanja
                    </a>
                </div>
            @endforelse

            <div class="mt-6">
                {{ $orders->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
