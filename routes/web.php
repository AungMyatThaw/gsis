<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/gallery', function () {
    return view('pages.gallery');
});

Route::get('/receptions', function () {
    return view('pages.receptions');
});

Route::get('/primary/overview', function () {
    return view('pages.primary.overview');
});
