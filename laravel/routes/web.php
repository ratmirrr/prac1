<?php

use App\Http\Controllers\CategoryFilmController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\RatingFilmController;
use App\Http\Controllers\ReviewFilmController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('films.index'));

// Фильмы (прошлое задание)
Route::resource('films', FilmController::class)->except(['show']);
Route::resource('films.categories', CategoryFilmController::class)
    ->only(['index', 'create', 'store', 'destroy']);

// Задание 1. Пользователи
Route::resource('users', UserController::class)->only(['index', 'destroy']);
Route::patch('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

// Задание 2. Отзывы
Route::resource('reviews', ReviewFilmController::class)->only(['index', 'destroy']);
Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');

// Задание 3. Оценки
Route::resource('ratings', RatingFilmController::class)->only(['index', 'destroy']);