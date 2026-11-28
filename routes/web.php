<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/gallery', function () {
    return view('pages.gallery');
});

Route::get('/gallery', [GalleryController::class, 'index'])
    ->name('gallery');


Route::get('/contact', function () {
    return view('pages.contact');
});