<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LEFT JOIN</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 30px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        nav a { display: inline-block; padding: 10px; margin: 3px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #2563eb; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Peminjaman Buku - LEFT JOIN</h2>

    <nav>
        <a href="/inner">INNER JOIN</a>
        <a href="/left">LEFT JOIN</a>
        <a href="/right">RIGHT JOIN</a>
        <a href="/relasi">Relasi</a>
        <a href="/aktif">Aktif</a>
        <a href="/jumlah">Jumlah</a>
    </nav>

    <table>
        <tr>
            <th>No</th>
            <th>ID Anggota</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
        </tr>

        @forelse($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->anggota_id }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->judul ?? '-' }}</td>
            <td>{{ $item->tanggal_pinjam ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="5">Belum ada data.</td></tr>
        @endforelse
    </table>
</div>
</body>
</html>
