<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl leading-tight text-blue-950">
            Detail Barang
        </h2>
    </x-slot>

    <div class="py-6 bg-blue-50/40 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- KARTU DETAIL BARANG --}}
            <div class="bg-white border border-blue-100 shadow-sm sm:rounded-2xl p-6 space-y-5">

                {{-- NAMA DAN STATUS --}}
                <div class="flex items-start justify-between gap-4">
                    <h3 class="text-2xl font-bold text-blue-950">
                        {{ $product->name }}
                    </h3>

                    @if ($product->status === 'approved')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            Disetujui
                        </span>
                    @elseif ($product->status === 'rejected')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            Ditolak
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                            Menunggu
                        </span>
                    @endif
                </div>

                {{-- FOTO PRODUK --}}
                @if ($product->imageUrl())
                    <div class="flex justify-center rounded-xl bg-blue-50 border border-blue-100 p-3">
                        <img src="{{ $product->imageUrl() }}"
                             alt="{{ $product->name }}"
                             class="w-full max-h-80 object-contain rounded-lg">
                    </div>
                @endif

                {{-- DESKRIPSI --}}
                <div class="rounded-xl bg-blue-50/70 p-4">
                    <p class="text-sm leading-relaxed text-slate-700">
                        {{ $product->description ?: 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                {{-- INFORMASI PRODUK --}}
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Harga</dt>
                        <dd class="font-bold text-blue-950">
                            Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Stok</dt>
                        <dd class="font-bold text-blue-950">
                            {{ $product->stock ?? 0 }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Kondisi</dt>
                        <dd class="font-bold text-blue-950">
                            {{ $product->condition ?: '-' }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Kategori</dt>
                        <dd class="font-bold text-blue-950">
                            {{ $product->category ?: '-' }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Penjual</dt>
                        <dd class="font-bold text-blue-950">
                            {{ $product->penjual->name ?? '-' }}
                        </dd>
                        <dd class="text-slate-500 text-xs mt-1">
                            {{ $product->penjual->email ?? '-' }}
                        </dd>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-4">
                        <dt class="text-blue-600 font-medium mb-1">Diunggah</dt>
                        <dd class="font-bold text-blue-950">
                            {{ $product->created_at?->format('d M Y, H:i') ?? '-' }}
                        </dd>
                    </div>

                </dl>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <div class="pt-2 pb-4">
                <a href="{{ route('admin.products.index') }}"
                style="display: inline-flex; align-items: center; gap: 8px;
                        padding: 12px 22px; background-color: #1e40af;
                        color: #ffffff; border-radius: 10px;
                        font-size: 12px; font-weight: 700;
                        text-transform: uppercase; letter-spacing: 1px;
                        text-decoration: none;">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>

                    Kembali ke Daftar
                </a>
            </div>

        </div>
    </div>
</x-admin-layout>