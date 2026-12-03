<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BioskopController;
use App\Http\Controllers\FilmController;

Route::get('/', function () {
    return redirect()->route('film.index');
});

Route::get('film/trash', [FilmController::class, 'trash'])->name('film.trash');
Route::get('film/{id}/restore', [FilmController::class, 'restore'])->name('film.restore');
Route::delete('film/{id}/force-delete', [FilmController::class, 'forceDelete'])->name('film.forceDelete');

Route::resource('bioskop', BioskopController::class);
Route::resource('film', FilmController::class);