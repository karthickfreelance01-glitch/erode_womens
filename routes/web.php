<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website – clean URLs, no .html / .php
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'service'])->name('service.show');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/enquiry', [PageController::class, 'storeEnquiry'])->middleware('throttle:10,1')->name('enquiry.store');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.submit');

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::post('/enquiries/bulk', [EnquiryController::class, 'bulk'])->name('enquiries.bulk');
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::get('/seo/{seo}/edit', [SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo/{seo}', [SeoController::class, 'update'])->name('seo.update');

        Route::get('/profile', [AuthController::class, 'showPassword'])->name('profile');
        Route::put('/profile', [AuthController::class, 'updatePassword'])->name('profile.update');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
