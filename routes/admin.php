<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationAdminController;
use App\Http\Controllers\Admin\PackageAdminController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\MediaAdminController;
use App\Http\Controllers\Admin\SeoAdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\HikingTourController;
use App\Http\Controllers\Admin\HikingPageSettingsController;
use App\Http\Controllers\Admin\EnquiryController;

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Destinations
    Route::get('destinations/search', [DestinationAdminController::class, 'search'])->name('destinations.search');
    Route::resource('destinations', DestinationAdminController::class);

    // Packages
    Route::get('packages/search', [PackageAdminController::class, 'search'])->name('packages.search');
    Route::resource('packages', PackageAdminController::class);

    // Posts / Blog
    Route::get('posts/search', [PostAdminController::class, 'search'])->name('posts.search');
    Route::resource('posts', PostAdminController::class);

    // Categories
    Route::resource('categories', CategoryAdminController::class);

    // Media Manager
    Route::resource('media', MediaAdminController::class)->only(['index', 'upload', 'destroy']);
    Route::post('media/upload', [MediaAdminController::class, 'upload'])->name('media.upload');

    // Hiking Tours
    Route::resource('hiking', HikingTourController::class);
    Route::post('hiking/{hiking}/toggle-active', [HikingTourController::class, 'toggleActive'])->name('hiking.toggleActive');
    Route::post('hiking/{hiking}/toggle-featured', [HikingTourController::class, 'toggleFeatured'])->name('hiking.toggleFeatured');

    // Enquiries
    Route::resource('enquiries', EnquiryController::class);
    Route::get('enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');

    // SEO Settings
    Route::resource('seo', SeoAdminController::class)->only(['index', 'update']);
});