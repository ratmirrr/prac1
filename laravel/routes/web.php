<?php

use App\Http\Controllers\CategoryFilmController;
use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('films.index'));

// Задание 1
Route::resource('films', FilmController::class)->except(['show']);

// Задание 2 (вложенный ресурс: /films/{film}/categories)
Route::resource('films.categories', CategoryFilmController::class)
    ->only(['index', 'create', 'store', 'destroy']);