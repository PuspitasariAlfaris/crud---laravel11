<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

// Route cetak PDF
Route::get('mahasiswa/cetak/pdf', [MahasiswaController::class, 'cetakPdf'])->name('mahasiswa.cetak.pdf');

// Route export Excel
Route::get('mahasiswa/export/excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export.excel');

// Route resource CRUD mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);