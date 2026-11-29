<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">
                Verifikasi Pembayaran
            </h2>
            <p class="text-sm text-amber-100 mt-1">
                Kelola dan verifikasi pembayaran transaksi SEKENOVA.
            </p>
        </div>
    </x-slot>

    <style>
        .payment-page {
            background: #f9f6f1;
            min-height: 100vh;
            padding: 40px 20px 65px;
            color: #493629;
        }

        .payment-container {
            max-width: 1250px;
            margin: auto;
        }

        .payment-card {
            background: white;
            border: 1px solid #ead9c5;
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(73,54,41,.05);
        }

        .payment-header {
            background: #fbf8f3;
            padding: 25px;
            border-bottom: 1px solid #ead9c5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .payment-body {
            padding: 25px;
        }

        .payment-code {
            background: #fff;
            border: 1px solid #ead9c5;
            padding: 18px;
            border-radius: 12px;
            margin-top: 15px;
        }

        .payment-section {
            margin-bottom: 25px;
        }

        .payment-section h3 {
            font-weight: 700;
            margin-bottom: 12px;
            color: #493629;
        }

        .payment-item {
            background: #faf7f2;
            border: 1px solid #eee5d9;
            border-radius: 12px;
            padding: 17px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 10px;
        }

        .payment-status {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            height: fit-content;
        }

        .btn-approve {
            background: #16a34a;
            color: white;
            padding: 14px;
            width: 100%;
            border-radius: 9px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-approve:hover {
            background: #15803d;
        }

        .btn-reject {
            background: #dc2626;
            color: white;
            padding: 14px;
            width: 100%;
            border-radius: 9px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-reject:hover {
            background: #b91c1c;
        }

        .payment-textarea {
            width: 100%;
            border: 1px solid #dfcbb4;
            border-radius: 10px;
            padding: 13px;
            margin-bottom: 12px;
        }

        .payment-empty {
            background: white;
            border: 1px solid #ead9c5;
            border-radius: 15px;
            padding: 55px 20px;
            text-align: center;
        }

        .payment-empty h3 {
            font-size: 20px;
            font-weight: 700;
        }

        .payment-label {
            font-size: 12px;
            color: #9a795d;
            margin-bottom: 5px;
        }

        @media(max-width: 640px) {
            .payment-page {
                padding: 25px 12px;
            }

            .payment-body,
            .payment-header {
                padding: 18px;
            }
        }
    </style>

    <div class="payment-page">

        <div class="payment-container">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800 border border-red-200">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- JUDUL HALAMAN --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold">
                    Pembayaran Masuk
                </h1>

                <p class="text-sm mt-2" style="color:#9a795d">
                    Periksa pengajuan pembayaran Pembeli sebelum memberikan persetujuan.
                </p>
            </div>

            {{-- DAFTAR PEMBAYARAN --}}
            @forelse($orders as $order)

                <div class="payment-card">

                    {{-- HEADER KODE PEMBAYARAN --}}
                    <div class="payment-header">

                        <div>
                            <p class="payment-label">
                                KODE PEMBAYARAN
                            </p>

                            <h2 class="text-xl font-bold">
                                {{ $order->payment->kode }}
                            </h2>

                            <p class="text-sm mt-2" style="color:#9a795d">
                                Kode pesanan: {{ $order->kode }}
                            </p>

                            <p class="text-sm mt-1" style="color:#9a795d">
                                Diajukan:
                                {{ $order->payment->diajukan_pada
                                    ? $order->payment->diajukan_pada->format('d-m-Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <span class="payment-status">
                            Menunggu Verifikasi
                        </span>

                    </div>

                    {{-- ISI PEMBAYARAN --}}
                    <div class="payment-body">

                        {{-- INFORMASI PEMBELI --}}
                        <div class="payment-section">

                            <h3>Informasi Pembeli</h3>

                            <p>
                                Nama:
                                <strong>{{ $order->user->name ?? '-' }}</strong>
                            </p>

                            <p class="mt-2">
                                Email:
                                {{ $order->user->email ?? '-' }}
                            </p>

                            <p class="mt-2">
                                Metode pembayaran:
                                <strong>Transfer Simulasi</strong>
                            </p>

                        </div>

                        {{-- DETAIL PEMBAYARAN --}}
                        <div class="payment-section">

                            <h3>Detail Pembayaran</h3>

                            <p class="payment-label">
                                TOTAL PEMBAYARAN
                            </p>

                            <h2 class="text-2xl font-bold" style="color:#925b32">
                                Rp{{ number_format($order->payment->nominal, 0, ',', '.') }}
                            </h2>

                            <p class="text-sm mt-2" style="color:#9a795d">
                                Tanggal pesanan:
                                {{ $order->created_at->format('d-m-Y H:i') }}
                            </p>

                        </div>

                        {{-- BARANG YANG DIPESAN --}}
                        <div class="payment-section">

                            <h3>Barang yang Dipesan</h3>

                            @foreach($order->items as $item)

                                <div class="payment-item">

                                    <div>
                                        <strong>
                                            {{ $item->nama_barang }}
                                        </strong>

                                        <p class="text-sm mt-1" style="color:#9a795d">
                                            {{ $item->jumlah }} barang
                                            × Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <strong>
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </strong>

                                </div>

                            @endforeach

                        </div>

                        {{-- ALAMAT PENGIRIMAN --}}
                        <div class="payment-section">

                            <h3>Alamat Pengiriman</h3>

                            <p>
                                {{ $order->alamat_pengiriman }}
                            </p>

                        </div>

                        {{-- TINDAKAN VERIFIKASI --}}
                        <div class="payment-section border-t pt-6">

                            <h3>Tindakan Verifikasi</h3>

                            {{-- SETUJUI PEMBAYARAN --}}
                            <form
                                action="{{ route('admin.pembayaran.setujui', $order) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
                                class="mb-4"
                            >

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn-approve"
                                >
                                    ✓ Setujui Pembayaran
                                </button>

                            </form>

                            {{-- TOLAK PEMBAYARAN --}}
                            <form
                                action="{{ route('admin.pembayaran.tolak', $order) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
                            >

                                @csrf
                                @method('PATCH')

                                <textarea
                                    name="catatan"
                                    rows="3"
                                    maxlength="1000"
                                    required
                                    class="payment-textarea"
                                    placeholder="Tuliskan alasan penolakan pembayaran..."
                                ></textarea>

                                <button
                                    type="submit"
                                    class="btn-reject"
                                >
                                    ✕ Tolak Pembayaran
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                {{-- JIKA BELUM ADA PEMBAYARAN --}}
                <div class="payment-empty">

                    <div class="text-3xl mb-4">
                        💳
                    </div>

                    <h3>
                        Belum Ada Pembayaran Masuk
                    </h3>

                    <p class="mt-2 text-sm" style="color:#9a795d">
                        Pengajuan pembayaran dari Pembeli akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

            {{-- PAGINATION --}}
            @if($orders->hasPages())
                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>

    </div>

</x-app-layout>