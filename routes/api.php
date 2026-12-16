<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;

Route::get('/peminjaman/inner', [PeminjamanController::class, 'innerJoin']);

Route::get('/peminjaman/left', [PeminjamanController::class, 'leftJoin']);

Route::get('/peminjaman/right', [PeminjamanController::class, 'rightJoin']);

Route::get('/peminjaman/aktif', [PeminjamanController::class, 'aktifJson']);

Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'jumlah']);
