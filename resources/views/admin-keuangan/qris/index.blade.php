<x-admin-keuangan-layout title="Pengaturan QRIS - SEKENOVA" header="Pengaturan QRIS">
<div class="min-h-screen bg-slate-50 p-6">

    <div class="mx-auto max-w-4xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">
                Pengaturan QRIS
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola gambar QRIS resmi untuk pembayaran iklan penjual SEKENOVA.            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h2 class="mb-2 text-lg font-semibold text-slate-800">
                QRIS Pembayaran Iklan
            </h2>

            <p class="mb-5 text-sm text-slate-500">
                Unggah gambar QRIS resmi milik penerima pembayaran.
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            @if($qris)
                <div class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-5 text-center">
                    <p class="mb-4 font-medium text-slate-700">
                        QRIS yang sedang digunakan
                    </p>

                    <img
                        src="{{ $qris }}"
                        alt="QRIS pembayaran iklan SEKENOVA"
                        class="mx-auto max-h-80 rounded-xl object-contain"
                    >
                </div>
            @else
                <div class="mb-6 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                    <div class="mb-3 text-4xl">▦</div>

                    <p class="font-semibold text-slate-700">
                        Belum ada QRIS resmi
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Silakan unggah gambar QRIS resmi untuk mengaktifkan pembayaran QRIS.
                    </p>
                </div>
            @endif

            <form
                action="{{ route('admin-keuangan.qris.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Pilih Gambar QRIS
                </label>

                <input
                    type="file"
                    name="gambar_qris"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                    class="mb-5 block w-full rounded-xl border border-slate-300 p-3 text-sm"
                >

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700"
                >
                    Simpan QRIS
                </button>
            </form>

        </div>

        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            <strong>Perhatian:</strong>
            Pastikan gambar yang diunggah merupakan QRIS resmi milik penerima pembayaran.
            Jangan menggunakan QRIS contoh atau QRIS milik orang lain.
        </div>

    </div>
</div>
</x-admin-keuangan-layout>
