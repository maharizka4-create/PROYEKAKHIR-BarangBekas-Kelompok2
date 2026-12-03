<form method="POST" action="{{ $action }}"
      class="space-y-6">

    @csrf

    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- NAMA PAKET --}}
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Nama Paket
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $package->name) }}"
               placeholder="Contoh: Paket Premium"
               required
               class="w-full border border-slate-300 rounded-xl
                      px-4 py-3 focus:ring-2 focus:ring-blue-500
                      focus:outline-none">

        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- DURASI DAN HARGA --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Durasi Iklan
            </label>

            <input type="number"
                   name="duration_days"
                   min="1"
                   max="365"
                   value="{{ old('duration_days', $package->duration_days) }}"
                   placeholder="Contoh: 7"
                   required
                   class="w-full border border-slate-300 rounded-xl
                          px-4 py-3 focus:ring-2 focus:ring-blue-500
                          focus:outline-none">

            <p class="text-xs text-slate-400 mt-1">
                Masukkan durasi dalam hari.
            </p>

            @error('duration_days')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Harga Paket (Rupiah)
            </label>

            <input type="number"
                   name="price"
                   min="0"
                   step="1"
                   value="{{ old('price', $package->price) }}"
                   placeholder="Contoh: 10000"
                   required
                   class="w-full border border-slate-300 rounded-xl
                          px-4 py-3 focus:ring-2 focus:ring-blue-500
                          focus:outline-none">

            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>

    {{-- DESKRIPSI --}}
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Deskripsi Paket
        </label>

        <textarea name="description"
                  rows="4"
                  placeholder="Jelaskan keuntungan paket iklan ini..."
                  class="w-full border border-slate-300 rounded-xl
                         px-4 py-3 focus:ring-2 focus:ring-blue-500
                         focus:outline-none">{{ old('description', $package->description) }}</textarea>

        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- STATUS PAKET --}}
    <div class="bg-blue-50 border border-blue-100
                rounded-xl p-4">

        <label class="flex items-center gap-3 cursor-pointer">

            <input type="checkbox"
                   name="is_active"
                   value="1"
                   {{ old('is_active', $package->exists ? $package->is_active : true) ? 'checked' : '' }}
                   class="w-5 h-5 rounded text-blue-600">

            <div>
                <p class="font-semibold text-blue-900">
                    Aktifkan Paket
                </p>

                <p class="text-sm text-blue-700">
                    Paket aktif dapat dipilih oleh pengguna.
                </p>
            </div>

        </label>

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="flex justify-end items-center gap-3
                pt-4 border-t">

        <button type="submit"
                class="bg-blue-700 hover:bg-blue-800
                       text-white px-6 py-3 rounded-xl
                       font-semibold transition">

            {{ $method === 'PUT' ? 'Simpan Perubahan' : 'Simpan Paket' }}

        </button>

        <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
           class="text-center bg-slate-100 hover:bg-slate-200
                  text-slate-700 px-6 py-3 rounded-xl
                  font-semibold transition">
            Batal
        </a>

    </div>

</form>