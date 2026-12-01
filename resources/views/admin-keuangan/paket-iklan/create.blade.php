<x-admin-keuangan-layout
    title="Tambah Paket Iklan - SEKENOVA"
    header="Tambah Paket Iklan"
>
    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
               class="text-blue-700 hover:text-blue-900 text-sm font-semibold">
                ← Kembali ke Paket Iklan
            </a>

            <h1 class="text-2xl font-bold text-blue-950 mt-4">
                Tambah Paket Baru
            </h1>

            <p class="text-slate-500 text-sm mt-1">
                Tentukan nama, durasi, dan harga paket promosi.
            </p>
        </div>

        <div class="bg-white border border-slate-200
                    shadow-sm rounded-2xl p-6 md:p-8">

            @include('admin-keuangan.paket-iklan._form', [
                'package' => $package,
                'action' => route('admin-keuangan.paket-iklan.store'),
                'method' => 'POST'
            ])

        </div>

    </div>
</x-admin-keuangan-layout>