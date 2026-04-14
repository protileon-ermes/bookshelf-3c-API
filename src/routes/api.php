<?php

use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::apiResource('genres', GenreController::class);
Route::apiResource('books', BookController::class);

Route::get('genres/{genre}/books', [GenreController::class, 'booksByGenre']);