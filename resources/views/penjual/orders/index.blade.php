<x-app-layout>
    <x-slot name="header">
        <div class="rounded-2xl bg-gradient-to-r from-blue-950 via-blue-800 to-blue-600 px-5 py-5 text-white shadow-md">
            <h2 class="text-3xl font-extrabold leading-tight">
                Pesanan Masuk
            </h2>
            <p class="mt-2 text-sm text-blue-100">
                Kelola pesanan pembeli di SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-3xl font-extrabold text-blue-950">
                            Daftar Pesanan
                        </h3>
                        <p class="mt-2 text-sm text-blue-700">
                            Periksa pesanan dan proses pengiriman barang.
                        </p>
                    </div>

                    <a href="{{ url()->previous() }}"
                       class="inline-flex items-center justify-center rounded-2xl border border-blue-200 bg-blue-50 px-6 py-3 text-sm font-bold text-blue-900 transition hover:bg-blue-100">
                        ← Kembali
                    </a>
                </div>

                @if($orders->count())
                    <div class="space-y-4">
                        @foreach($orders as $order)
                            <div class="rounded-2xl border border-blue-100 bg-slate-50 p-5 shadow-sm">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                    <div>
                                        <h4 class="text-lg font-bold text-blue-950">
                                            Pesanan #{{ $order->id }}
                                        </h4>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Pembeli: {{ $order->user->name ?? '-' }}
                                        </p>
                                        <p class="text-sm text-slate-600">
                                            Tanggal: {{ $order->created_at?->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="text-left lg:text-right">
                                        <p class="text-sm font-semibold text-blue-800">
                                            Status:
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-800">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="rounded-3xl border border-blue-200 bg-blue-50 px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm">
                            <span class="text-3xl">📦</span>
                        </div>

                        <h4 class="text-3xl font-extrabold text-blue-950">
                            Belum Ada Pesanan Masuk
                        </h4>

                        <p class="mt-3 text-base text-blue-700">
                            Pesanan dari pembeli akan muncul di halaman ini.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>