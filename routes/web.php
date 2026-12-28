<?php

use App\Http\Controllers\Admin\AcademicYearController;
// use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Admin\ClassPageController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\HomeCarouselController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

// get township api
// Route::get('/api/townships', function () {
//     $json = Storage::get('data/all-townships.json');
//     $data = json_decode($json, true);

//     $townships = collect($data)
//         ->pluck('name.en')
//         ->filter()
//         ->unique()
//         ->sort()
//         ->values();

//     return response()->json($townships);
// })->name('api.townships');

// Route::get('/', function () {
//     return view('pages.index');
// })->name('home');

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

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('faqs', AdminFaqController::class)->except(['show', 'create', 'edit']);

    Route::get('classes', [ClassPageController::class, 'index'])->name('classes.index');

    Route::resource('academic-years', AcademicYearController::class)
        ->only(['store', 'destroy']);

    Route::resource('classes', SchoolClassController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['classes' => 'school_class']);

    Route::get('students/bulk-assign', [StudentController::class, 'bulkAssign'])->name('students.bulk-assign');
    Route::patch('students/bulk-assign', [StudentController::class, 'bulkAssignUpdate'])->name('students.bulk-assign.update');

    Route::resource('students', StudentController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['students' => 'student']);

    Route::patch('students/{student}/enrollment', [StudentController::class, 'updateEnrollment'])
        ->name('students.enrollment');

    Route::resource('super-admins', SuperAdminController::class)
        ->only(['index', 'store', 'update']);

    Route::resource('page-admins', PageAdminController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('home', [AdminHomeController::class, 'index'])->name('home.index');

    Route::resource('home-carousel', HomeCarouselController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['home-carousel' => 'home_carousel_photo']);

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
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');

Route::get('/admin/forgot-password', [ForgotPasswordController::class, 'show'])->name('admin.forgot-password');
Route::post('/admin/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('admin.forgot-password.send-otp');
Route::post('/admin/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('admin.forgot-password.verify-otp');
Route::post('/admin/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('admin.forgot-password.reset');
