@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-2xl">
    <h1 class="text-2xl font-bold text-amber-950 mb-6">Tambah Produk</h1>

    <form
        action="{{ route(request()->routeIs('user.products.*') ? 'user.products.store' : 'penjual.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @include('penjual.products.form')

        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="px-5 py-3 rounded-lg bg-blue-700 text-white font-semibold">
                Simpan Barang
            </button>

            <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
            class="px-5 py-3 rounded-lg bg-gray-200">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection