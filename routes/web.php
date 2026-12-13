<?php

use App\Modules\Permohonan\Infrastructure\Http\Controllers\BerandaController;
use App\Modules\Permohonan\Infrastructure\Http\Controllers\BuatSuratController;
use App\Modules\Wilayah\Infrastructure\Http\Controllers\BerandaPersetujuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('beranda');
Route::get('/buat-surat', BuatSuratController::class)->name('buat-surat');
Route::get('/persetujuan/{token}', BerandaPersetujuanController::class)->name('persetujuan');
