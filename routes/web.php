<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// About Page
Route::get('/about', [HomeController::class, 'about'])->name('about');

// Contact Page
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Booking Page
Route::get('/booking', [HomeController::class, 'booking'])->name('booking');
Route::post('/booking', [HomeController::class, 'submitBooking'])->name('booking.submit');

// SEO Routes
Route::get('/sitemap.xml', function () {
    $destinations = \App\Models\Destination::active()->get();
    $packages = \App\Models\Package::active()->get();
    $posts = \App\Models\Post::published()->get();

    return response()->view('sitemap.xml', [
        'destinations' => $destinations,
        'packages' => $packages,
        'posts' => $posts,
    ])->header('Content-Type', 'text/xml');
});

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/destination-category/{slug}', [DestinationController::class, 'byCategory'])->name('destinations.category');

use App\Http\Controllers\HikingController;

// Packages
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/package-category/{slug}', [PackageController::class, 'byCategory'])->name('packages.category');

// Hiking Tours
Route::get('/hiking/{mountain}', [HikingController::class, 'index'])->name('hiking.index');
Route::get('/hiking/{mountain}/{slug}', [HikingController::class, 'show'])->name('hiking.show');

// Blog Posts
Route::get('/blog', [PostController::class, 'blogPage'])->name('blog.page');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');
Route::get('/blog-category/{slug}', [PostController::class, 'byCategory'])->name('blog.category');

// Pages
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');

// Admin Routes
// Public compatibility route for auth middleware (redirects to admin login)
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

require __DIR__ . '/admin.php';
