<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // 1. INNER JOIN - TAMPILAN WEb
    public function inner()
    {
        $data = DB::table('peminjaman as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam'
            )
            ->get();

        return view('peminjaman.inner', compact('data'));
    }

    // =====================================
    // 2. LEFT JOIN - TAMPILAN WEB
    // =====================================
    public function left()
    {
        $data = DB::table('anggotas as a')
            ->leftJoin('peminjaman as p', 'a.id', '=', 'p.anggota_id')
            ->leftJoin('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select(
                'a.id as anggota_id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam'
            )
            ->get();

        return view('peminjaman.left', compact('data'));
    }

    // =====================================
    // 3. RIGHT JOIN - TAMPILAN WEB
    // =====================================
    public function right()
    {
        $data = DB::table('peminjaman as p')
            ->rightJoin('bukus as b', 'p.buku_id', '=', 'b.id')
            ->leftJoin('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam'
            )
            ->get();

        return view('peminjaman.right', compact('data'));
    }

    // =====================================
    // 4. RELASI TIGA TABEL - TAMPILAN WEB
    // =====================================
    public function relasi()
    {
        $data = DB::table('peminjaman as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam'
            )
            ->get();

        return view('peminjaman.relasi', compact('data'));
    }

    // =====================================
    // 5. PEMINJAMAN - TAMPILAN WEB
    // =====================================
    public function aktif()
    {
        $data = DB::table('peminjaman as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->where('p.status', 'aktif')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam',
                'p.status'
            )
            ->get();

        return view('peminjaman.aktif', compact('data'));
    }

    // =====================================
    // 6. JUMLAH PEMINJAMAN - TAMPILAN WEB
    // =====================================
    public function jumlah()
    {
        $jumlah = DB::table('peminjaman')->count();

        return view('peminjaman.jumlah', compact('jumlah'));
    }


    // =====================================
    // 7. INNER JOIN - FORMAT JSON
    // =====================================
    public function apiInner()
    {
        $data = DB::table('peminjaman as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam',
                'p.status'
            )
            ->get();

        return response()->json([
            'message' => 'Data INNER JOIN berhasil ditampilkan',
            'data' => $data
        ]);
    }


    // =====================================
    // 8. LEFT JOIN - FORMAT JSON
    // =====================================
    public function apiLeft()
    {
        $data = DB::table('anggotas as a')
            ->leftJoin('peminjaman as p', 'a.id', '=', 'p.anggota_id')
            ->leftJoin('bukus as b', 'p.buku_id', '=', 'b.id')
            ->select(
                'a.id as anggota_id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam',
                'p.status'
            )
            ->get();

        return response()->json([
            'message' => 'Data LEFT JOIN berhasil ditampilkan',
            'data' => $data
        ]);
    }


    // =====================================
    // 9. RIGHT JOIN - FORMAT JSON
    // =====================================
    public function apiRight()
    {
        $data = DB::table('peminjaman as p')
            ->rightJoin('bukus as b', 'p.buku_id', '=', 'b.id')
            ->leftJoin('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam',
                'p.status'
            )
            ->get();

        return response()->json([
            'message' => 'Data RIGHT JOIN berhasil ditampilkan',
            'data' => $data
        ]);
    }


    // =====================================
    // 10. PEMINJAMAN AKTIF - FORMAT JSON

    public function apiAktif()
    {
        $data = DB::table('peminjaman as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('bukus as b', 'p.buku_id', '=', 'b.id')
            ->where('p.status', 'aktif')
            ->select(
                'p.id',
                'a.nama',
                'b.judul',
                'p.tanggal_pinjam',
                'p.status'
            )
            ->get();

        return response()->json([
            'message' => 'Data peminjaman aktif berhasil ditampilkan',
            'data' => $data
        ]);
    }


    //  JUMLAH PEMINJAMAN - FORMAT JSON
    public function apiJumlah()
    {
        $jumlah = DB::table('peminjaman')->count();

        return response()->json([
            'message' => 'Jumlah peminjaman berhasil ditampilkan',
            'jumlah_peminjaman' => $jumlah
        ]);
    }
}
