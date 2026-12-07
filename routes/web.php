<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProgramController;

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
})->name('contact');

Route::get('/programs/{program}/overview', [ProgramController::class, 'overview'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.overview');

Route::get('/programs/{program}/curriculum', [ProgramController::class, 'curriculum'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.curriculum');

Route::get('/programs/{program}/principal-message', [ProgramController::class, 'principalMessage'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.principal-message');
