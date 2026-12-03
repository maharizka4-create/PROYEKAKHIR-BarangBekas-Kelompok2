<x-admin-layout>
    <x-slot name="header">
        <h2>Laporan Transaksi</h2>
        <p>Pantau seluruh pesanan dan pendapatan SEKENOVA.</p>
    </x-slot>

    @php
        // GANTI kalau tempat cetaknya beda
        $tempat = 'Bangkalan';

        $label = [
            'menunggu_pembayaran' => 'Menunggu pembayaran',
            'dibayar' => 'Dibayar',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $warna = [
            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
            'dibayar' => 'bg-blue-100 text-blue-800',
            'dikirim' => 'bg-purple-100 text-purple-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];

        // ---------- Data untuk dokumen cetak ----------
        $tgl = function ($v) {
            try {
                return \Carbon\Carbon::parse($v)->locale('id')->translatedFormat('d F Y');
            } catch (\Throwable $e) {
                return '-';
            }
        };

        if (request('dari') || request('sampai')) {
            $periode = (request('dari') ? $tgl(request('dari')) : 'awal data')
                . ' s/d '
                . (request('sampai') ? $tgl(request('sampai')) : 'sekarang');
        } else {
            $periode = 'Semua periode';
        }

        $teksStatus = $label[request('status')] ?? 'Semua status';

        $total    = (int) $jumlahPesanan;
        $selesai  = (int) ($perStatus['selesai'] ?? 0);
        $batal    = (int) ($perStatus['dibatalkan'] ?? 0);
        $menunggu = (int) ($perStatus['menunggu_pembayaran'] ?? 0);
        $dibayar  = (int) ($perStatus['dibayar'] ?? 0);
        $dikirim  = (int) ($perStatus['dikirim'] ?? 0);
        $proses   = $menunggu + $dibayar + $dikirim;

        $persen = fn ($n) => $total > 0
            ? number_format($n / $total * 100, 1, ',', '.') . '%'
            : '0%';

        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

        // Kalau nanti controller mengirim $semuaOrders (tanpa halaman), cetak memakai itu
        $daftar    = $semuaOrders ?? $orders;
        $adaSemua  = isset($semuaOrders);

        $now        = now()->locale('id');
        $tglCetak   = $now->translatedFormat('d F Y');
        $jamCetak   = $now->format('H:i');
    @endphp

    <style>
        .paging p { display: none; }

        /* Dokumen cetak disembunyikan di layar */
        .dokumen { display: none; }

        /* ========== MODE CETAK ========== */
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 22mm 15mm;

            @bottom-left {
                content: "SEKENOVA  |  Marketplace Barang Bekas";
                width: 60%;
                vertical-align: top;
                padding: 2.5mm 0 0 7mm;
                border-top: 3px solid #1e3a8a;
                font: 700 8.5pt Arial, sans-serif;
                color: #1e3a8a;
                background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'><rect width='48' height='48' rx='10' fill='%231e3a8a'/><path d='M36.5 18.5A14 14 0 1 0 38 26' fill='none' stroke='%2393c5fd' stroke-width='3' stroke-linecap='round'/><path d='M37.5 10.5v8h-8' fill='none' stroke='%2393c5fd' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/><text x='24' y='31.5' text-anchor='middle' font-family='Arial' font-weight='700' font-size='20' fill='white'>S</text></svg>") no-repeat left 2mm;
                background-size: 5mm 5mm;
            }

            @bottom-right {
                content: "Halaman " counter(page) " dari " counter(pages);
                width: 40%;
                vertical-align: top;
                padding: 2.5mm 0 0 0;
                border-top: 3px solid #1e3a8a;
                text-align: right;
                font: 8.5pt Arial, sans-serif;
                color: #1e3a8a;
            }
        }

        @media print {
            html, body { background: #fff !important; height: auto !important; overflow: visible !important; }

            /* Sembunyikan tampilan dashboard */
            .layar { display: none !important; }
            .no-print { display: none !important; }
            .adm-head { display: none !important; }

            /* Buang jarak bawaan layout admin supaya dokumen pas satu halaman penuh */
            [class*="adm-"] {
                position: static !important;
                margin: 0 !important;
                padding: 0 !important;
                width: auto !important;
                max-width: none !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                box-shadow: none !important;
            }

            .dokumen { display: block !important; }

            .dokumen {
                font-family: 'Times New Roman', Times, serif;
                font-size: 11pt;
                color: #111;
            }
            .dokumen, .dokumen * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-sizing: border-box;
            }

            .dk-head { border-top: 6px solid #1e3a8a; padding-top: 10px; }
            .dk-head-row { display: flex; align-items: center; gap: 14px; padding-bottom: 8px; border-bottom: 2px solid #3b82f6; }
            .dk-logo { width: 58px; height: 58px; flex: none; }
            .dk-nama { font-family: Arial, sans-serif; font-size: 22pt; font-weight: 700; letter-spacing: 3px; color: #1e3a8a; line-height: 1; }
            .dk-sub { font-family: Arial, sans-serif; font-size: 10pt; color: #3b82f6; margin-top: 4px; letter-spacing: .5px; }
            .dk-judul { margin-top: 14px; text-align: center; font-family: Arial, sans-serif; font-size: 14pt; font-weight: 700; letter-spacing: 1.5px; color: #1e3a8a; }
            .dk-info { margin: 10px 0 4px; font-size: 10pt; line-height: 1.55; }
            .dk-info b { display: inline-block; width: 62px; font-weight: 700; }

            .dk-sec {
                margin-top: 16px;
                break-after: avoid; page-break-after: avoid;
                font-family: Arial, sans-serif; font-size: 11pt; font-weight: 700;
                color: #1e3a8a;
                border-left: 5px solid #1e3a8a;
                padding: 2px 0 2px 8px;
                background: #eff6ff;
            }

            .dk-tabel { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 10pt; }
            .dk-tabel th {
                background: #1e3a8a; color: #fff;
                font-family: Arial, sans-serif; font-weight: 700; font-size: 9.5pt;
                padding: 5px 6px; border: 1px solid #1e3a8a; text-align: left;
            }
            .dk-tabel td { padding: 4px 6px; border: 1px solid #93a3c4; vertical-align: top; color: #111; }
            .dk-tabel tbody tr:nth-child(even) td { background: #f3f6fc; }
            .dk-tabel thead { display: table-header-group; }
            .dk-tabel tr { break-inside: avoid; page-break-inside: avoid; }
            .dk-total td { background: #dbeafe !important; font-weight: 700; }

            .dk-c { text-align: center !important; }
            .dk-r { text-align: right !important; }
            .dk-nw { white-space: nowrap; }
            .dk-ringkas { break-inside: avoid; page-break-inside: avoid; }

            .dk-catatan { margin-top: 4px; font-size: 9pt; color: #444; font-style: italic; }

            .dk-kes { margin-top: 6px; text-align: justify; line-height: 1.55; font-size: 10.5pt; break-inside: avoid; page-break-inside: avoid; }
            .dk-kes p { margin: 0 0 6px; }

            .dk-ttd-wrap { margin-top: 22px; display: flex; justify-content: flex-end; break-inside: avoid; page-break-inside: avoid; font-size: 10.5pt; }
            .dk-ttd { width: 220px; text-align: center; }
            .dk-ttd .ruang { height: 64px; }
            .dk-ttd .nm { font-weight: 700; text-decoration: underline; }
        }
    </style>

    {{-- ====================== TAMPILAN LAYAR (DASHBOARD) ====================== --}}
    <div class="layar space-y-6">

        {{-- FILTER LAPORAN --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="bg-blue-900 px-5 py-3.5 text-white">
                <h3 class="font-semibold">Filter Laporan</h3>
                <p class="mt-1 text-xs text-blue-100">Atur periode dan status transaksi.</p>
            </div>

            <form method="GET" class="flex flex-col gap-4 p-5 lg:flex-row lg:items-end">
                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Dari tanggal</label>
                    <input type="date" name="dari" value="{{ request('dari') }}"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Sampai tanggal</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}"
                           class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                </div>

                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Status transaksi</label>
                    <select name="status"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <option value="">Semua status</option>
                        @foreach ($label as $key => $value)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit"
                            class="rounded-xl bg-blue-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-900">
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="rounded-xl border border-blue-700 px-5 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                        Reset
                    </a>

                    <button type="button" onclick="window.print()"
                            class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cetak
                    </button>
                </div>
            </form>
        </div>

        {{-- RINGKASAN LAPORAN --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="bg-blue-900 px-5 py-3.5 text-white">
                <h3 class="font-semibold">Ringkasan Laporan</h3>
                <p class="mt-1 text-xs text-blue-100">Informasi jumlah pesanan dan pendapatan.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-slate-900">
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Keterangan</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-white hover:bg-blue-50">
                            <td class="border border-blue-200 px-4 py-3 font-medium">Jumlah pesanan</td>
                            <td class="border border-blue-200 px-4 py-3 font-semibold">{{ $jumlahPesanan }} pesanan</td>
                        </tr>
                        <tr class="bg-blue-50/50 hover:bg-blue-50">
                            <td class="border border-blue-200 px-4 py-3 font-medium">Total pendapatan (sudah dibayar)</td>
                            <td class="border border-blue-200 px-4 py-3 font-bold text-blue-800">
                                Rp {{ number_format($pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- REKAP STATUS --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="bg-blue-900 px-5 py-3.5 text-white">
                <h3 class="font-semibold">Rekap Status Transaksi</h3>
                <p class="mt-1 text-xs text-blue-100">Jumlah transaksi berdasarkan status.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-slate-900">
                            <th class="w-16 border border-blue-200 px-4 py-3 text-center font-semibold">No</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Status</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Jumlah transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($label as $key => $value)
                            <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} hover:bg-blue-50">
                                <td class="border border-blue-200 px-4 py-3 text-center text-slate-500">{{ $loop->iteration }}</td>
                                <td class="border border-blue-200 px-4 py-3">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$key] }}">{{ $value }}</span>
                                </td>
                                <td class="border border-blue-200 px-4 py-3 font-semibold">{{ $perStatus[$key] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- DAFTAR TRANSAKSI --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="flex items-center justify-between bg-blue-900 px-5 py-3.5 text-white">
                <div>
                    <h3 class="font-semibold">Daftar Transaksi</h3>
                    <p class="mt-1 text-xs text-blue-100">Riwayat pesanan berdasarkan filter yang dipilih.</p>
                </div>
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                    Total: {{ $orders->total() }} Transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-slate-900">
                            <th class="border border-blue-200 px-3 py-3 text-center font-semibold">No</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Kode</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Tanggal</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Pembeli</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Barang</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Total</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $o)
                            <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} text-slate-900 transition hover:bg-blue-50">
                                <td class="border border-blue-200 px-3 py-3 text-center text-slate-500">
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 font-semibold text-blue-800">
                                    {{ $o->kode }}
                                </td>
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-slate-600">
                                    {{ $o->created_at->format('d/m/Y') }}
                                </td>
                                <td class="border border-blue-200 px-4 py-3 font-medium">
                                    {{ $o->pembeli->name ?? '-' }}
                                </td>
                                <td class="border border-blue-200 px-4 py-3">
                                    <div class="min-w-36 space-y-1">
                                        @foreach ($o->items as $item)
                                            <div class="text-slate-700">
                                                {{ $item->nama_barang }}
                                                <span class="font-semibold text-blue-800">x{{ $item->jumlah }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 font-semibold">
                                    Rp {{ number_format($o->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-center">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$o->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $label[$o->status] ?? ucfirst(str_replace('_', ' ', $o->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border border-blue-200 px-4 py-10 text-center text-slate-400">
                                    Tidak ada transaksi yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-blue-200 px-5 py-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                <span>
                    Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
                    dari {{ $orders->total() }} data
                </span>
                <div class="paging">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ====================== DOKUMEN CETAK (RESMI) ====================== --}}
    <div class="dokumen">

        {{-- KOP --}}
        <div class="dk-head">
            <div class="dk-head-row">
                <svg class="dk-logo" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <rect width="48" height="48" rx="10" fill="#1e3a8a"/>
                    <path d="M36.5 18.5A14 14 0 1 0 38 26" fill="none" stroke="#93c5fd" stroke-width="3" stroke-linecap="round"/>
                    <path d="M37.5 10.5v8h-8" fill="none" stroke="#93c5fd" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <text x="24" y="31.5" text-anchor="middle" font-family="Arial, sans-serif" font-weight="700" font-size="20" fill="#ffffff">S</text>
                </svg>

                <div>
                    <div class="dk-nama">SEKENOVA</div>
                    <div class="dk-sub">Marketplace Barang Bekas</div>
                </div>
            </div>

            <div class="dk-judul">LAPORAN TRANSAKSI</div>

            <div class="dk-info">
                <div><b>Periode</b>: {{ $periode }}</div>
                <div><b>Status</b>: {{ $teksStatus }}</div>
                <div><b>Dicetak</b>: {{ $tglCetak }}, pukul {{ $jamCetak }} WIB</div>
            </div>
        </div>

        {{-- A. RINGKASAN --}}
        <div class="dk-ringkas">
            <div class="dk-sec">A. Ringkasan Laporan</div>
            <table class="dk-tabel">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th class="dk-r" style="width: 35%;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total transaksi</td>
                        <td class="dk-r">{{ $total }} transaksi</td>
                    </tr>
                    <tr>
                        <td>Total pendapatan (transaksi yang sudah dibayar)</td>
                        <td class="dk-r">{{ $rupiah($pendapatan) }}</td>
                    </tr>
                    <tr>
                        <td>Transaksi selesai</td>
                        <td class="dk-r">{{ $selesai }} transaksi</td>
                    </tr>
                    <tr>
                        <td>Transaksi dibatalkan</td>
                        <td class="dk-r">{{ $batal }} transaksi</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- B. REKAP STATUS --}}
        <div class="dk-ringkas">
            <div class="dk-sec">B. Rekap Status Transaksi</div>
            <table class="dk-tabel">
                <thead>
                    <tr>
                        <th>Status Transaksi</th>
                        <th class="dk-r" style="width: 35%;">Jumlah Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($label as $key => $value)
                        <tr>
                            <td>{{ $value }}</td>
                            <td class="dk-r">{{ $perStatus[$key] ?? 0 }}</td>
                        </tr>
                    @endforeach
                    <tr class="dk-total">
                        <td>Jumlah</td>
                        <td class="dk-r">{{ $menunggu + $dibayar + $dikirim + $selesai + $batal }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- C. DAFTAR TRANSAKSI --}}
        <div class="dk-sec">C. Daftar Transaksi</div>
        <table class="dk-tabel">
            <thead>
                <tr>
                    <th class="dk-c" style="width: 7%;">No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Barang</th>
                    <th class="dk-r">Total</th>
                    <th class="dk-c">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $o)
                    <tr>
                        <td class="dk-c">{{ $adaSemua ? $loop->iteration : ($orders->firstItem() + $loop->index) }}</td>
                        <td class="dk-nw">{{ $o->kode }}</td>
                        <td class="dk-nw">{{ $o->created_at->format('d/m/Y') }}</td>
                        <td>{{ $o->pembeli->name ?? '-' }}</td>
                        <td>
                            @foreach ($o->items as $item)
                                <div>{{ $item->nama_barang }} x{{ $item->jumlah }}</div>
                            @endforeach
                        </td>
                        <td class="dk-r dk-nw">{{ $rupiah($o->total_harga) }}</td>
                        <td class="dk-c dk-nw">{{ $label[$o->status] ?? ucfirst(str_replace('_', ' ', $o->status)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="dk-c" style="padding: 14px;">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if (! $adaSemua && $orders->total() > $orders->count())
            <div class="dk-catatan">
                Catatan: tabel menampilkan data {{ $orders->firstItem() }}–{{ $orders->lastItem() }}
                dari {{ $orders->total() }} transaksi. Ringkasan dan kesimpulan dihitung dari seluruh data.
            </div>
        @endif

        {{-- D. HASIL DAN KESIMPULAN --}}
        <div class="dk-sec">D. Hasil dan Kesimpulan Laporan</div>
        <div class="dk-kes">
            @if ($total === 0)
                <p>
                    Berdasarkan data pada periode <b>{{ $periode }}</b> dengan status
                    <b>{{ strtolower($teksStatus) }}</b>, tidak terdapat transaksi yang tercatat
                    di SEKENOVA. Dengan demikian, belum ada pendapatan yang dapat dilaporkan pada periode ini.
                </p>
            @else
                <p>
                    Berdasarkan data pada periode <b>{{ $periode }}</b> dengan status
                    <b>{{ strtolower($teksStatus) }}</b>, SEKENOVA mencatat sebanyak
                    <b>{{ $total }} transaksi</b> dengan total pendapatan sebesar
                    <b>{{ $rupiah($pendapatan) }}</b>, yang dihitung dari transaksi yang sudah dibayar.
                </p>

                <p>
                    Dari seluruh transaksi tersebut, sebanyak {{ $selesai }} transaksi ({{ $persen($selesai) }})
                    telah selesai dan {{ $batal }} transaksi ({{ $persen($batal) }}) dibatalkan.
                    Sebanyak {{ $proses }} transaksi ({{ $persen($proses) }}) masih dalam proses,
                    yaitu {{ $menunggu }} transaksi menunggu pembayaran, {{ $dibayar }} transaksi sudah dibayar,
                    dan {{ $dikirim }} transaksi sedang dalam pengiriman.
                </p>

                <p>
                    @if ($batal === 0)
                        Tidak terdapat transaksi yang dibatalkan pada periode ini, sehingga alur transaksi
                        dapat dikatakan berjalan dengan baik.
                    @elseif ($batal > $selesai)
                        Jumlah transaksi yang dibatalkan lebih banyak daripada transaksi yang selesai,
                        sehingga penyebab pembatalan perlu ditinjau lebih lanjut.
                    @elseif ($selesai * 2 >= $total)
                        Sebagian besar transaksi telah berhasil diselesaikan, yang menunjukkan bahwa
                        proses jual beli di SEKENOVA berjalan dengan baik.
                    @else
                        Masih terdapat cukup banyak transaksi yang belum selesai, sehingga pemantauan
                        perlu dilakukan agar setiap transaksi dapat ditindaklanjuti tepat waktu.
                    @endif

                    @if ($menunggu > 0)
                        Transaksi yang masih menunggu pembayaran juga perlu dipantau agar tidak berakhir dibatalkan.
                    @endif
                </p>
            @endif
        </div>

        {{-- PENUTUP --}}
        <div class="dk-ttd-wrap">
            <div class="dk-ttd">
                <div>{{ $tempat }}, {{ $tglCetak }}</div>
                <div>Mengetahui,</div>
                <div>Admin SEKENOVA</div>
                <div class="ruang"></div>
                <div class="nm">{{ auth()->user()->name }}</div>
            </div>
        </div>
    </div>
</x-admin-layout>