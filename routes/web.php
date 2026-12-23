<?php

use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/upload', function () {
    return view('upload');
}) ->name('upload');

Route::post('/upload', [MyController::class, 'store'])
    ->name('upload.store');

route::get('/tenth', [myController::class, 'tenth'])
    ->name('tenth');

route::get('/eleventh', [myController::class, 'eleventh'])
    ->name('eleventh');


