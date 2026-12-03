<x-admin-keuangan-layout
    title="Manajemen Paket Iklan - SEKENOVA"
    header="Manajemen Paket Iklan"
>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-950">
                    Manajemen Paket Iklan
                </h1>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola harga dan durasi promosi iklan pengguna.
                </p>
            </div>

            {{-- TOMBOL TAMBAH PAKET --}}
            <a href="{{ route('admin-keuangan.paket-iklan.create') }}"
               style="background-color: #1d4ed8 !important; color: #ffffff !important;"
               class="inline-flex items-center justify-center gap-2
                      font-semibold px-5 py-3 rounded-xl shadow-sm
                      transition duration-200 whitespace-nowrap
                      hover:!bg-blue-800">

                <span class="text-xl font-bold" style="color: #ffffff;">+</span>
                <span style="color: #ffffff;">Tambah Paket</span>
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200
                        text-green-700 rounded-xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Total Paket</p>
                <h2 class="text-3xl font-bold text-blue-950 mt-2">
                    {{ \App\Models\AdPackage::count() }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Paket Aktif</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ \App\Models\AdPackage::where('is_active', true)->count() }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <p class="text-sm text-slate-500">Paket Nonaktif</p>
                <h2 class="text-3xl font-bold text-red-500 mt-2">
                    {{ \App\Models\AdPackage::where('is_active', false)->count() }}
                </h2>
            </div>

        </div>

        {{-- TABEL PAKET --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm overflow-hidden">

            {{-- JUDUL TABEL --}}
            <div class="border-b border-slate-200"
                 style="padding: 20px 28px !important; min-height: 65px; display: flex; align-items: center;">

                <h3 class="text-lg font-bold text-blue-950">
                    Daftar Paket Promosi
                </h3>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left border-collapse">

                    {{-- HEADER TABEL --}}
                    <thead class="bg-blue-50 text-blue-950">
                        <tr>
                            <th class="px-6 py-4 border border-slate-200">
                                No
                            </th>

                            <th class="px-6 py-4 border border-slate-200">
                                Nama Paket
                            </th>

                            <th class="px-6 py-4 border border-slate-200">
                                Durasi
                            </th>

                            <th class="px-6 py-4 border border-slate-200">
                                Harga
                            </th>

                            <th class="px-6 py-4 border border-slate-200">
                                Status
                            </th>

                            <th class="px-6 py-4 border border-slate-200 text-center">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    {{-- ISI TABEL --}}
                    <tbody>

                        @forelse($packages as $package)

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-4 text-slate-600 border border-slate-200">
                                    {{ $packages->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4 border border-slate-200">
                                    <p class="font-semibold text-slate-800">
                                        {{ $package->name }}
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $package->description ?: 'Tidak ada deskripsi' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-700 border border-slate-200">
                                    {{ $package->duration_days }} Hari
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800 border border-slate-200">
                                    Rp{{ number_format($package->price, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 border border-slate-200">

                                    @if($package->is_active)
                                        <span class="px-3 py-1 rounded-full
                                                     bg-green-100 text-green-700
                                                     text-xs font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full
                                                     bg-red-100 text-red-700
                                                     text-xs font-semibold">
                                            Nonaktif
                                        </span>
                                    @endif

                                </td>

                                <td class="px-6 py-4 border border-slate-200">
                                    <div class="flex justify-center items-center gap-2">

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin-keuangan.paket-iklan.edit', $package) }}"
                                           class="px-3 py-2 rounded-lg bg-amber-100
                                                  text-amber-700 hover:bg-amber-200
                                                  font-semibold">
                                            Edit
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('admin-keuangan.paket-iklan.destroy', $package) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-red-100
                                                           text-red-700 hover:bg-red-200
                                                           font-semibold">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="px-6 py-16 text-center border border-slate-200">

                                    <div class="text-4xl mb-3">📢</div>

                                    <h4 class="font-bold text-slate-800">
                                        Belum Ada Paket Iklan
                                    </h4>

                                    <p class="text-sm text-slate-500 mt-2">
                                        Silakan tambahkan paket promosi pertama.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $packages->links() }}
            </div>

        </div>

    </div>
</x-admin-keuangan-layout>