<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Pesanan Masuk</h2>
    </x-slot>

    @php
        $badge = [
            'menunggu_pembayaran' => ['Belum dibayar',  'bg-yellow-50 text-yellow-700 ring-yellow-600/20'],
            'dibayar'             => ['Perlu dikirim',  'bg-blue-50 text-blue-700 ring-blue-600/20'],
            'dikirim'             => ['Dikirim',        'bg-purple-50 text-purple-700 ring-purple-600/20'],
            'selesai'             => ['Selesai',        'bg-green-50 text-green-700 ring-green-600/20'],
            'dibatalkan'          => ['Dibatalkan',     'bg-red-50 text-red-700 ring-red-600/20'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @forelse ($orders as $order)
                @php
                    $siapDikirim = $order->isSiapDikirim();
                    [$label, $kelas] = $badge[$siapDikirim ? 'dibayar' : $order->status]
                        ?? [ucfirst(str_replace('_', ' ', $order->status)), 'bg-gray-50 text-gray-700 ring-gray-500/20'];
                    $metode = $order->metode_pembayaran === 'cod' ? 'Bayar di tempat (COD)' : 'Transfer';
                @endphp

                <article class="bg-white rounded-3xl border border-coklat-100 shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-coklat-950">{{ $order->kode }}</p>
                            <p class="text-sm text-coklat-700 mt-1">Pembeli: {{ $order->pembeli->name ?? '-' }}</p>
                            <p class="text-sm text-coklat-700">Kirim ke: {{ $order->alamat_pengiriman ?: '-' }}</p>
                            <p class="text-sm text-coklat-700">Pembayaran: {{ $metode }}</p>
                        </div>

                        <span class="self-start px-3 py-1 rounded-full text-xs font-medium ring-1 ring-inset whitespace-nowrap {{ $kelas }}">
                            {{ $label }}
                        </span>
                    </div>

                    <ul class="mt-4 divide-y divide-coklat-100 text-sm border-t border-coklat-100">
                        @foreach ($order->items as $item)
                            <li class="flex items-center justify-between gap-3 py-2">
                                <span class="text-coklat-950">{{ $item->nama_barang }} x{{ $item->jumlah }}</span>
                                <span class="font-semibold text-coklat-800">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($siapDikirim)
                        <form action="{{ route('penjual.orders.kirim', $order) }}" method="POST" class="mt-4"
                              onsubmit="return confirm('Tandai pesanan ini sudah dikirim?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="bg-coklat-800 hover:bg-coklat-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-coklat-500 focus-visible:ring-offset-2">
                                Tandai dikirim
                            </button>
                        </form>
                    @elseif ($order->status === 'menunggu_pembayaran')
                        <p class="mt-4 text-sm text-coklat-600">
                            Menunggu pembeli membayar dan admin memverifikasi pembayaran.
                        </p>
                    @endif
                </article>
            @empty
                <div class="bg-white rounded-3xl border border-coklat-100 shadow-sm text-center py-12 px-6">
                    <p class="font-semibold text-coklat-800">Belum ada pesanan masuk</p>
                    <p class="text-sm text-coklat-600 mt-1">Pesanan akan muncul di sini setelah pembeli checkout.</p>
                </div>
            @endforelse

            <div>{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>