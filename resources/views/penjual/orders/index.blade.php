
<x-app-layout>
    <x-slot name="header">
        <div class="rounded-2xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-600 px-5 py-5 text-white shadow-md">
            <h2 class="text-3xl font-extrabold">Pesanan Masuk</h2>
            <p class="mt-2 text-sm text-blue-100">
                Kelola pesanan dan proses pengiriman barang SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 font-semibold text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="font-bold">Pengiriman belum berhasil:</p>
                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-8">
                    <h3 class="text-3xl font-extrabold text-blue-950">
                        Daftar Pesanan
                    </h3>
                    <p class="mt-2 text-sm text-blue-700">
                        Periksa pesanan pembeli, kemudian masukkan informasi pengiriman.
                    </p>
                </div>

                @forelse($orders as $order)
                    <div class="mb-5 rounded-2xl border border-blue-100 bg-slate-50 p-5">

                        {{-- INFORMASI PESANAN --}}
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h4 class="text-lg font-extrabold text-blue-950">
                                    Pesanan #{{ $order->kode ?? $order->id }}
                                </h4>

                                <p class="mt-2 text-sm text-slate-600">
                                    Pembeli:
                                    <span class="font-semibold text-slate-800">
                                        {{ $order->pembeli->name ?? '-' }}
                                    </span>
                                </p>

                                <p class="text-sm text-slate-600">
                                    Tanggal:
                                    {{ $order->created_at?->format('d M Y, H:i') }}
                                </p>

                                <p class="text-sm text-slate-600">
                                    Metode pembayaran:
                                    <span class="font-semibold uppercase">
                                        {{ $order->metode_pembayaran ?? '-' }}
                                    </span>
                                </p>
                            </div>

                            <div>
                                @if($order->metode_pembayaran === 'cod' && $order->status === \App\Models\Order::SELESAI)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-800">
                                        Berhasil COD
                                    </span>
                                @elseif($order->status === \App\Models\Order::DIKIRIM)
                                    <span class="inline-flex rounded-full bg-violet-100 px-4 py-2 text-xs font-bold text-violet-800">
                                        Sedang Dikirim
                                    </span>
                                @elseif($order->metode_pembayaran === 'cod' && $order->status === \App\Models\Order::MENUNGGU_PEMBAYARAN)
                                    <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-800">
                                        Menunggu Pengiriman COD
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-xs font-bold text-blue-800">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- DAFTAR BARANG --}}
                        <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                            <h5 class="mb-3 font-bold text-blue-950">
                                Barang yang dipesan
                            </h5>

                            @foreach($order->items as $item)
                                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 py-3 last:border-0 sm:flex-row">
                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $item->nama_barang }}
                                        </p>
                                        <p class="text-sm text-slate-500">
                                            Jumlah: {{ $item->jumlah }} barang
                                        </p>
                                    </div>

                                    <p class="font-bold text-blue-800">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach

                            <div class="mt-3 flex justify-between border-t border-slate-200 pt-3">
                                <span class="font-bold text-slate-700">Total pesanan</span>
                                <span class="font-extrabold text-blue-900">
                                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        {{-- FORM PENGIRIMAN QRIS / TRANSFER --}}
                        @if(
                            in_array($order->metode_pembayaran, ['qris', 'transfer'], true)
                            && $order->status === \App\Models\Order::DIBAYAR
                            && $order->payment
                            && $order->payment->status === \App\Models\Payment::DIBAYAR
                        )
                            <form action="{{ route('user.sales.orders.kirim', $order) }}"
                                  method="POST"
                                  class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-5">

                                @csrf
                                @method('PATCH')

                                <h5 class="mb-4 font-bold text-blue-950">
                                    Informasi Pengiriman
                                </h5>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Nama Kurir / Ekspedisi
                                        </label>

                                        <select name="kurir" required
                                                class="w-full rounded-xl border-slate-300 text-sm">
                                            <option value="">Pilih kurir</option>
                                            <option value="JNE">JNE</option>
                                            <option value="J&T Express">J&T Express</option>
                                            <option value="SiCepat">SiCepat</option>
                                            <option value="AnterAja">AnterAja</option>
                                            <option value="Pos Indonesia">Pos Indonesia</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Nomor Resi
                                        </label>

                                        <input type="text" name="nomor_resi"
                                               required maxlength="100"
                                               placeholder="Masukkan nomor resi"
                                               class="w-full rounded-xl border-slate-300 text-sm">
                                    </div>
                                </div>

                                <button type="submit"
                                        onclick="return confirm('Apakah barang benar-benar sudah diserahkan kepada kurir?')"
                                        class="mt-5 w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 sm:w-auto">
                                    Kirim Pesanan
                                </button>
                            </form>

                        {{-- FORM PENGIRIMAN COD --}}
                        @elseif(
                            $order->metode_pembayaran === 'cod'
                            && $order->status === \App\Models\Order::MENUNGGU_PEMBAYARAN
                        )
                            <form action="{{ route('user.sales.orders.kirim', $order) }}"
                                  method="POST"
                                  class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-5">

                                @csrf
                                @method('PATCH')

                                <h5 class="mb-2 font-bold text-blue-950">
                                    Informasi Pengiriman COD
                                </h5>

                                <p class="mb-4 text-sm text-slate-600">
                                    Pembayaran dilakukan saat barang diterima. Masukkan kurir dan nomor resi untuk memproses pengiriman.
                                </p>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Nama Kurir / Ekspedisi
                                        </label>

                                        <select name="kurir" required
                                                class="w-full rounded-xl border-slate-300 text-sm">
                                            <option value="">Pilih kurir</option>
                                            <option value="JNE">JNE</option>
                                            <option value="J&T Express">J&T Express</option>
                                            <option value="SiCepat">SiCepat</option>
                                            <option value="AnterAja">AnterAja</option>
                                            <option value="Pos Indonesia">Pos Indonesia</option>
                                            <option value="GoSend">GoSend</option>
                                            <option value="GrabExpress">GrabExpress</option>
                                            <option value="Kurir Toko">Kurir Toko</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Nomor Resi
                                        </label>

                                        <input type="text" name="nomor_resi"
                                               required maxlength="100"
                                               placeholder="Masukkan nomor resi"
                                               class="w-full rounded-xl border-slate-300 text-sm">
                                    </div>
                                </div>

                                <button type="submit"
                                        onclick="return confirm('Apakah barang benar-benar sudah diserahkan kepada kurir?')"
                                        class="mt-5 w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 sm:w-auto">
                                    Kirim Pesanan COD
                                </button>
                            </form>

                        {{-- PESANAN DIKIRIM ATAU SELESAI --}}
                        @elseif(in_array($order->status, [
                            \App\Models\Order::DIKIRIM,
                            \App\Models\Order::SELESAI
                        ]))
                            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-5">
                                <h5 class="font-bold text-green-800">
                                    Informasi Pengiriman
                                </h5>

                                <p class="mt-2 text-sm text-slate-700">
                                    Kurir: <strong>{{ $order->kurir ?? '-' }}</strong>
                                </p>

                                <p class="text-sm text-slate-700">
                                    Nomor resi: <strong>{{ $order->nomor_resi ?? '-' }}</strong>
                                </p>

                                @if($order->dikirim_pada)
                                    <p class="mt-1 text-xs text-slate-500">
                                        Dikirim pada:
                                        {{ $order->dikirim_pada->format('d M Y, H:i') }}
                                    </p>
                                @endif

                                @if($order->metode_pembayaran === 'cod' && $order->status === \App\Models\Order::SELESAI)
                                    <div class="mt-4 rounded-xl border border-emerald-200 bg-white p-4">
                                        <p class="font-extrabold text-emerald-700">
                                            Berhasil COD!
                                        </p>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Pembeli telah mengonfirmasi penerimaan barang dan pembayaran COD.
                                            Barang berhasil terjual.
                                        </p>
                                    </div>
                                @endif
                            </div>

                        @else
                            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                                Pesanan belum dapat dikirim. Untuk pembayaran QRIS, tunggu verifikasi Admin Keuangan terlebih dahulu.
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="rounded-3xl border border-blue-200 bg-blue-50 px-6 py-16 text-center">
                        <div class="mb-4 text-5xl">📦</div>

                        <h4 class="text-2xl font-extrabold text-blue-950">
                            Belum Ada Pesanan Masuk
                        </h4>

                        <p class="mt-3 text-sm text-blue-700">
                            Pesanan dari pembeli akan muncul di halaman ini.
                        </p>
                    </div>
                @endforelse

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
