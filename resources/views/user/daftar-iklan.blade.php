<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Iklan - SEKENOVA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-blue-950 font-sans">

    <header class="bg-white border-b border-blue-200">
        <div class="max-w-5xl mx-auto px-6 h-20
                    flex items-center justify-between gap-4">

            <a href="{{ route('user.dashboard') }}"
               class="font-extrabold text-xl text-blue-900">
                SEKENOVA
            </a>

            <a href="{{ route('user.dashboard') }}"
               class="text-sm font-semibold text-blue-700
                      hover:text-blue-900">
                Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12">

        <div class="mb-8">
            <span class="text-sm tracking-widest font-bold text-blue-600">
                ADVERTISING
            </span>

            <h1 class="text-3xl font-extrabold text-blue-950 mt-3">
                Daftar Iklan Produk
            </h1>

            <p class="text-slate-600 mt-3">
                Pilih barang milikmu yang akan dipromosikan.
            </p>
        </div>

        {{-- PAKET PILIHAN --}}
        <div class="bg-white border border-blue-200 rounded-2xl
                    shadow-sm p-6 mb-6">

            <p class="text-sm text-slate-500">
                Paket yang Dipilih
            </p>

            <h2 class="text-xl font-bold text-blue-950 mt-2">
                {{ $package->name }}
            </h2>

            <p class="text-2xl font-extrabold text-blue-800 mt-3">
                Rp{{ number_format($package->price, 0, ',', '.') }}
            </p>

            <p class="text-sm text-slate-500 mt-2">
                Durasi {{ $package->duration_days }} hari sejak iklan aktif
            </p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200
                        rounded-xl p-4 text-red-700 mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200
                        rounded-xl p-4 text-red-700 mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- PILIH PRODUK --}}
        <div class="bg-white border border-blue-200
                    rounded-2xl shadow-sm p-6">

            <h2 class="text-xl font-bold text-blue-950 mb-2">
                Pilih Barang untuk Dipromosikan
            </h2>

            <p class="text-sm text-slate-500 mb-6">
                Hanya barang yang sudah disetujui Admin 1
                dan memiliki stok yang dapat dipilih.
            </p>

            <form method="POST"
                  action="{{ route('user.iklan.store') }}">

                @csrf

                <input type="hidden"
                       name="ad_package_id"
                       value="{{ $package->id }}">

                <div class="space-y-3">

                    @forelse($products as $product)

                        @php
                            $blocked = in_array(
                                $product->id,
                                $blockedProductIds
                            );
                        @endphp

                        <label class="flex items-center justify-between
                                      gap-4 border border-blue-100
                                      rounded-xl p-4
                                      {{ $blocked
                                          ? 'bg-slate-50 opacity-70'
                                          : 'hover:border-blue-400 cursor-pointer' }}">

                            <div class="flex items-center gap-4 min-w-0">

                                <input type="radio"
                                       name="product_id"
                                       value="{{ $product->id }}"
                                       class="w-5 h-5 accent-blue-700"
                                       {{ $blocked ? 'disabled' : 'required' }}>

                                <div class="min-w-0">
                                    <p class="font-bold text-blue-950">
                                        {{ $product->name }}
                                    </p>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                        · Stok {{ $product->stock }}
                                    </p>

                                    @if($blocked)
                                        <p class="text-xs text-amber-700 mt-1">
                                            Sudah memiliki pengajuan atau iklan aktif
                                        </p>
                                    @endif
                                </div>

                            </div>

                            <span class="text-xs font-semibold whitespace-nowrap
                                         text-green-700 bg-green-50
                                         px-3 py-1 rounded-full">
                                Disetujui
                            </span>

                        </label>

                    @empty

                        <div class="text-center py-10">
                            <p class="font-bold text-blue-950">
                                Belum Ada Barang yang Bisa Dipromosikan
                            </p>

                            <p class="text-sm text-slate-500 mt-2">
                                Tambahkan barang terlebih dahulu dan
                                tunggu persetujuan Admin 1.
                            </p>
                        </div>

                    @endforelse

                </div>

                <div class="mt-7 border-t border-blue-100 pt-6">

                    <p class="text-sm text-slate-600 mb-5">
                        Pengajuan tidak langsung mengaktifkan iklan.
                        Pembayaran harus dikonfirmasi Admin Keuangan terlebih dahulu.
                    </p>

                    <button type="submit"
                            @if($products->isEmpty() ||
                                $products->every(fn ($product) =>
                                    in_array($product->id, $blockedProductIds)))
                                disabled
                            @endif
                            class="w-full rounded-xl px-6 py-3
                                   bg-blue-700 text-white
                                   font-bold hover:bg-blue-800
                                   disabled:opacity-50
                                   disabled:cursor-not-allowed">
                        Ajukan Iklan
                    </button>
                </div>

            </form>
        </div>

    </main>
</body>
</html>