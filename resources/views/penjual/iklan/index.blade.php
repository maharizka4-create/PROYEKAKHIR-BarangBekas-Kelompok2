<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Promosi Saya
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('penjual.dashboard') }}"
                   class="text-sm font-semibold text-coklat-700 hover:text-coklat-900">
                    ← Kembali ke Dashboard
                </a>

                <a href="{{ route('penjual.products.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-700 text-white text-sm font-semibold hover:bg-blue-800 transition">
                    Promosikan Barang
                </a>
            </div>

            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-coklat-100 shadow-sm overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-coklat-50 text-coklat-800">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Produk</th>
                            <th class="px-5 py-3 font-semibold">Paket</th>
                            <th class="px-5 py-3 font-semibold">Biaya</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Periode</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-coklat-100">
                        @forelse ($promotions as $promo)
                            @php
                                $statusLabel = match ($promo->status) {
                                    \App\Models\Ad::MENUNGGU_PEMBAYARAN => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800'],
                                    \App\Models\Ad::MENUNGGU_VERIFIKASI => ['Dalam Antrean', 'bg-indigo-100 text-indigo-800'],
                                    \App\Models\Ad::AKTIF => ['Aktif', 'bg-green-100 text-green-800'],
                                    \App\Models\Ad::SELESAI => ['Selesai', 'bg-slate-100 text-slate-700'],
                                    default => [ucwords(str_replace('_', ' ', $promo->status)), 'bg-slate-100 text-slate-700'],
                                };
                            @endphp
                            <tr>
                                <td class="px-5 py-4 font-semibold text-coklat-950">
                                    {{ $promo->product?->name ?? $promo->product_name }}
                                </td>
                                <td class="px-5 py-4 text-coklat-700">
                                    {{ $promo->package?->name ?? $promo->package_name }} ({{ $promo->duration_days }} hari)
                                </td>
                                <td class="px-5 py-4 font-semibold text-coklat-800 whitespace-nowrap">
                                    Rp{{ number_format($promo->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusLabel[1] }}">
                                        {{ $statusLabel[0] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-coklat-600 whitespace-nowrap">
                                    @if ($promo->starts_at && $promo->ends_at)
                                        {{ $promo->starts_at->format('d/m/Y') }} - {{ $promo->ends_at->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-coklat-600">
                                    Belum ada pengajuan promosi. Pilih barang yang sudah disetujui untuk dipromosikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $promotions->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
