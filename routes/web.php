<?php

use Illuminate\Support\Facades\Route;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', function () {
    return view('laravel'); // Laravel page loads first
});

Route::get('/laravel', function () {
    return view('laravel');
});

Route::get('/curriculum', function () {
    return view('curriculum');
});

Route::get('/gallery', function () {
    return view('gallery');
});