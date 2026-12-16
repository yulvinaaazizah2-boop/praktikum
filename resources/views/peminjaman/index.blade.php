<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
        }
        h1 { color: #1e3a8a; }
        .menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 30px;
        }
        .menu a {
            background: #2563eb;
            color: white;
            padding: 25px 10px;
            text-decoration: none;
            border-radius: 8px;
        }
        .menu a:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Aplikasi Peminjaman Buku</h1>
    <p>Pengelolaan Data Anggota, Buku, dan Peminjaman</p>

    <div class="menu">
        <a href="/inner">INNER JOIN</a>
        <a href="/left">LEFT JOIN</a>
        <a href="/right">RIGHT JOIN</a>
        <a href="/relasi">Relasi Tiga Tabel</a>
        <a href="/aktif">Data Peminjaman</a>
        <a href="/jumlah">Jumlah Peminjaman</a>
    </div>
</div>
</body>
</html>
