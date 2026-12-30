<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CalendarController as AdminCalendarController;
use App\Http\Controllers\Admin\ClassPageController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HomeCarouselController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\JobVacancyController as AdminJobVacancyController;
use App\Http\Controllers\Admin\LibraryController as AdminLibraryController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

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

Route::get('/news', [NewsController::class, 'index'])->name('news');

Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.details');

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

// Job Vacancies Public Route by Ashmoon32
Route::get('/job-vacancies', [JobVacancyController::class, 'index'])
    ->name('job-vacancies');

Route::get('/job-vacancies/{jobVacancy}', [JobVacancyController::class, 'show'])
    ->name('job-vacancies.show');

// Library Public Routes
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

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // faq
    Route::resource('faqs', AdminFaqController::class)->except(['show', 'create', 'edit']);

    // Job Vacancy Admin Routes by Ashmoon32
    Route::resource('job-vacancies', AdminJobVacancyController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('classes', [ClassPageController::class, 'index'])->name('classes.index');

    Route::resource('classes', SchoolClassController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['classes' => 'school_class']);
    // academic years
    Route::resource('academic-years', AcademicYearController::class)
        ->only(['store', 'destroy']);

    // Admin Calendar
    Route::get('/calendar/{type?}/{year?}', [AdminCalendarController::class, 'filterAdmin'])
        ->where('type', 'reception|primary|secondary|all')
        ->where('year', '[0-9]{4}-[0-9]{4}')
        ->name('calendar');

    Route::post('/calendar', [AdminCalendarController::class, 'store'])
        ->name('calendar.store');
    Route::delete('/calendar', [AdminCalendarController::class, 'destroy'])
        ->name('calendar.destroy');

    // students
    Route::get('students/bulk-assign', [StudentController::class, 'bulkAssign'])->name('students.bulk-assign');
    Route::patch('students/bulk-assign', [StudentController::class, 'bulkAssignUpdate'])->name('students.bulk-assign.update');

    Route::resource('students', StudentController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['students' => 'student']);

    Route::patch('students/{student}/enrollment', [StudentController::class, 'updateEnrollment'])
        ->name('students.enrollment');

    // Middleware for Super Admin Route
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('super-admins', SuperAdminController::class)
            ->only(['index', 'store', 'update']);

        Route::resource('page-admins', PageAdminController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::post('page-admins/reset-password', [PageAdminController::class, 'resetPassword'])
            ->name('page-admins.reset-password');
    });

    Route::get('home', [AdminHomeController::class, 'index'])->name('home.index');

    Route::resource('home-carousel', HomeCarouselController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['home-carousel' => 'home_carousel_photo']);
    // gallery
    Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
    Route::get('/gallery/{slug}', [AdminGalleryController::class, 'show'])->name('gallery.show');
    Route::post('/gallery', [AdminGalleryController::class, 'store'])->name('gallery.store');
    Route::put('/gallery/{album}', [AdminGalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery', [AdminGalleryController::class, 'bulkDestroy'])->name('gallery.bulk-destroy');
    Route::delete('/gallery/{album}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
    Route::post('/gallery/{album}/photos', [AdminGalleryController::class, 'storePhotos'])->name('gallery.photos.store');
    Route::patch('/gallery/{album}/photos/{gallery}/cover', [AdminGalleryController::class, 'setCoverPhoto'])->name('gallery.photos.cover');
    Route::delete('/gallery/{album}/photos', [AdminGalleryController::class, 'destroyPhotos'])->name('gallery.photos.bulk-destroy');
    Route::delete('/gallery/{album}/photos/{gallery}', [AdminGalleryController::class, 'destroyPhoto'])->name('gallery.photos.destroy');

    Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
    Route::get('/news/{news}', [AdminNewsController::class, 'show'])->name('news.show');
    Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
    Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
    Route::delete('/news', [AdminNewsController::class, 'bulkDestroy'])->name('news.bulk-destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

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

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');

Route::get('/admin/forgot-password', [ForgotPasswordController::class, 'show'])->name('admin.forgot-password');
Route::post('/admin/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('admin.forgot-password.send-otp');
Route::post('/admin/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('admin.forgot-password.verify-otp');
Route::post('/admin/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('admin.forgot-password.reset');
