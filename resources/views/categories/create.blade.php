
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto p-6">

    <div class="bg-white rounded-xl shadow p-6">

        <h1 class="text-2xl font-bold mb-6">
            Form Tambah Kategori
        </h1>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Nama Kategori
                </label>

                <input type="text"
                       name="nama_kategori"
                       value="{{ old('nama_kategori') }}"
                       placeholder="Masukkan nama kategori"
                       class="w-full border border-gray-300 rounded-lg p-3"
                       required>
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          rows="4"
                          placeholder="Masukkan deskripsi kategori"
                          class="w-full border border-gray-300 rounded-lg p-3">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                Simpan Kategori
            </button>

            <a href="{{ route('categories.index') }}"
               class="ml-3 text-gray-600">
                Kembali
            </a>

        </form>

    </div>
</div>

</body>
</html>
