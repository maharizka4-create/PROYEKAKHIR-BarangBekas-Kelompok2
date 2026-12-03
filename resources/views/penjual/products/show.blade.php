<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Detail Barang</h2>
    </x-slot>

    @php
        $badge = [
            'approved' => ['Disetujui', 'bg-green-50 text-green-700 ring-green-600/20'],
            'pending'  => ['Menunggu verifikasi', 'bg-yellow-50 text-yellow-700 ring-yellow-600/20'],
            'rejected' => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
        ];
        [$label, $kelas] = $badge[$product->status]
            ?? ['Tidak diketahui', 'bg-gray-50 text-gray-700 ring-gray-500/20'];
        $terjual = $product->status === 'approved' && (int) $product->stock <= 0;
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if ($product->status === 'rejected')
                <div class="rounded-2xl bg-red-50 border border-red-200 p-5">
                    <p class="font-semibold text-red-900">Barang ini ditolak admin</p>
                    <p class="text-sm text-red-800 mt-1">
                        {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
                    </p>
                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.edit' : 'penjual.products.edit', $product) }}"
                       class="inline-block mt-3 text-sm font-semibold text-red-900 underline underline-offset-2">
                        Perbaiki barang
                    </a>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-coklat-100 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row gap-6">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                             class="w-full sm:w-52 h-52 object-cover rounded-2xl flex-shrink-0">
                    @endif

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <h3 class="text-xl font-bold text-coklat-950">{{ $product->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $kelas }}">
                                {{ $terjual ? 'Terjual' : $label }}
                            </span>
                        </div>

                        <p class="text-xl font-bold text-coklat-800 mt-2">
                            Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </p>

                        <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                            <div>
                                <dt class="text-coklat-600">Kategori</dt>
                                <dd class="font-semibold text-coklat-950">{{ $product->category ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-coklat-600">Kondisi</dt>
                                <dd class="font-semibold text-coklat-950">
                                    {{ $product->condition ? str_replace('_', ' ', ucfirst($product->condition)) : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-coklat-600">Stok</dt>
                                <dd class="font-semibold text-coklat-950">{{ $product->stock ?? 0 }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-coklat-100">
                    <p class="text-sm text-coklat-600">Deskripsi</p>
                    <p class="text-coklat-950 mt-1 whitespace-pre-line">{{ $product->description ?: '-' }}</p>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.edit' : 'penjual.products.edit', $product) }}"
                       class="bg-coklat-800 hover:bg-coklat-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                        Edit barang
                    </a>
                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
                       class="text-sm font-semibold text-coklat-700 hover:text-coklat-900">
                        Kembali ke daftar barang
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>