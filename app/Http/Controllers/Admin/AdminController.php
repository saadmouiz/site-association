<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\CarouselImage;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Statistics for dashboard
        $stats = [
            'total_news' => News::count(),
            'published_news' => News::where('is_published', true)->count(),
            'total_carousel_images' => CarouselImage::count(),
            'active_carousel_images' => CarouselImage::where('is_active', true)->count(),
            'total_users' => User::count(),
            'recent_news' => News::latest()->take(5)->get(),
            'recent_carousel' => CarouselImage::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
