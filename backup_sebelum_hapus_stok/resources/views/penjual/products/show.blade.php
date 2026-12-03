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

            <div class="bg-white rounded-3xl border border-blue-100 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row gap-6">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                             class="w-full sm:w-52 h-52 object-cover rounded-2xl flex-shrink-0">
                    @endif

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <h3 class="text-xl font-bold text-blue-950">{{ $product->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $kelas }}">
                                {{ $terjual ? 'Terjual' : $label }}
                            </span>
                        </div>

                        <p class="text-xl font-bold text-blue-800 mt-2">
                            Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </p>

                        <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                            <div>
                                <dt class="text-blue-600">Kategori</dt>
                                <dd class="font-semibold text-blue-950">{{ $product->category ?: '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-blue-600">Kondisi</dt>
                                <dd class="font-semibold text-blue-950">
                                    {{ $product->condition ? str_replace('_', ' ', ucfirst($product->condition)) : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-blue-600">Stok</dt>
                                <dd class="font-semibold text-blue-950">{{ $product->stock ?? 0 }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

 
                {{-- DESKRIPSI BARANG --}}
                <div class="mt-8 border-t border-blue-100 pt-7">
                    <p class="text-sm font-semibold text-blue-700 mb-3">
                        Deskripsi Barang
                    </p>

                    <p class="text-sm text-blue-950 leading-7 whitespace-pre-line">
                        {{ $product->description ?: '-' }}
                    </p>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="mt-8 flex flex-wrap items-center gap-4">

                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.edit' : 'penjual.products.edit', $product) }}"
                    class="inline-flex items-center justify-center bg-blue-700 hover:bg-blue-800 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-md shadow-blue-700/20 transition duration-200">
                        Edit Barang
                    </a>

                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
                    class="inline-flex items-center justify-center border border-blue-200 bg-white hover:bg-blue-50 text-blue-700 px-6 py-3 rounded-xl text-sm font-semibold transition duration-200">
                        Kembali ke Daftar Barang
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>