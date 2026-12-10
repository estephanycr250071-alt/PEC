<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

Route::get('/guia', function () {
    return view('guia');
})->name('guia');

Route::get('/especies', function () {
    return view('especies');
})->name('especies');

Route::get('/avance', function () {
    return view('avance');
})->name('avance');