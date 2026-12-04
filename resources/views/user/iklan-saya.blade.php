
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iklan Saya - SEKENOVA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-blue-950 font-sans">

    @include('layouts.navigation')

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
                    Pantau pembayaran QRIS, antrean, dan masa tayang iklanmu.
                </p>
            </div>

            <a href="{{ route('user.dashboard') }}"
               class="px-5 py-3 rounded-xl font-bold text-white"
               style="background-color:#123BA5;">
                Lihat Paket Promosi
            </a>
        </div>

        {{-- INFORMASI PEMBAYARAN --}}
        <div class="mb-6 bg-blue-100 border border-blue-200
                    text-blue-900 rounded-xl p-4 text-sm">
            <strong>Pembayaran QRIS Iklan SEKENOVA.</strong>
            Gunakan QRIS resmi yang tersedia dan unggah bukti pembayaran.
            Iklan akan diproses setelah diverifikasi Admin Keuangan.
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
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="space-y-5">

            @forelse($ads as $ad)

                @php
                    $sudahUpload = !empty($ad->transfer_reported_at);

                    $statusLabel = match($ad->status) {
                        'menunggu_pembayaran' => $sudahUpload
                            ? 'Menunggu Verifikasi Pembayaran'
                            : 'Menunggu Pembayaran',
                        'menunggu_verifikasi' => 'Dalam Antrean',
                        'aktif' => 'Sedang Tayang',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                        'dibatalkan' => 'Dibatalkan',
                        default => ucwords(str_replace('_', ' ', $ad->status))
                    };

                    $statusColor = match($ad->status) {
                        'menunggu_pembayaran' => $sudahUpload
                            ? 'background:#e0e7ff;color:#3730a3;'
                            : 'background:#fef3c7;color:#92400e;',
                        'menunggu_verifikasi' => 'background:#e0e7ff;color:#3730a3;',
                        'aktif' => 'background:#dcfce7;color:#166534;',
                        'ditolak' => 'background:#fee2e2;color:#991b1b;',
                        default => 'background:#f1f5f9;color:#475569;'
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
                                    Harga Paket Iklan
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
                                    @if($ad->payment_status === 'dibayar' || in_array($ad->status, ['menunggu_verifikasi', 'aktif', 'selesai']))
                                        Pembayaran Terverifikasi
                                    @elseif($sudahUpload)
                                        Menunggu Verifikasi Admin Keuangan
                                    @elseif($ad->payment_status === 'ditolak')
                                        Pembayaran Ditolak
                                    @else
                                        Belum Melakukan Pembayaran
                                    @endif
                                </p>
                            </div>

                        </div>

                        {{-- BELUM UPLOAD BUKTI PEMBAYARAN --}}
                        @if(
                            $ad->status === 'menunggu_pembayaran'
                            && !$sudahUpload
                        )

                        <div class="mt-6 rounded-xl bg-blue-50 border border-blue-200 p-5">
                                @if($ad->payment_status === 'ditolak')
                                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                                        <strong>Bukti pembayaran sebelumnya ditolak Admin Keuangan.</strong>
                                        Periksa nominal pembayaran, lalu unggah ulang bukti yang valid.
                                    </div>
                                @endif
                                <h3 class="font-bold text-blue-950 text-lg">
                                    Pembayaran Paket Iklan dengan QRIS
                                </h3>

                                <p class="text-sm text-slate-600 mt-2">
                                    Silakan scan QRIS berikut untuk membayar paket iklan sebesar:
                                </p>

                                <p class="text-2xl font-extrabold text-blue-800 mt-2">
                                    Rp{{ number_format($ad->price, 0, ',', '.') }}
                                </p>

                                @if($qris)
                                    <div class="mt-5 rounded-xl border border-slate-200
                                                bg-white p-5 text-center">

                                        <p class="font-semibold text-slate-700 mb-4">
                                            QRIS Resmi SEKENOVA
                                        </p>

                                        <img
                                            src="{{ $qris }}"
                                            alt="QRIS Pembayaran Iklan SEKENOVA"
                                            class="mx-auto max-h-80 w-full object-contain"
                                        >

                                        <p class="text-xs text-slate-500 mt-3">
                                            Ketik nominal Rp{{ number_format($ad->price, 0, ',', '.') }} saat membayar, lalu simpan bukti pembayarannya (screenshot).
                                        </p>
                                    </div>
                                @else
                                    <div class="mt-5 rounded-xl bg-amber-50
                                                border border-amber-200 p-4 text-amber-800">
                                        QRIS belum tersedia. Silakan hubungi Admin Keuangan
                                        atau coba kembali nanti.
                                    </div>
                                @endif

                                @if($qris)
                                    <form
                                        method="POST"
                                        action="{{ route('user.iklan.report-transfer', $ad->id) }}"
                                        enctype="multipart/form-data"
                                        class="mt-6 space-y-4"
                                    >
                                        @csrf

                                        <div>
                                            <label class="block text-sm font-semibold
                                                          text-slate-700 mb-2">
                                                Nama Pengirim Pembayaran
                                            </label>

                                            <input
                                                type="text"
                                                name="transfer_sender_name"
                                                value="{{ old('transfer_sender_name') }}"
                                                required
                                                maxlength="100"
                                                placeholder="Masukkan nama pengirim"
                                                class="w-full rounded-xl border border-slate-300
                                                       p-3 focus:border-blue-500 focus:ring-blue-500"
                                            >
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold
                                                          text-slate-700 mb-2">
                                                Upload Bukti Pembayaran
                                            </label>

                                            <input
                                                type="file"
                                                name="bukti_pembayaran"
                                                accept=".jpg,.jpeg,.png,.webp"
                                                required
                                                class="w-full rounded-xl border border-slate-300
                                                       p-3 text-sm"
                                            >

                                            <p class="text-xs text-slate-500 mt-2">
                                                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                            </p>
                                        </div>

                                        <button
                                            type="submit"
                                            onclick="return confirm('Kirim bukti pembayaran QRIS untuk diverifikasi Admin Keuangan?')"
                                            class="w-full rounded-xl bg-blue-700
                                                   hover:bg-blue-800 text-white
                                                   font-bold px-5 py-3 transition"
                                        >
                                            Kirim Bukti Pembayaran
                                        </button>

                                    </form>
                                @endif

                            </div>

                        {{-- SUDAH UPLOAD, MENUNGGU VERIFIKASI --}}
                        @elseif(
                            $ad->status === 'menunggu_pembayaran'
                            && $sudahUpload
                        )

                            <div class="mt-6 rounded-xl bg-indigo-50
                                        border border-indigo-200 p-5">

                                <h3 class="font-bold text-indigo-900">
                                    Menunggu Verifikasi Admin Keuangan
                                </h3>

                                <p class="text-sm text-indigo-800 mt-2">
                                    Bukti pembayaran QRIS sudah dikirim.
                                    Admin Keuangan akan memeriksa pembayaran sebelum iklan masuk antrean.
                                </p>

                                <p class="text-sm text-indigo-800 mt-3">
                                    Nama Pengirim:
                                    <strong>{{ $ad->transfer_sender_name ?: '-' }}</strong>
                                </p>

                                <p class="text-xs text-indigo-700 mt-2">
                                    Referensi: {{ $ad->transfer_reference ?: '-' }}
                                </p>

                                @if($ad->bukti_pembayaran)
                                    <div class="mt-4">
                                        <p class="text-sm font-semibold text-indigo-900 mb-2">
                                            Bukti Pembayaran yang Dikirim
                                        </p>

                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('supabase')->url($ad->bukti_pembayaran) }}"
                                            alt="Bukti pembayaran iklan"
                                            class="max-h-72 rounded-xl border border-indigo-200 bg-white p-2"
                                        >
                                    </div>
                                @endif

                            </div>

                        {{-- SUDAH LUNAS, MENUNGGU SLOT --}}
                        @elseif($ad->status === 'menunggu_verifikasi')

                            <div class="mt-6 rounded-xl bg-indigo-50
                                        border border-indigo-200 p-5">

                                <h3 class="font-bold text-indigo-900">
                                    Iklan Dalam Antrean
                                </h3>

                                <p class="text-sm text-indigo-800 mt-2">
                                    Pembayaran QRIS telah diverifikasi Admin Keuangan.
                                    Iklan akan tayang ketika slot tersedia.
                                    Durasi paket belum dihitung selama masih mengantre.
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
                                    Barang tetap tersedia di katalog apabila masih memenuhi ketentuan marketplace.
                                </p>

                            </div>

                        {{-- IKLAN DITOLAK --}}
                        @elseif($ad->status === 'ditolak')

                            <div class="mt-6 rounded-xl bg-red-50
                                        border border-red-200 p-5">

                                <h3 class="font-bold text-red-900">
                                    Pengajuan Iklan Ditolak
                                </h3>

                                <p class="text-sm text-red-800 mt-2">
                                    Pengajuan iklan ini ditolak. Silakan hubungi Admin Keuangan
                                    untuk mengetahui informasi lebih lanjut.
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
                        Pilih paket promosi dan ajukan barang untuk mulai beriklan.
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
