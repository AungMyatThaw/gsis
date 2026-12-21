<?php

use App\Http\Controllers\Admin\CalendarController as AdminCalendarController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\LibraryController as AdminLibraryController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LibraryController;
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

Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
Route::get('/library/advanced', [LibraryController::class, 'advanced'])->name('library.advanced');
Route::post('/library/advanced/access', [LibraryController::class, 'advancedAccess'])->name('library.advanced.access');
Route::post('/library/advanced/logout', [LibraryController::class, 'advancedLogout'])->name('library.advanced.logout');
Route::get('/library/folders/{folder}/books', [LibraryController::class, 'books'])->name('library.books');
Route::get('/library/folders/{folder}/books/{book}', [LibraryController::class, 'reader'])->name('library.reader');
Route::get('/library/folders/{folder}/books/{book}/file', [LibraryController::class, 'file'])->name('library.file');
Route::get('/library/folders/{folder}/books/{book}/pages/{page}', [LibraryController::class, 'pageImage'])
    ->whereNumber('page')
    ->name('library.page');

Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Faq
    Route::resource('faqs', AdminFaqController::class)->except(['show', 'create', 'edit']);

    // Admin Calendar
    Route::get('/calendar/{type?}/{year?}', [AdminCalendarController::class, 'filterAdmin'])
        ->where('type', 'reception|primary|secondary|all')
        ->where('year', '[0-9]{4}-[0-9]{4}')
        ->name('calendar');

    Route::post('/calendar', [AdminCalendarController::class, 'store'])
        ->name('calendar.store');
    Route::delete('/calendar', [AdminCalendarController::class, 'destroy'])
        ->name('calendar.destroy');

    // Admin Library
    Route::get('/library', [AdminLibraryController::class, 'index'])->name('library.index');
    Route::get('/library/folders/create', [AdminLibraryController::class, 'createFolder'])->name('library.folders.create');
    Route::post('/library/folders', [AdminLibraryController::class, 'storeFolder'])->name('library.folders.store');
    Route::get('/library/folders/{folder}', [AdminLibraryController::class, 'show'])->name('library.folders.show');
    Route::put('/library/folders/{folder}', [AdminLibraryController::class, 'updateFolder'])->name('library.folders.update');
    Route::delete('/library/folders/{folder}', [AdminLibraryController::class, 'destroyFolder'])->name('library.folders.destroy');
    Route::post('/library/folders/{folder}/assign', [AdminLibraryController::class, 'assignClasses'])->name('library.folders.assign');
    Route::post('/library/folders/{folder}/books', [AdminLibraryController::class, 'storeBook'])->name('library.folders.books.store');
    Route::post('/library/folders/{folder}/books/chunk', [AdminLibraryController::class, 'storeBookChunk'])->name('library.folders.books.chunk');
    Route::put('/library/folders/{folder}/books/{book}', [AdminLibraryController::class, 'updateBook'])->name('library.folders.books.update');
    Route::delete('/library/folders/{folder}/books/{book}', [AdminLibraryController::class, 'destroyBook'])->name('library.folders.books.destroy');
});
