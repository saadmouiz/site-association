<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index(Request $request)
    {
        $query = News::published();
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('content', 'like', '%' . $searchTerm . '%')
                  ->orWhere('excerpt', 'like', '%' . $searchTerm . '%');
            });
        }
        
        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title':
                $query->orderBy('title');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }
        
        $news = $query->paginate(9);
        
        return view('news.index', compact('news'));
    }
    
    /**
     * Display the specified news article.
     */
    public function show($slug)
    {
        $news = News::published()
            ->where('slug', $slug)
            ->firstOrFail();
            
        // Increment view count
        $news->increment('views_count');
        
        // Get related news (same category or random)
        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();
            
        return view('news.show', compact('news', 'relatedNews'));
    }
}






