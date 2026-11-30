@php
    $input = 'w-full rounded-xl border-coklat-200 bg-white text-coklat-950 placeholder-coklat-300
              focus:border-coklat-500 focus:ring-coklat-500';
    $label = 'block text-sm font-semibold text-coklat-900 mb-1.5';
    $error = 'text-red-600 text-sm mt-1';
@endphp

{{-- Alasan penolakan, hanya tampil saat mengedit barang yang ditolak --}}
@if (isset($product) && $product->exists && $product->status === \App\Models\Product::DITOLAK)
    <div class="rounded-2xl bg-red-50 border border-red-200 p-4">
        <p class="font-semibold text-red-900">Barang ini ditolak admin</p>
        <p class="text-sm text-red-800 mt-1">
            {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
        </p>
        <p class="text-sm text-red-800 mt-1">Perbaiki data di bawah, lalu simpan untuk diperiksa ulang.</p>
    </div>
@endif

<div>
    <label class="{{ $label }}">Kategori</label>

    <select name="category" class="{{ $input }}" required>
        <option value="">Pilih kategori</option>

        @foreach ($categories as $kategori)
            <option value="{{ $kategori->name }}"
                @selected(old('category', $product->category ?? '') == $kategori->name)>
                {{ $kategori->name }}
            </option>
        @endforeach
    </select>

    @if ($categories->isEmpty())
        <p class="text-yellow-700 text-sm mt-2">
            Belum ada kategori. Hubungi admin untuk menambahkan kategori.
        </p>
    @endif

    @error('category')
        <p class="{{ $error }}">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="{{ $label }}">Nama barang</label>
    <input type="text" name="nama"
        value="{{ old('nama', $product->name ?? '') }}"
        class="{{ $input }}" required>

    @error('nama')
        <p class="{{ $error }}">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="{{ $label }}">Deskripsi</label>
    <textarea name="deskripsi" rows="4" class="{{ $input }}" required>{{ old('deskripsi', $product->description ?? '') }}</textarea>

    @error('deskripsi')
        <p class="{{ $error }}">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="{{ $label }}">Kondisi barang</label>
    <select name="kondisi" class="{{ $input }}" required>
        <option value="">Pilih kondisi</option>
        <option value="seperti_baru" @selected(old('kondisi', $product->condition ?? '') === 'seperti_baru')>Seperti baru</option>
        <option value="baik" @selected(old('kondisi', $product->condition ?? '') === 'baik')>Baik</option>
        <option value="cukup" @selected(old('kondisi', $product->condition ?? '') === 'cukup')>Cukup</option>
    </select>

    @error('kondisi')
        <p class="{{ $error }}">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="{{ $label }}">Harga (Rupiah)</label>
        <input type="number" name="harga" min="1"
            value="{{ old('harga', $product->price ?? '') }}"
            class="{{ $input }}" required>

        @error('harga')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="{{ $label }}">Stok</label>
        <input type="number" name="stok" min="1"
            value="{{ old('stok', $product->stock ?? 1) }}"
            class="{{ $input }}" required>

        @error('stok')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label class="{{ $label }}">Foto barang</label>

    @if (isset($product) && $product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
            class="w-32 h-32 object-cover rounded-2xl mb-3"
            alt="Foto barang">
    @endif

    <input type="file" name="foto"
        accept="image/jpeg,image/png,image/webp"
        class="{{ $input }} p-2.5 file:mr-3 file:rounded-lg file:border-0 file:bg-coklat-100 file:px-3 file:py-1.5
               file:text-sm file:font-semibold file:text-coklat-800 hover:file:bg-coklat-200">

    @error('foto')
        <p class="{{ $error }}">{{ $message }}</p>
    @enderror

    <p class="text-sm text-coklat-600 mt-1">
        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
        @if (isset($product) && $product->exists)
            Kosongkan jika tidak ingin mengganti foto.
        @endif
    </p>
</div>