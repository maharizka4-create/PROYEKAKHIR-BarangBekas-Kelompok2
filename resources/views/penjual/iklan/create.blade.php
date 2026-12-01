<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Promosikan Barang
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <a href="{{ route('penjual.products.index') }}"
               class="text-sm font-semibold text-coklat-700 hover:text-coklat-900">
                ← Kembali ke Barang Saya
            </a>

            {{-- INFORMASI PRODUK --}}
            <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-coklat-950 mb-4">
                    Produk yang Akan Dipromosikan
                </h3>

                <div class="flex items-center gap-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-20 h-20 object-cover rounded-xl">
                    @else
                        <div class="w-20 h-20 rounded-xl bg-coklat-50"></div>
                    @endif

                    <div>
                        <p class="font-bold text-coklat-950">
                            {{ $product->name }}
                        </p>
                        <p class="text-sm text-coklat-600">
                            {{ $product->category }}
                        </p>
                        <p class="font-semibold text-coklat-800 mt-1">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PILIH PAKET --}}
            <div class="bg-white rounded-2xl border border-coklat-100 shadow-sm p-6">

                <h3 class="text-xl font-bold text-coklat-950">
                    Pilih Paket Promosi
                </h3>

                <p class="text-sm text-coklat-600 mt-1 mb-6">
                    Pilih paket yang sesuai dengan kebutuhan promosi produkmu.
                </p>

                @if($packages->isEmpty())

                    <div class="text-center py-10">
                        <div class="text-4xl mb-3">📢</div>
                        <p class="font-semibold text-coklat-800">
                            Belum Ada Paket Tersedia
                        </p>
                        <p class="text-sm text-coklat-600 mt-1">
                            Silakan kembali lagi nanti.
                        </p>
                    </div>

                @else

                    <form action="{{ route('penjual.products.promosikan.store', $product) }}"
                          method="POST">

                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            @foreach($packages as $package)
                                <label class="block cursor-pointer">

                                    <input type="radio"
                                           name="ad_package_id"
                                           value="{{ $package->id }}"
                                           class="peer sr-only"
                                           {{ old('ad_package_id') == $package->id ? 'checked' : '' }}
                                           required>

                                    <div class="h-full border-2 border-slate-200 rounded-2xl p-5
                                                transition peer-checked:border-blue-600
                                                peer-checked:bg-blue-50 hover:border-blue-300">

                                        <div class="flex justify-between items-start gap-3">
                                            <h4 class="font-bold text-lg text-coklat-950">
                                                {{ $package->name }}
                                            </h4>

                                            <span class="text-xs font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                                Tersedia
                                            </span>
                                        </div>

                                        <p class="text-sm text-coklat-600 mt-2">
                                            {{ $package->description ?: 'Paket promosi produk SEKENOVA.' }}
                                        </p>

                                        <p class="text-2xl font-bold text-blue-700 mt-5">
                                            Rp{{ number_format($package->price, 0, ',', '.') }}
                                        </p>

                                        <p class="text-sm text-coklat-600 mt-1">
                                            Durasi {{ $package->duration_days }} hari
                                        </p>

                                        <p class="text-xs text-blue-700 font-semibold mt-4">
                                            Pilih paket ini
                                        </p>

                                    </div>
                                </label>
                            @endforeach

                        </div>

                        <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-slate-200">

                            <a href="{{ route('penjual.products.index') }}"
                               class="px-5 py-3 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200">
                                Batal
                            </a>

                            <button type="submit"
                                    style="background-color: #1d4ed8; color: white;"
                                    class="px-6 py-3 rounded-xl font-semibold hover:bg-blue-800">
                                Lanjutkan Pembelian
                            </button>

                        </div>

                    </form>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>