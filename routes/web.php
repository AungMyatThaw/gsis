<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.index');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

Route::get('/gallery', function () {
    return view('pages.gallery');
})->name('gallery');