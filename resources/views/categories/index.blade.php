
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk - Jajanan Daerah</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .category-card img {
            transition: transform 0.4s ease;
        }

        .category-card:hover img {
            transform: scale(1.08);
        }
    </style>
</head>

<body class="bg-white">

    <!-- HEADER -->
    <header class="bg-[#ff777b] px-6 md:px-16 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <h1 class="text-3xl font-bold text-black tracking-tight">
                Jajanan<span class="text-white">Daerah</span>
            </h1>

            <div class="flex items-center gap-5 text-black text-sm">
                <a href="#" class="hidden md:block hover:text-white">
                    Beranda
                </a>

                <a href="#" class="hover:text-white">
                    🔍
                </a>

                <a href="#" class="hover:text-white">
                    🛒
                </a>

                <a href="#" class="hover:text-white">
                    👤 Masuk
                </a>
            </div>

        </div>
    </header>

    <!-- MENU NAVIGASI -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto flex justify-center gap-10 py-5
                    text-gray-800 text-sm md:text-base font-medium">

            <a href="#" class="hover:text-pink-500">
                Jajanan Pasar
            </a>

            <a href="#" class="hover:text-pink-500">
                Roti
            </a>

            <a href="#" class="hover:text-pink-500">
                Kue Kering
            </a>

            <a href="#" class="hover:text-pink-500">
                Paket Tampah
            </a>

        </div>
    </nav>

    <!-- JUDUL -->
    <main class="max-w-7xl mx-auto px-6 md:px-12 py-12">

        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-semibold text-gray-900">
                KATEGORI PRODUK
            </h2>

            <p class="text-gray-500 mt-3">
                Temukan berbagai pilihan jajanan dan makanan favoritmu.
            </p>
        </div>

        <!-- DAFTAR KATEGORI -->
        <div id="daftar-kategori"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

            @php
                $categoryImages = [
                    'jajanan pasar' => 'jajanan-pasar.jpg',
                    'roti' => 'roti.jpg',
                    'kue kering' => 'kue-kering.jpg',
                    'paket tampah' => 'paket-tampah.jpg',
                    'keripik' => 'keripik.jpg',
                    'kue tradisional' => 'kue-tradisional.jpg',
                    'camilan manis' => 'camilan-manis.jpg',
                    'camilan gurih' => 'camilan-gurih.jpg',
                    'makanan basah' => 'makanan-basah.jpg',
                    'makanan kering' => 'makanan-kering.jpg',
                ];
            @endphp

            @forelse($categories as $category)

                @php
                    $key = strtolower(trim($category->nama_kategori));
                    $image = $categoryImages[$key] ?? 'default.jpg';
                @endphp

                <a href="#kategori-{{ $category->id }}"
                   id="kategori-{{ $category->id }}"
                   class="category-card group block rounded-2xl overflow-hidden
                          shadow-lg border border-gray-100 bg-white">

                    <div class="relative h-64 overflow-hidden bg-pink-100">

                        <img
                            src="{{ asset('images/kategori/' . $image) }}"
                            alt="{{ $category->nama_kategori }}"
                            class="w-full h-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="hidden absolute inset-0 items-center justify-center
                                    bg-gradient-to-br from-pink-200 to-orange-100">
                            <span class="text-6xl">🍰</span>
                        </div>

                        <div class="absolute bottom-0 left-0 right-0
                                    bg-black/60 p-4">

                            <h3 class="text-white text-lg font-semibold uppercase">
                                {{ $category->nama_kategori }}
                            </h3>

                        </div>

                    </div>

                    <div class="p-4">
                        <p class="text-gray-500 text-sm">
                            {{ $category->deskripsi ?? 'Temukan pilihan produk terbaik dari kategori ini.' }}
                        </p>
                    </div>

                </a>

            @empty

                <div class="col-span-full text-center py-16">
                    <div class="text-6xl mb-4">🍪</div>

                    <h3 class="text-xl font-semibold text-gray-700">
                        Belum Ada Kategori
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Kategori produk akan ditampilkan di sini.
                    </p>
                </div>

            @endforelse

        </div>

        <!-- LIHAT SEMUA -->
        <div class="text-center mt-14">

            <a href="#daftar-kategori"
               class="inline-block text-2xl font-medium text-gray-900
                      border-b-2 border-gray-400 pb-1
                      hover:text-pink-500 hover:border-pink-500">

                Lihat Semua Kategori →
            </a>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-[#ff777b] mt-16 py-8 text-center text-white">

        <h2 class="text-xl font-bold">
            Jajanan Daerah
        </h2>

        <p class="text-sm mt-2">
            Menyediakan berbagai pilihan jajanan dan makanan daerah.
        </p>

        <p class="text-xs mt-5">
            © 2026 Jajanan Daerah. All Rights Reserved.
        </p>

    </footer>

</body>
</html>
