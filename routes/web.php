<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\AktorController;
use App\Http\Controllers\PeranController;
use Illuminate\Support\Facades\Route;



Route::get('/film', [FilmController::class, 'index'])->name('film.index'); 
Route::get('/film/create', [FilmController::class, 'create'])->name('film.create'); 
Route::get('/film/{film}', [FilmController::class, 'show'])->name('film.show'); 
Route::post('/film', [FilmController::class, 'store'])->name('film.store'); 
Route::get('/film/{film}/edit', [FilmController::class, 'edit'])->name('film.edit'); 
Route::put('/film/{film}', [FilmController::class, 'update'])->name('film.update'); 
Route::delete('/film/{film}', [FilmController::class, 'destroy'])->name('film.destroy'); 


Route::get('/aktor', [AktorController::class, 'index'])->name('aktor.index');
Route::get('/aktor/create', [AktorController::class, 'create'])->name('aktor.create');
Route::get('/aktor/{aktor}', [AktorController::class, 'show'])->name('aktor.show');
Route::post('/aktor', [AktorController::class, 'store'])->name('aktor.store');
Route::get('/aktor/{aktor}/edit', [AktorController::class, 'edit'])->name('aktor.edit');
Route::put('/aktor/{aktor}', [AktorController::class, 'update'])->name('aktor.update'); 
Route::delete('/aktor/{aktor}', [AktorController::class, 'destroy'])->name('aktor.destroy');

Route::get('/peran', [PeranController::class, 'index'])->name('peran.index');
Route::get('/peran/create', [PeranController::class, 'create'])->name('peran.create');
Route::get('/peran/{peran}', [PeranController::class, 'show'])->name('peran.show');
Route::post('/peran', [PeranController::class, 'store'])->name('peran.store');
Route::get('/peran/{peran}/edit', [PeranController::class, 'edit'])->name('peran.edit');
Route::put('/peran/{peran}', [PeranController::class, 'update'])->name('peran.update');
Route::delete('/peran/{peran}', [PeranController::class, 'destroy'])->name('peran.destroy');


Route::get('/', function () {
    return to_route('film.index');
});