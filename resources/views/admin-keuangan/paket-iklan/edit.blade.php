<x-admin-keuangan-layout
    title="Edit Paket Iklan - SEKENOVA"
    header="Edit Paket Iklan"
>
    <div class="max-w-3xl mx-auto">

        <div class="mb-6">

            <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
               class="text-blue-700 hover:text-blue-900 text-sm font-semibold">
                ← Kembali ke Paket Iklan
            </a>

            <h1 class="text-2xl font-bold text-blue-950 mt-4">
                Edit Paket: {{ $package->name }}
            </h1>

            <p class="text-slate-500 text-sm mt-1">
                Perbarui informasi dan harga paket iklan.
            </p>

        </div>

        <div class="bg-white border border-slate-200
                    shadow-sm rounded-2xl p-6 md:p-8">

            @include('admin-keuangan.paket-iklan._form', [
                'package' => $package,
                'action' => route('admin-keuangan.paket-iklan.update', $package),
                'method' => 'PUT'
            ])

        </div>

    </div>
</x-admin-keuangan-layout>