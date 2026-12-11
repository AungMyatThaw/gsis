<?php

use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.index');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/gallery', function () {
    return view('pages.gallery');
});

Route::get('/gallery', [GalleryController::class, 'index'])
    ->name('gallery');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/news', function () {
    return view('pages.news');
})->name('news');

Route::get('/calendar/{type?}/{year?}', [CalendarController::class, 'filter'])
    ->where('type', 'reception|year-1-9|year-10-11|pre-igcse|all')
    ->where('year', '[0-9]{4}-[0-9]{4}')
    ->name('calendar.filter');

Route::get('/admin_calendar/{type?}/{year?}', [CalendarController::class, 'filterAdmin'])
    ->where('type', 'reception|year-1-9|year-10-11|pre-igcse|all')
    ->where('year', '[0-9]{4}-[0-9]{4}')
    ->name('admin.calendar');

Route::post('/admin_calendar', [CalendarController::class, 'store'])
    ->name('admin.calendar.store');

Route::get('/programs/{program}/overview', [ProgramController::class, 'overview'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.overview');

Route::get('/programs/{program}/curriculum', [ProgramController::class, 'curriculum'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.curriculum');

Route::get('/programs/{program}/principal-message', [ProgramController::class, 'principalMessage'])
    ->whereIn('program', ['receptions', 'primary', 'secondary'])
    ->name('programs.principal-message');

Route::get('/faqs', [FaqController::class, 'index'])
    ->name('faqs');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('faqs', AdminFaqController::class)->except(['show', 'create', 'edit']);
});
