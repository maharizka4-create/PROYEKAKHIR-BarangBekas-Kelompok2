<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Barang Saya</h2>
    </x-slot>

    @php
        $badge = [
            'approved' => ['Disetujui', 'bg-green-50 text-green-700 ring-green-600/20'],
            'pending'  => ['Menunggu',  'bg-yellow-50 text-yellow-700 ring-yellow-600/20'],
            'rejected' => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-coklat-700">
                    Kelola barang bekas yang kamu jual di SEKENOVA.
                </p>

                <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.create' : 'penjual.products.create')}}"
                   class="inline-flex items-center gap-2 bg-coklat-800 hover:bg-coklat-900 text-white px-5 py-2.5 rounded-xl
                          text-sm font-semibold transition self-start
                          focus:outline-none focus-visible:ring-2 focus-visible:ring-coklat-500 focus-visible:ring-offset-2">

                    <svg class="w-4 h-4"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.5"
                         viewBox="0 0 24 24"
                         aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>

                    Tambah barang
                </a>
            </div>

            {{-- NOTIFIKASI SUKSES --}}
            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if (session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- TABEL BARANG --}}
            <div class="bg-white rounded-3xl border border-coklat-100 shadow-sm overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-coklat-50 text-coklat-800">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Barang</th>
                            <th class="px-5 py-3 font-semibold">Harga</th>
                            <th class="px-5 py-3 font-semibold">Stok</th>
                            <th class="px-5 py-3 font-semibold">Kondisi</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-coklat-100">

                        @forelse ($products as $product)

                            @php
                                [$label, $kelas] = $badge[$product->status]
                                    ?? ['Tidak diketahui', 'bg-gray-50 text-gray-700 ring-gray-500/20'];

                                $terjual = $product->status === 'approved' && (int) $product->stock <= 0;
                            @endphp

                            <tr>

                                {{-- BARANG --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">

                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-12 h-12 object-cover rounded-xl flex-shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-coklat-50 flex-shrink-0"></div>
                                        @endif

                                        <div class="min-w-0">
                                            <p class="font-semibold text-coklat-950">
                                                {{ $product->name }}
                                            </p>

                                            <p class="text-coklat-600">
                                                {{ $product->category ?: '-' }}
                                            </p>
                                        </div>

                                    </div>
                                </td>

                                {{-- HARGA --}}
                                <td class="px-5 py-4 font-semibold text-coklat-800 whitespace-nowrap">
                                    Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- STOK --}}
                                <td class="px-5 py-4 text-coklat-950">
                                    {{ $product->stock ?? 0 }}
                                </td>

                                {{-- KONDISI --}}
                                <td class="px-5 py-4 text-coklat-950">
                                    {{ $product->condition ? str_replace('_', ' ', ucfirst($product->condition)) : '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4 max-w-xs">

                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $kelas }}">
                                        {{ $terjual ? 'Terjual' : $label }}
                                    </span>

                                    @if ($product->status === 'rejected' && $product->alasan_penolakan)
                                        <p class="text-xs text-red-700 mt-1.5">
                                            {{ $product->alasan_penolakan }}
                                        </p>
                                    @endif

                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3 whitespace-nowrap">

                                        {{-- DETAIL --}}
                                        <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.show' : 'penjual.products.show', $product) }}"
                                           class="font-semibold text-coklat-700 hover:text-coklat-900">
                                            Detail
                                        </a>

                                        {{-- PROMOSIKAN --}}
                                        @if ($product->status === 'approved')
                                            <a href="{{request()->routeIs('user.products.*')
                                                        ? route('user.dashboard') . '#syarat-promosi'
                                                        : route('penjual.products.promosikan', $product)  }}"
                                               class="font-semibold text-blue-700 hover:text-blue-900">
                                                Promosikan
                                            </a>
                                        @endif

                                        {{-- EDIT --}}
                                        <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.edit' : 'penjual.products.edit', $product) }}"
                                           class="font-semibold text-coklat-700 hover:text-coklat-900">
                                            Edit
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route(request()->routeIs('user.products.*') ? 'user.products.destroy' : 'penjual.products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus barang ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-semibold text-red-600 hover:text-red-800">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">

                                    <p class="font-semibold text-coklat-800">
                                        Belum ada barang
                                    </p>

                                    <p class="text-coklat-600 mt-1">
                                        Tambahkan barang pertamamu untuk mulai berjualan.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div>
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>