<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/mahasiswa/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');

use App\Http\Controllers\JurusanController;

Route::get('/jurusan', [JurusanController::class, 'index'])
->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
->name('jurusan.store');

Route::get('/jurusan/{id}', [JurusanController::class, 'show']);


use App\Http\Controllers\MatakuliahController;

Route::get('/', function () {
    return redirect()->route('matakuliah.index');
});

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

    use App\Http\Controllers\BarangController;

Route::get('/barang', [BarangController::class, 'index'])
    ->name('barang.index');

Route::get('/barang/create', [BarangController::class, 'create'])
    ->name('barang.create');

Route::post('/barang', [BarangController::class, 'store'])
    ->name('barang.store');


use App\Http\Controllers\PeminjamanController;

Route::get('/', fn() => redirect('/inner'));

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/right', 'right');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
    Route::get('/', function () {
    return view('peminjaman.index');
});
});
use App\Http\Controllers\CategoryController;

Route::resource('categories', CategoryController::class)
    ->except(['show']);

 