<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site (URL structure preserved from WordPress / WooCommerce for SEO)
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::get('/robots.txt', [SiteController::class, 'robots']);

Route::get('/product/{slug}', [SiteController::class, 'service'])->name('service');
Route::get('/faq/{slug}', [SiteController::class, 'faq']);
Route::get('/testimonial/{slug}', [SiteController::class, 'testimonial']);
Route::get('/store/{slug}', [SiteController::class, 'branch']);
Route::get('/staff/{slug}', [SiteController::class, 'staff']);
Route::get('/download/{slug}', [SiteController::class, 'download']);

// Old WooCommerce archive / pagination URLs
Route::get('/product-category/{any?}', fn () => redirect('/services/', 301))->where('any', '.*');
Route::get('/product-tag/{any?}', fn () => redirect('/services/', 301))->where('any', '.*');
Route::get('/payments/page/{n}', fn () => redirect('/payments/', 301))->where('n', '[0-9]+');
Route::get('/services/page/{n}', fn () => redirect('/services/', 301))->where('n', '[0-9]+');

Route::post('/contact-us', [SiteController::class, 'contactSubmit'])->middleware('throttle:10,1')->name('contact.submit');
Route::post('/newsletter', [SiteController::class, 'subscribe'])->middleware('throttle:10,1')->name('newsletter');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:8,1');
    Route::get('/forgot-password', [AuthController::class, 'forgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Application wizard (guests can apply; an account is created on submit)
|--------------------------------------------------------------------------
*/
Route::get('/apply', [ApplyController::class, 'create'])->name('apply');
Route::post('/apply', [ApplyController::class, 'store'])->middleware('throttle:20,1')->name('apply.store');

Route::get('/documents/{document}', [DocumentController::class, 'show'])->middleware('auth')->name('documents.show');

/*
|--------------------------------------------------------------------------
| Applicant portal
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('portal')->group(function () {
    Route::get('/', [PortalController::class, 'dashboard'])->name('portal');
    Route::get('/applications/{application}', [PortalController::class, 'show']);
    Route::post('/applications/{application}/documents', [PortalController::class, 'upload']);
    Route::post('/applications/{application}/messages', [PortalController::class, 'message']);
    Route::get('/profile', [PortalController::class, 'profile']);
    Route::post('/profile', [PortalController::class, 'updateProfile']);
    Route::post('/my-documents', [PortalController::class, 'storeDocument']);
    Route::get('/my-documents/{document}', [PortalController::class, 'showDocument']);
    Route::delete('/my-documents/{document}', [PortalController::class, 'destroyDocument']);
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', Admin\DashboardController::class);

    Route::get('/applications', [Admin\ApplicationController::class, 'index']);
    Route::get('/applications/export', [Admin\ApplicationController::class, 'export']);
    Route::get('/applications/{application}', [Admin\ApplicationController::class, 'show']);
    Route::post('/applications/{application}/status', [Admin\ApplicationController::class, 'status']);
    Route::post('/applications/{application}/details', [Admin\ApplicationController::class, 'details']);
    Route::post('/applications/{application}/messages', [Admin\ApplicationController::class, 'message']);
    Route::delete('/applications/{application}', [Admin\ApplicationController::class, 'destroy']);
    Route::post('/documents/{document}/review', [Admin\ApplicationController::class, 'document']);

    Route::get('/legacy', [Admin\LegacyController::class, 'index']);

    Route::get('/media', [Admin\MediaController::class, 'index']);
    Route::post('/media', [Admin\MediaController::class, 'store']);
    Route::post('/media/upload', [Admin\MediaController::class, 'upload']);
    Route::get('/media/images', [Admin\MediaController::class, 'images']);
    Route::get('/subscribers/export', [Admin\SubscriberExportController::class, '__invoke']);
    Route::delete('/media/{media}', [Admin\MediaController::class, 'destroy']);

    Route::middleware('super')->group(function () {
        Route::get('/settings', [Admin\SettingsController::class, 'index']);
        Route::post('/settings', [Admin\SettingsController::class, 'update']);
    });

    // Generic CRUD for everything in App\Admin\Registry
    Route::get('/{resource}', [Admin\ResourceController::class, 'index']);
    Route::get('/{resource}/create', [Admin\ResourceController::class, 'create']);
    Route::post('/{resource}', [Admin\ResourceController::class, 'store']);
    Route::get('/{resource}/{id}/edit', [Admin\ResourceController::class, 'edit'])->whereNumber('id');
    Route::post('/{resource}/{id}', [Admin\ResourceController::class, 'update'])->whereNumber('id'); // multipart-safe "PUT"
    Route::delete('/{resource}/{id}', [Admin\ResourceController::class, 'destroy'])->whereNumber('id');
});

// CMS pages (about-us, how-it-works, services, contact-us, ...) - must stay last
Route::get('/{path}', [SiteController::class, 'page'])->where('path', '.*');
