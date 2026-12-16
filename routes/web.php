<?php

use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/upload', function () {
    return view('upload');
}) ->name('upload');

route::get('/tenth', [myController::class, 'tenth'])
->name('tenth');

