@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-blue-50/70 py-10">

    <div class="container mx-auto px-4 sm:px-6 max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-blue-950">
                Ubah Produk
            </h1>

            <p class="text-sm text-blue-600 mt-2">
                Perbarui informasi barang yang kamu jual di SEKENOVA.
            </p>
        </div>

        @if ($product->status === 'rejected')
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl mb-5">
                <p class="font-bold">Produk Ditolak Admin</p>
                <p class="text-sm mt-1">
                    Silakan periksa kembali informasi produk sebelum menyimpan perubahan.
                </p>
            </div>

        @elseif ($product->status === 'approved')
            <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded-xl mb-5">
                <p class="font-bold">Produk Telah Disetujui</p>
                <p class="text-sm mt-1">
                    Jika kamu mengubah produk ini, produk akan kembali menunggu persetujuan Admin.
                </p>
            </div>
        @endif

        <form
            action="{{ route(request()->routeIs('user.products.*') ? 'user.products.update' : 'penjual.products.update', $product) }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white border border-blue-100 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6">

            @csrf
            @method('PUT')

            @include('penjual.products.form')

            <div class="flex flex-wrap gap-3 pt-5 border-t border-blue-100">

                <button
                    type="submit"
                    class="!bg-blue-800 hover:!bg-blue-950 !text-white !border-2 !border-blue-800 px-6 py-3 rounded-xl text-sm font-bold shadow-md transition duration-200">

                    <span class="!text-white">Simpan Perubahan</span>

                </button>

                <a
                    href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
                    class="!bg-white hover:!bg-red-50 !text-red-600 !border-2 !border-red-500 px-6 py-3 rounded-xl text-sm font-bold transition duration-200">
                    
                    <span class="!text-red-600">Batal</span>
                </a>

            </div>

        </form>

    </div>
</div>
@endsection