@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#EFF4FF] px-4 py-10 sm:px-6">

    <div class="mx-auto max-w-3xl">

        {{-- JUDUL --}}
        <div class="mb-7">
            <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-950">
                ← Kembali ke Barang Saya
            </a>

            <div class="mt-5">
                <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold tracking-wider text-blue-800">
                    SEKENOVA SELLER
                </span>
                <h1 class="mt-3 text-3xl font-extrabold text-blue-950">
                    Tambah Barang
                </h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Lengkapi informasi barang yang ingin kamu jual agar calon pembeli mendapatkan informasi yang jelas.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Periksa kembali data yang kamu masukkan.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM --}}
        <div class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">

            <div class="px-6 py-6 text-white sm:px-8"
                 style="background:linear-gradient(110deg,#0B1F4A,#1742A5,#2563EB);">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-2xl">
                        +
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold">Informasi Produk</h2>
                        <p class="mt-1 text-sm text-blue-100">
                            Isi detail barang dengan lengkap.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route(request()->routeIs('user.products.*') ? 'user.products.store' : 'penjual.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-6 sm:p-8">

                @csrf

                @include('penjual.products.form')

                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-blue-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
                       class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-blue-800 px-7 py-3 text-sm font-extrabold text-white shadow-md transition hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Simpan Barang →
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-5 text-center text-xs text-slate-400">
            SEKENOVA — Every Item Deserves a Second Story.
        </p>
    </div>
</div>
@endsection