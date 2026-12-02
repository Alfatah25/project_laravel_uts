<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::get('mahasiswa/trash', [MahasiswaController::class, 'trash'])->name('mahasiswa.trash');
Route::get('mahasiswa/{id}/restore', [MahasiswaController::class, 'restore'])->name('mahasiswa.restore');
Route::delete('mahasiswa/{id}/force-delete', [MahasiswaController::class, 'forceDelete'])->name('mahasiswa.forceDelete');

Route::resource('prodi', ProdiController::class);
Route::resource('mahasiswa', MahasiswaController::class);