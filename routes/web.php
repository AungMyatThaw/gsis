<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;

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

Route::get('/gallery/{slug}', [GalleryController::class, 'show'])
    ->name('gallery.show');

Route::get('/register', function () {
    return view('pages.register');
})->name('register');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/news', function () {
    return view('pages.news');
})->name('news');

Route::get('/news/details', function () {
    return view('pages.news-details');
})->name('news.details');

Route::get('/calendar/{type?}/{year?}', [CalendarController::class, 'filter'])
    ->where('type', 'reception|year-1-9|year-10-11|pre-igcse|all')
    ->where('year', '[0-9]{4}-[0-9]{4}')
    ->name('calendar.filter');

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

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('faqs', AdminFaqController::class)->except(['show', 'create', 'edit']);
    Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
    Route::put('/gallery/{album}', [AdminGalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{album}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::post('/gallery/{album}/photos', [AdminGalleryController::class, 'storePhotos'])->name('gallery.photos.store');
    Route::patch('/gallery/{album}/photos/{gallery}/cover', [AdminGalleryController::class, 'setCoverPhoto'])->name('gallery.photos.cover');
    Route::delete('/gallery/{album}/photos', [AdminGalleryController::class, 'destroyPhotos'])->name('gallery.photos.bulk-destroy');
    Route::delete('/gallery/{album}/photos/{gallery}', [AdminGalleryController::class, 'destroyPhoto'])->name('gallery.photos.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');

Route::get('/admin/forgot-password', [ForgotPasswordController::class, 'show'])->name('admin.forgot-password');
Route::post('/admin/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('admin.forgot-password.send-otp');
Route::post('/admin/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('admin.forgot-password.verify-otp');
Route::post('/admin/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('admin.forgot-password.reset');
