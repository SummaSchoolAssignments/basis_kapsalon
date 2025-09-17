<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/diensten', function () {
    return view('diensten');
});

Route::get('/producten', function () {
    return view('producten');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/producten/gel', function () {
    return view('producten_gel');
});