<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsAdminController;
use App\Http\Controllers\Admin\CarouselAdminController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here are all the admin routes for managing the website content.
| These routes are protected by authentication middleware.
|
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // News Management
    Route::resource('news', NewsAdminController::class);
    Route::post('news/{news}/toggle-publish', [NewsAdminController::class, 'togglePublish'])->name('news.toggle-publish');
    
    // Carousel Management  
    Route::resource('carousel', CarouselAdminController::class);
    Route::post('carousel/{carousel}/toggle-active', [CarouselAdminController::class, 'toggleActive'])->name('carousel.toggle-active');
    Route::post('carousel/reorder', [CarouselAdminController::class, 'reorder'])->name('carousel.reorder');
    
    // Settings
    Route::get('settings', function() {
        return view('admin.settings');
    })->name('settings');
    
    // File Manager
    Route::get('files', function() {
        $files = \Illuminate\Support\Facades\Storage::disk('public')->allFiles();
        return view('admin.files', compact('files'));
    })->name('files');
    
    // Users Management
    Route::prefix('users')->name('users.')->group(function() {
        Route::get('/', function() {
            $users = \App\Models\User::latest()->paginate(15);
            return view('admin.users.index', compact('users'));
        })->name('index');
        
        Route::get('create', function() {
            return view('admin.users.create');
        })->name('create');
        
        Route::post('/', function(\Illuminate\Http\Request $request) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);
            
            $validated['password'] = bcrypt($validated['password']);
            \App\Models\User::create($validated);
            
            return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
        })->name('store');
        
        Route::delete('{user}', function(\App\Models\User $user) {
            if ($user->id === auth()->id()) {
                return redirect()->back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            }
            
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
        })->name('destroy');
    });
    
    // Statistics API
    Route::get('api/stats', function() {
        return response()->json([
            'news' => [
                'total' => \App\Models\News::count(),
                'published' => \App\Models\News::where('is_published', true)->count(),
                'draft' => \App\Models\News::where('is_published', false)->count(),
            ],
            'carousel' => [
                'total' => \App\Models\CarouselImage::count(),
                'active' => \App\Models\CarouselImage::where('is_active', true)->count(),
            ],
            'users' => [
                'total' => \App\Models\User::count(),
            ]
        ]);
    })->name('api.stats');
    
    // Quick actions
    Route::post('quick/news/{news}/publish', function(\App\Models\News $news) {
        $news->update([
            'is_published' => true,
            'published_at' => $news->published_at ?? now()
        ]);
        
        return response()->json(['success' => true, 'message' => 'Actualité publiée']);
    })->name('quick.news.publish');
    
    Route::post('quick/news/{news}/unpublish', function(\App\Models\News $news) {
        $news->update(['is_published' => false]);
        
        return response()->json(['success' => true, 'message' => 'Actualité dépubliée']);
    })->name('quick.news.unpublish');
});
