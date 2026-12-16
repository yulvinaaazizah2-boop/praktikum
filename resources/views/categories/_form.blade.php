<div class="mb-4">
    <label class="block font-semibold mb-2">
        Nama Kategori
    </label>

    <input type="text"
           name="nama_kategori"
           value="{{ old('nama_kategori', $category->nama_kategori ?? '') }}"
           placeholder="Masukkan nama kategori"
           class="w-full border rounded-lg p-3"
           required>

    @error('nama_kategori')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label class="block font-semibold mb-2">
        Deskripsi
    </label>

    <textarea name="deskripsi"
              rows="4"
              placeholder="Deskripsi kategori..."
              class="w-full border rounded-lg p-3">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>

    @error('deskripsi')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<button type="submit"
        class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
    {{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}
</button>

<a href="{{ route('categories.index') }}"
   class="ml-2 text-gray-600">
    Batal
</a>
