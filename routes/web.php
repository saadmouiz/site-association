<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Redirect authenticated users to admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// Static pages
Route::get('/qui-nous-sommes', [PageController::class, 'about'])->name('about');
Route::get('/ce-que-nous-faisons', [PageController::class, 'activities'])->name('activities');
Route::get('/nous-soutenir', [PageController::class, 'support'])->name('support');
Route::get('/faire-un-don', [PageController::class, 'donate'])->name('donate');
Route::get('/devenir-partenaire', [PageController::class, 'partner'])->name('partner');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Form submissions
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/benevole', [PageController::class, 'volunteerSubmit'])->name('volunteer.submit');
Route::post('/don', [PageController::class, 'donateSubmit'])->name('donate.submit');
Route::post('/partenariat', [PageController::class, 'partnerSubmit'])->name('partner.submit');

// News routes
Route::prefix('actualites')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{slug}', [NewsController::class, 'show'])->name('show');
});

// Admin routes (protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    
    // News management
    Route::resource('news', App\Http\Controllers\Admin\NewsAdminController::class)->parameters(['news' => 'news:id']);
    Route::post('news/{news:id}/toggle-publish', [App\Http\Controllers\Admin\NewsAdminController::class, 'togglePublish'])->name('news.toggle-publish');
    
    // Test routes with Quill editor
    Route::get('news/create-quill', function() {
        return view('admin.news.create-simple');
    })->name('news.create-quill');
    Route::get('news/{news:id}/edit-quill', function($id) {
        $news = \App\Models\News::findOrFail($id);
        return view('admin.news.edit-simple', compact('news'));
    })->name('news.edit-quill');
    
    // Carousel management
    Route::resource('carousel', App\Http\Controllers\Admin\CarouselAdminController::class)->parameters(['carousel' => 'carouselImage']);
    Route::post('carousel/{carouselImage}/toggle-active', [App\Http\Controllers\Admin\CarouselAdminController::class, 'toggleActive'])->name('carousel.toggle-active');
    Route::post('carousel/reorder', [App\Http\Controllers\Admin\CarouselAdminController::class, 'reorder'])->name('carousel.reorder');
    
    // Settings and configuration
    Route::get('settings', function() {
        return view('admin.settings');
    })->name('settings');
    
    // File manager
    Route::get('files', function() {
        return view('admin.files');
    })->name('files');
    
    // Users management
    Route::resource('users', App\Http\Controllers\Admin\UserAdminController::class);
});

// Authentication routes
require __DIR__.'/auth.php';
