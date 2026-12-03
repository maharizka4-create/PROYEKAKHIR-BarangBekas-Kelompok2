@php
    // Ambil alamat foto barang (aman: kalau gagal, tampil huruf pertama)
    $fotoBarang = fn ($barang) => $barang?->imageUrl();
@endphp

<x-admin-layout>
    <x-slot name="header">
        <h2>Kelola Barang</h2>
        <p>Pantau dan periksa barang yang ada di SEKENOVA.</p>
    </x-slot>

    {{-- Sembunyikan tulisan "Showing ... results" bawaan Laravel --}}
    <style>
        .paging p { display: none; }
    </style>

    <div class="space-y-6">

        {{-- FILTER --}}
        <form method="GET" action="{{ route('admin.products.index') }}"
              class="flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 lg:flex-row">

            <div class="relative flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang..."
                       class="w-full rounded-xl border-slate-200 py-3 pl-12 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <select name="kategori"
                    class="rounded-xl border-slate-200 py-3 text-sm focus:border-blue-600 focus:ring-blue-600 lg:w-56">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>
                    {{ $c->name }}
                </option>
                @endforeach
            </select>

            <select name="status"
                    class="rounded-xl border-slate-200 py-3 text-sm focus:border-blue-600 focus:ring-blue-600 lg:w-56">
                <option value="">Semua status</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            </select>

            <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-xl bg-blue-800 px-8 py-3 text-sm font-semibold text-white hover:bg-blue-900">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/>
                </svg>
                Cari
            </button>

            <a href="{{ route('admin.products.index') }}"
            style="background-color: #1e40af; color: white; border: 1px solid #1e40af;"
            class="inline-flex w-fit self-center items-center justify-center gap-2 rounded-xl px-8 py-3 text-sm font-semibold shadow-sm transition hover:opacity-90">

                <svg class="h-5 w-5"
                    fill="none"
                    stroke="white"
                    stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 4v6h6M20 20v-6h-6M5.6 15A8 8 0 0018.4 17M18.4 9A8 8 0 005.6 7"/>
                </svg>

                <span style="color: white;">Reset</span>
            </a>
        </form>

        {{-- DAFTAR BARANG --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">

            <div class="flex items-center justify-between bg-blue-900 px-5 py-3.5 text-white">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 7l-8-4-8 4m16 0v10l-8 4m-8-14v10l8 4m0-10L4 7m8 4l8-4"/>
                    </svg>
                    <span class="font-semibold">Daftar Barang</span>
                </div>
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                    Total: {{ $products->total() }} Barang
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-slate-900">
                            <th class="w-14 border border-blue-200 px-3 py-3 text-center font-semibold">No</th>
                            <th class="border border-blue-200 px-3 py-3 text-center font-semibold">Foto</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Nama Barang</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Penjual</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Kategori</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Harga</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Status</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
    

                    <tbody>
                        @forelse ($products as $p)
                            @php $foto = $fotoBarang($p); @endphp

                            <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} text-slate-900 transition hover:bg-blue-50">

                                {{-- NOMOR --}}
                                <td class="border border-blue-200 px-3 py-3 text-center text-slate-500">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                {{-- FOTO --}}
                                <td class="border border-blue-200 px-3 py-2">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center overflow-hidden rounded-lg bg-slate-100 text-lg font-bold text-slate-400">
                                        @if ($foto)
                                            <img src="{{ $foto }}"
                                                alt="{{ $p->name }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($p->name, 0, 1)) }}
                                        @endif
                                    </div>
                                </td>

                                {{-- NAMA BARANG --}}
                                <td class="border border-blue-200 px-4 py-3 font-semibold">
                                    {{ $p->name }}
                                </td>

                                {{-- PENJUAL --}}
                                <td class="border border-blue-200 px-4 py-3 text-slate-700">
                                    {{ $p->penjual->name ?? '-' }}
                                </td>

                                {{-- KATEGORI --}}
                                <td class="border border-blue-200 px-4 py-3 text-center">
                                    <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                                        {{ $p->category?->name ?? $p->getRawOriginal('category') ?? '-' }}
                                    </span>
                                </td>

                                {{-- HARGA --}}
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 font-semibold">
                                    Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td class="border border-blue-200 px-4 py-3 text-center">
                                    @if ($p->status === 'approved')
                                        <span class="text-xs font-semibold text-emerald-700">Disetujui</span>
                                    @elseif ($p->status === 'rejected')
                                        <span class="text-xs font-semibold text-red-700">Ditolak</span>
                                    @else
                                        <span class="text-xs font-semibold text-amber-700">Menunggu</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('admin.products.show', $p) }}"
                                        class="inline-flex items-center rounded-lg border border-blue-500 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                            Detail
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $p) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="border border-blue-200 px-6 py-10 text-center text-slate-400">
                                    Belum ada barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-blue-200 px-5 py-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                <span>
                    Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
                    dari {{ $products->total() }} data
                </span>
                <div class="paging">{{ $products->links() }}</div>
            </div>
        </div>

    </div>
</x-admin-layout>