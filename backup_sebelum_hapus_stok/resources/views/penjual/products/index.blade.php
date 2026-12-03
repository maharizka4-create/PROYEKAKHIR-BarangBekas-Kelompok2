<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Barang Saya</h2>
    </x-slot>

    @php
        $badge = [
            'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'pending'  => ['Menunggu',  'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'rejected' => ['Ditolak',   'bg-red-50 text-red-700 ring-red-600/20'],
        ];

        // Alamat foto barang (aman: kalau gagal, tampil huruf pertama)
        $fotoBarang = fn ($p) => $p?->imageUrl();

        $dariUser = request()->routeIs('user.products.*');
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-slate-600">
                    Kelola barang bekas yang kamu jual di SEKENOVA.
                </p>

                <a href="{{ route($dariUser ? 'user.products.create' : 'penjual.products.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white px-5 py-2.5 rounded-xl
                          text-sm font-semibold transition self-start shadow-sm
                          focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                         viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>

                    Tambah barang
                </a>
            </div>

            {{-- NOTIFIKASI SUKSES --}}
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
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
            <div class="bg-white rounded-2xl ring-1 ring-blue-200 shadow-sm overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">

                        <thead>
                            <tr class="bg-blue-50 text-blue-900">
                                <th class="border border-blue-200 px-4 py-3 text-center font-semibold w-14">No</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Barang</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Harga</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Kondisi</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Status</th>
                                <th class="border border-blue-200 px-4 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($products as $product)

                                @php
                                    [$label, $kelas] = $badge[$product->status]
                                        ?? ['Tidak diketahui', 'bg-gray-50 text-gray-700 ring-gray-500/20'];

                                    $foto = $fotoBarang($product);
                                @endphp

                                <tr class="hover:bg-blue-50/50">

                                    {{-- NO --}}
                                    <td class="border border-blue-200 px-4 py-3 text-center text-slate-500">
                                        {{ method_exists($products, 'firstItem') ? $products->firstItem() + $loop->index : $loop->iteration }}
                                    </td>

                                    {{-- BARANG --}}
                                    <td class="border border-blue-200 px-4 py-3">
                                        <div class="flex items-center gap-3">

                                            <div class="w-14 h-14 flex-shrink-0 overflow-hidden rounded-xl bg-blue-50 ring-1 ring-blue-100
                                                        flex items-center justify-center text-lg font-bold text-blue-300">
                                                @if ($foto)
                                                    <img src="{{ $foto }}"
                                                         alt="{{ $product->name }}"
                                                         class="w-full h-full object-cover"
                                                         onerror="this.style.display='none'">
                                                @else
                                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">
                                                    {{ $product->name }}
                                                </p>
                                                <p class="text-slate-500">
                                                    {{ $product->category ?: '-' }}
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- HARGA --}}
                                    <td class="border border-blue-200 px-4 py-3 font-semibold text-blue-800 whitespace-nowrap">
                                        Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}
                                    </td>

                                    {{-- KONDISI --}}
                                    <td class="border border-blue-200 px-4 py-3 text-slate-700">
                                        {{ $product->condition ? str_replace('_', ' ', ucfirst($product->condition)) : '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="border border-blue-200 px-4 py-3 max-w-xs">

                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $kelas }}">
                                            {{ $label }}
                                        </span>

                                        @if ($product->status === 'rejected' && $product->alasan_penolakan)
                                            <p class="text-xs text-red-700 mt-1.5">
                                                {{ $product->alasan_penolakan }}
                                            </p>
                                        @endif

                                    </td>

                                    {{-- AKSI --}}
                                    <td class="border border-blue-200 px-4 py-3">

                                        <div class="flex items-center gap-3 whitespace-nowrap">

                                            {{-- DETAIL --}}
                                            <a href="{{ route($dariUser ? 'user.products.show' : 'penjual.products.show', $product) }}"
                                               class="font-semibold text-slate-700 hover:text-blue-800">
                                                Detail
                                            </a>

                                            {{-- PROMOSIKAN --}}
                                            @if ($product->status === 'approved')
                                                <a href="{{ $dariUser
                                                            ? route('user.dashboard') . '#syarat-promosi'
                                                            : route('penjual.products.promosikan', $product) }}"
                                                   class="font-semibold text-blue-700 hover:text-blue-900">
                                                    Promosikan
                                                </a>
                                            @endif

                                            {{-- EDIT --}}
                                            <a href="{{ route($dariUser ? 'user.products.edit' : 'penjual.products.edit', $product) }}"
                                               class="font-semibold text-slate-700 hover:text-blue-800">
                                                Edit
                                            </a>

                                            {{-- HAPUS --}}
                                            <form action="{{ route($dariUser ? 'user.products.destroy' : 'penjual.products.destroy', $product) }}"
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
                                    <td colspan="6" class="border border-blue-200 px-5 py-12 text-center">

                                        <p class="font-semibold text-slate-800">
                                            Belum ada barang
                                        </p>

                                        <p class="text-slate-500 mt-1">
                                            Tambahkan barang pertamamu untuk mulai berjualan.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

            {{-- PAGINATION --}}
            <div>
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>