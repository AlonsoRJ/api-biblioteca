<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Las rutas específicas se colocan antes de las que reciben un ID.
Route::get('/books/search', [BookController::class, 'search']);
Route::get('/books/genre', [BookController::class, 'genre']);
Route::get('/books/available', [BookController::class, 'available']);

Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
Route::get('/books/{book}', [BookController::class, 'show'])->whereNumber('book');
Route::match(['put', 'patch'], '/books/{book}', [BookController::class, 'update'])->whereNumber('book');
Route::delete('/books/{book}', [BookController::class, 'destroy'])->whereNumber('book');
