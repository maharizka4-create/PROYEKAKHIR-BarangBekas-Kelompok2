
<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Verifikasi Barang</h2>
            <p class="mt-1 text-sm text-gray-500">
                Periksa dan tentukan barang yang layak ditampilkan di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="py-5">
        <div class="mx-auto max-w-7xl space-y-5 sm:px-6 lg:px-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <span class="font-semibold">Berhasil!</span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi error --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <p class="mb-1 font-semibold">Terjadi kesalahan:</p>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Pencarian --}}
            <div class="rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                <form method="GET"
                      action="{{ route('admin.verifikasi.index') }}"
                      class="flex flex-col gap-3 sm:flex-row">

                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari nama barang..."
                            class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Cari Barang
                    </button>

                    @if (request('q'))
                        <a href="{{ route('admin.verifikasi.index') }}"
                           class="rounded-lg border border-gray-200 px-5 py-2.5 text-center text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- Tabel Verifikasi --}}
            <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

                <div class="flex flex-col gap-1 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">
                            Daftar Barang Menunggu Verifikasi
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Tinjau informasi barang sebelum menyetujui atau menolaknya.
                        </p>
                    </div>

                    <span class="mt-2 w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 sm:mt-0">
                        {{ $products->total() }} Barang
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Barang</th>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Penjual</th>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Kategori</th>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Harga</th>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Stok</th>
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">Kondisi</th>
                                <th class="whitespace-nowrap px-5 py-3 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $p)
                                <tr class="transition hover:bg-blue-50/40">

                                    {{-- Nama dan deskripsi barang --}}
                                    <td class="min-w-56 px-5 py-4">
                                        <p class="font-semibold text-gray-800">
                                            {{ $p->name }}
                                        </p>
                                        <p class="mt-1 max-w-xs text-xs leading-relaxed text-gray-500">
                                            {{ $p->description }}
                                        </p>
                                    </td>

                                    {{-- Penjual --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $p->penjual->name ?? '-' }}
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                            {{ $p->category ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Harga --}}
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-gray-800">
                                        Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}
                                    </td>

                                    {{-- Stok --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $p->stock ?? 0 }}
                                    </td>

                                    {{-- Kondisi --}}
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                            {{ $p->condition ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="min-w-52 px-5 py-4" x-data="{ tolak: false }">
                                        <div class="flex items-center justify-center gap-2">

                                            {{-- Setujui --}}
                                            <form method="POST"
                                                  action="{{ route('admin.verifikasi.setujui', $p) }}"
                                                  onsubmit="return confirm('Setujui barang ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-700">
                                                    Setujui
                                                </button>
                                            </form>

                                            {{-- Tolak --}}
                                            <button type="button"
                                                    @click="tolak = !tolak"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                                Tolak
                                            </button>
                                        </div>

                                        {{-- Form alasan penolakan --}}
                                        <form x-show="tolak"
                                              x-cloak
                                              method="POST"
                                              action="{{ route('admin.verifikasi.tolak', $p) }}"
                                              class="mt-3 space-y-2">

                                            @csrf
                                            @method('PATCH')

                                            <textarea
                                                name="alasan_penolakan"
                                                rows="3"
                                                required
                                                minlength="10"
                                                maxlength="500"
                                                placeholder="Tulis alasan penolakan (minimal 10 karakter)..."
                                                class="w-full rounded-lg border border-gray-200 text-xs focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                            ></textarea>

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-700">
                                                Kirim Penolakan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <p class="font-semibold text-gray-700">
                                            Tidak ada barang yang menunggu verifikasi.
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Barang baru dari penjual akan muncul di halaman ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($products->hasPages())
                    <div class="border-t border-gray-100 px-5 py-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-admin-layout>
