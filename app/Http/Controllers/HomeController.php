<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\CarouselImage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Get latest news for the homepage
        $latestNews = News::published()
            ->latest()
            ->limit(6)
            ->get();
            
        // Get carousel images
        $carouselImages = CarouselImage::active()
            ->orderBy('sort_order')
            ->get();
            
        return view('home', compact('latestNews', 'carouselImages'));
    }
}
