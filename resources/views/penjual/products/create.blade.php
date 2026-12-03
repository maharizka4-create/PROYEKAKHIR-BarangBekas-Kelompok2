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

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-blue-100 pt-6 sm:flex-row sm:justify-end">

            <a href="{{ route(request()->routeIs('user.products.*') ? 'user.products.index' : 'penjual.products.index') }}"
            style="background-color: #DC2626 !important; color: white !important;"
            class="rounded-xl px-7 py-3 text-center text-sm font-bold shadow-md hover:opacity-90">
                Batal
            </a>

            <button type="submit"
                    style="background-color: #0B1F4A !important; color: white !important;"
                    class="rounded-xl px-7 py-3 text-sm font-extrabold shadow-md hover:opacity-90">
                Simpan Barang →
            </button>

        </div>
    </form>
</div>
@endsection