@php
    $input = 'w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-blue-950 placeholder-slate-400 shadow-sm transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100 focus:outline-none';

    $label = 'mb-2 block text-sm font-bold text-blue-950';

    $error = 'mt-1.5 text-xs font-semibold text-red-600';
@endphp

<div class="space-y-6">

    {{-- ALASAN PENOLAKAN --}}
    @if (isset($product) && $product->exists && $product->status === \App\Models\Product::DITOLAK)
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <p class="font-extrabold text-red-900">Barang Ditolak Admin</p>
            <p class="mt-2 text-sm text-red-800">
                {{ $product->alasan_penolakan ?: 'Admin belum menuliskan alasan penolakan.' }}
            </p>
            <p class="mt-2 text-xs text-red-700">
                Silakan perbaiki informasi barang berikut dan simpan kembali untuk diperiksa.
            </p>
        </div>
    @endif

    {{-- KATEGORI --}}
    <div>
        <label class="{{ $label }}">Kategori Barang <span class="text-red-500">*</span></label>

        <select name="category" class="{{ $input }}" required>
            <option value="">Pilih kategori barang</option>

            @foreach ($categories as $kategori)
                <option value="{{ $kategori->name }}"
                    @selected(old('category', $product->category ?? '') == $kategori->name)>
                    {{ $kategori->name }}
                </option>
            @endforeach
        </select>

        @if ($categories->isEmpty())
            <p class="mt-2 text-sm text-amber-700">
                Belum ada kategori. Hubungi admin untuk menambahkan kategori.
            </p>
        @endif

        @error('category')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    {{-- SUBKATEGORI --}}
    <div>
        <label class="{{ $label }}">
            Subkategori Barang <span class="text-red-500">*</span>
        </label>

        <select
            name="subcategory"
            id="subcategory"
            class="{{ $input }}"
            required
            disabled
        >
            <option value="">Pilih subkategori barang</option>
        </select>

        @error('subcategory')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs text-slate-500">
            Pilih kategori utama terlebih dahulu untuk menampilkan subkategori.
        </p>
    </div>

    {{-- NAMA BARANG --}}
    <div>
        <label class="{{ $label }}">Nama Barang <span class="text-red-500">*</span></label>

        <input type="text"
               name="nama"
               value="{{ old('nama', $product->name ?? '') }}"
               placeholder="Contoh: Sepatu Nike Air Force 1"
               class="{{ $input }}"
               required>

        @error('nama')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    {{-- DESKRIPSI --}}
    <div>
        <label class="{{ $label }}">Deskripsi Barang <span class="text-red-500">*</span></label>

        <textarea name="deskripsi"
                  rows="5"
                  placeholder="Jelaskan kondisi, spesifikasi, dan informasi lainnya mengenai barang..."
                  class="{{ $input }} resize-y"
                  required>{{ old('deskripsi', $product->description ?? '') }}</textarea>

        @error('deskripsi')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    {{-- KONDISI --}}
    <div>
        <label class="{{ $label }}">Kondisi Barang <span class="text-red-500">*</span></label>

        <select name="kondisi" class="{{ $input }}" required>
            <option value="">Pilih kondisi barang</option>
            <option value="seperti_baru" @selected(old('kondisi', $product->condition ?? '') === 'seperti_baru')>
                Seperti Baru
            </option>
            <option value="baik" @selected(old('kondisi', $product->condition ?? '') === 'baik')>
                Baik
            </option>
            <option value="cukup" @selected(old('kondisi', $product->condition ?? '') === 'cukup')>
                Cukup
            </option>
        </select>

        @error('kondisi')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    {{-- HARGA --}}
    <div>
        <label class="{{ $label }}">
            Harga Barang (Rupiah) <span class="text-red-500">*</span>
        </label>

        <input type="number"
               name="harga"
               min="1"
               step="1"
               value="{{ old('harga', $product->price ?? '') }}"
               placeholder="Masukkan harga barang, contoh: 150000"
               class="{{ $input }}"
               required>

        <p class="mt-2 text-xs text-slate-500">
            Masukkan nominal harga dalam angka tanpa titik atau simbol Rp.
        </p>

        @error('harga')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

    {{-- FOTO BARANG --}}
    <div>
        <label class="{{ $label }}">Foto Barang</label>

        @if (isset($product) && $product->exists && $product->imageUrl())
            <div class="mb-4">
                <p class="mb-2 text-xs font-semibold text-slate-600">Foto saat ini:</p>

                <img src="{{ $product->imageUrl() }}"
                     class="h-36 w-36 rounded-xl border border-blue-200 object-cover shadow-sm"
                     alt="Foto barang">
            </div>
        @endif

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm transition hover:border-blue-400">

            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor"
                             stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 16l4-4 4 4 4-6 4 6M4 20h16a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-blue-950">
                            Unggah Foto Produk
                        </p>
                        <p class="text-xs text-slate-500">
                            Pilih foto terbaik barang yang akan dijual.
                        </p>
                    </div>
                </div>

                <input type="file"
                       name="foto"
                       accept="image/jpeg,image/png,image/webp"
                       class="block w-full rounded-xl border border-blue-100 bg-blue-50/50 p-3 text-sm text-slate-600
                              file:mr-4 file:rounded-lg file:border-0 file:bg-blue-900 file:px-4 file:py-2
                              file:text-sm file:font-bold file:text-white file:cursor-pointer
                              hover:file:bg-blue-950">

                <p class="text-xs text-slate-500">
                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    @if (isset($product) && $product->exists)
                        Kosongkan jika tidak ingin mengganti foto.
                    @endif
                </p>
            </div>
        </div>

        @error('foto')
            <p class="{{ $error }}">{{ $message }}</p>
        @enderror
    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.querySelector('select[name="category"]');
    const subcategorySelect = document.getElementById('subcategory');

    const subcategories = {
        'Pakaian': [
            'Baju',
            'Celana',
            'Rok',
            'Sepatu',
            'Tas',
            'Jaket'
        ],
        'Elektronik': [
            'HP',
            'Laptop',
            'Tablet',
            'Komputer',
            'Aksesori Elektronik'
        ],
        'Kendaraan': [
            'Mobil',
            'Motor',
            'Sepeda'
        ],
        'Buku': [
            'Novel',
            'Komik',
            'Buku Pelajaran',
            'Buku Pengetahuan'
        ],
        'Peralatan Olahraga': [
            'Sepak Bola',
            'Basket',
            'Badminton',
            'Fitness',
            'Peralatan Olahraga Lainnya'
        ]
    };

    const selectedSubcategory = @json(
        old('subcategory', $product->subcategory ?? '')
    );

    function updateSubcategories(selected = '') {
        const category = categorySelect.value;
        const options = subcategories[category] || [];

        subcategorySelect.innerHTML =
            '<option value="">Pilih subkategori barang</option>';

        subcategorySelect.disabled = options.length === 0;

        options.forEach(function (item) {
            const option = document.createElement('option');
            option.value = item;
            option.textContent = item;
            option.selected = item === selected;

            subcategorySelect.appendChild(option);
        });
    }

    categorySelect.addEventListener('change', function () {
        updateSubcategories();
    });

    updateSubcategories(selectedSubcategory);
});
</script>