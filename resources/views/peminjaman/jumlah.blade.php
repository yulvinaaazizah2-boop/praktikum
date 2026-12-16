<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jumlah Peminjaman</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 30px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px; text-align: center; }
        nav a { display: inline-block; padding: 10px; margin: 3px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; }
        .jumlah { font-size: 45px; color: #2563eb; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Jumlah Seluruh Peminjaman</h2>

    <nav>
        <a href="/inner">INNER JOIN</a>
        <a href="/left">LEFT JOIN</a>
        <a href="/right">RIGHT JOIN</a>
        <a href="/relasi">Relasi</a>
        <a href="/aktif">Aktif</a>
        <a href="/jumlah">Jumlah</a>
    </nav>

    <p>Total data peminjaman buku:</p>
    <div class="jumlah">{{ $jumlah }}</div>
    <p>Data peminjaman tercatat dalam database.</p>
</div>
</body>
</html>
