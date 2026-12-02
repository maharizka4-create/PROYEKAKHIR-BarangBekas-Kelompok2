<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iklan Saya - SEKENOVA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-blue-950 font-sans">

    {{-- NAVBAR --}}
    <header class="bg-white border-b border-blue-200">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('user.dashboard') }}"
               class="text-xl font-extrabold tracking-wide text-blue-900">
                SEKENOVA
            </a>

            <a href="{{ route('user.dashboard') }}"
               class="text-sm font-semibold text-blue-700 hover:text-blue-900">
                Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <span class="text-sm font-bold tracking-widest text-blue-600">
                    MY ADVERTISEMENTS
                </span>
                <h1 class="text-3xl font-extrabold mt-2">
                    Iklan Saya
                </h1>
                <p class="text-sm text-slate-600 mt-2">
                    Pantau pembayaran simulasi, antrean, dan masa tayang iklanmu.
                </p>
            </div>

            <a href="{{ route('user.dashboard') }}"
               class="px-5 py-3 rounded-xl font-bold text-white"
               style="background-color:#123BA5;">
                Lihat Paket Promosi
            </a>
        </div>

        {{-- KETERANGAN SIMULASI --}}
        <div class="mb-6 bg-blue-100 border border-blue-200
                    text-blue-900 rounded-xl p-4 text-sm">
            <strong>Mode Simulasi Proyek Akhir.</strong>
            Tidak ada transaksi uang sungguhan.
            Pembayaran dan pendapatan hanya digunakan untuk demonstrasi SEKENOVA.
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-5 bg-green-50 border border-green-200
                        text-green-700 rounded-xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200
                        text-red-700 rounded-xl p-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-5">
            @forelse($ads as $ad)
                @php
                    $statusLabel = match($ad->status) {
                        'menunggu_pembayaran' =>
                            $ad->transfer_reported_at
                                ? 'Menunggu Verifikasi Admin 2'
                                : 'Menunggu Simulasi Pembayaran',
                        'menunggu_verifikasi' => 'Dalam Antrean',
                        'aktif' => 'Sedang Tayang',
                        'selesai' => 'Selesai',
                        default => ucwords(str_replace('_', ' ', $ad->status))
                    };

                    $statusColor = match($ad->status) {
                        'menunggu_pembayaran' =>
                            $ad->transfer_reported_at
                                ? 'background:#e0e7ff;color:#3730a3;'
                                : 'background:#fef3c7;color:#92400e;',
                        'menunggu_verifikasi' =>
                            'background:#e0e7ff;color:#3730a3;',
                        'aktif' =>
                            'background:#dcfce7;color:#166534;',
                        default =>
                            'background:#f1f5f9;color:#475569;'
                    };
                @endphp

                <article class="bg-white border border-blue-200
                                rounded-2xl shadow-sm overflow-hidden">

                    <div class="p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold text-blue-600">
                                    Pengajuan #{{ $ad->id }}
                                </p>

                                <h2 class="text-xl font-extrabold mt-2">
                                    {{ $ad->product_name }}
                                </h2>

                                <p class="text-sm text-slate-600 mt-2">
                                    {{ $ad->package_name }}
                                    · {{ $ad->duration_days }} Hari
                                </p>
                            </div>

                            <span class="px-4 py-2 rounded-full text-xs font-bold"
                                  style="{{ $statusColor }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                            <div class="bg-blue-50 rounded-xl p-4">
                                <p class="text-xs text-slate-600">
                                    Nominal Simulasi
                                </p>
                                <p class="text-2xl font-extrabold text-blue-900 mt-2">
                                    Rp{{ number_format($ad->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="bg-blue-50 rounded-xl p-4">
                                <p class="text-xs text-slate-600">
                                    Status Pembayaran
                                </p>
                                <p class="text-base font-bold text-blue-950 mt-2">
                                    @if($ad->payment_status === 'lunas')
                                        Lunas (Simulasi)
                                    @elseif($ad->transfer_reported_at)
                                        Menunggu Konfirmasi Admin 2
                                    @else
                                        Belum Disimulasikan
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- BELUM MELAKUKAN SIMULASI --}}
                        @if(
                            $ad->status === 'menunggu_pembayaran'
                            && !$ad->transfer_reported_at
                        )
                            <div class="mt-6 rounded-xl bg-amber-50
                                        border border-amber-200 p-5">

                                <h3 class="font-bold text-amber-900">
                                    Simulasi Pembayaran Iklan
                                </h3>

                                <p class="text-sm text-amber-800 mt-3">
                                    Klik tombol di bawah untuk menyimulasikan
                                    pembayaran paket iklan senilai
                                    <strong>
                                        Rp{{ number_format($ad->price, 0, ',', '.') }}
                                    </strong>.
                                    Tidak perlu transfer uang sungguhan.
                                </p>

                                <p class="text-xs text-amber-800 mt-3">
                                    Referensi: SIM-{{ str_pad((string) $ad->id, 6, '0', STR_PAD_LEFT) }}
                                </p>

                                <form method="POST"
                                      action="{{ route('user.iklan.report-transfer', $ad->id) }}"
                                      class="mt-5">
                                    @csrf

                                    <button type="submit"
                                            onclick="return confirm('Jalankan simulasi pembayaran iklan ini?')"
                                            class="w-full bg-blue-700 hover:bg-blue-800
                                                   text-white font-bold rounded-xl px-5 py-3 transition">
                                        Simulasikan Pembayaran
                                    </button>
                                </form>
                            </div>

                        {{-- SUDAH SIMULASI, BELUM DIKONFIRMASI --}}
                        @elseif($ad->status === 'menunggu_pembayaran')
                            <div class="mt-6 rounded-xl bg-indigo-50
                                        border border-indigo-200 p-5">
                                <h3 class="font-bold text-indigo-900">
                                    Menunggu Verifikasi Admin 2
                                </h3>
                                <p class="text-sm text-indigo-800 mt-2">
                                    Simulasi pembayaran berhasil dicatat.
                                    Tunggu Admin 2 mengonfirmasi pembayaran simulasi.
                                </p>
                                <p class="text-xs text-indigo-700 mt-3">
                                    Referensi: {{ $ad->transfer_reference ?: '-' }}
                                </p>
                            </div>

                        {{-- SUDAH LUNAS, MENUNGGU SLOT --}}
                        @elseif($ad->status === 'menunggu_verifikasi')
                            <div class="mt-6 rounded-xl bg-indigo-50
                                        border border-indigo-200 p-5">
                                <h3 class="font-bold text-indigo-900">
                                    Iklan Dalam Antrean
                                </h3>
                                <p class="text-sm text-indigo-800 mt-2">
                                    Pembayaran simulasi telah dikonfirmasi Admin 2.
                                    Iklan akan tayang ketika slot tersedia.
                                    Durasi paket belum dihitung.
                                </p>
                            </div>

                        {{-- IKLAN SEDANG TAYANG --}}
                        @elseif($ad->status === 'aktif')
                            <div class="mt-6 rounded-xl bg-green-50
                                        border border-green-200 p-5">
                                <h3 class="font-bold text-green-900">
                                    Iklan Sedang Tayang
                                </h3>

                                @if($ad->starts_at && $ad->ends_at)
                                    <p class="text-sm text-green-800 mt-3">
                                        Mulai:
                                        {{ \Illuminate\Support\Carbon::parse($ad->starts_at)->format('d/m/Y H:i') }}
                                    </p>
                                    <p class="text-sm text-green-800 mt-2">
                                        Berakhir:
                                        {{ \Illuminate\Support\Carbon::parse($ad->ends_at)->format('d/m/Y H:i') }}
                                    </p>
                                @endif
                            </div>

                        {{-- IKLAN SELESAI --}}
                        @elseif($ad->status === 'selesai')
                            <div class="mt-6 rounded-xl bg-slate-50
                                        border border-slate-200 p-5">
                                <h3 class="font-bold text-slate-700">
                                    Masa Promosi Selesai
                                </h3>
                                <p class="text-sm text-slate-600 mt-2">
                                    Iklan sudah tidak tayang di Sponsored Products.
                                    Barang tetap tersedia di katalog apabila
                                    masih memenuhi ketentuan marketplace.
                                </p>
                            </div>
                        @endif
                    </div>
                </article>

            @empty
                <div class="bg-white border border-blue-200
                            rounded-2xl p-12 text-center">
                    <div class="text-4xl mb-4">📢</div>
                    <h2 class="text-xl font-bold">
                        Belum Ada Pengajuan Iklan
                    </h2>
                    <p class="text-sm text-slate-500 mt-3">
                        Pilih paket promosi dan ajukan barang
                        untuk mulai beriklan.
                    </p>

                    <a href="{{ route('user.dashboard') }}"
                       class="inline-block mt-6 px-6 py-3 rounded-xl
                              font-bold text-white"
                       style="background-color:#123BA5;">
                        Lihat Paket Promosi
                    </a>
                </div>
            @endforelse
        </div>

        @if($ads->hasPages())
            <div class="mt-6">
                {{ $ads->links() }}
            </div>
        @endif

    </main>
</body>
</html>