<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;

Route::get('/penjualan', [PenjualanController::class, 'listData']);