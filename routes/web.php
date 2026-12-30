<?php

use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/upload', function () {
    return view('upload');
}) ->name('upload');

Route::get('about-us', function () {
    return view('about-us');
});

Route::post('/upload', [MyController::class, 'store'])
    ->name('upload.store');

route::get('/tenth', [MyController::class, 'tenth'])
    ->name('tenth');

route::get('/eleventh', [MyController::class, 'eleventh'])
    ->name('eleventh');

Route::get('/books/{book}', [MyController::class, 'show'])
    ->name('books.show');


