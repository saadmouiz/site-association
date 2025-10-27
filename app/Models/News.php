<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'gallery_images',
        'video_url',
        'video_file',
        'author',
        'is_published',
        'published_at',
        'views_count',
        'meta_data'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'gallery_images' => 'array',
        'meta_data' => 'array',
        'views_count' => 'integer'
    ];

    protected $dates = [
        'published_at'
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
            if (empty($news->published_at) && $news->is_published) {
                $news->published_at = now();
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title') && empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
            if ($news->isDirty('is_published') && $news->is_published && empty($news->published_at)) {
                $news->published_at = now();
            }
        });
    }

    /**
     * Scope for published news.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope for latest news.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Scope for oldest news.
     */
    public function scopeOldest($query)
    {
        return $query->orderBy('published_at', 'asc');
    }

    /**
     * Get the images from meta_data.
     */
    public function getImagesAttribute()
    {
        return collect($this->meta_data['images'] ?? []);
    }

    /**
     * Get the videos from meta_data.
     */
    public function getVideosAttribute()
    {
        return collect($this->meta_data['videos'] ?? []);
    }

    /**
     * Get the tags from meta_data.
     */
    public function getTagsAttribute()
    {
        return collect($this->meta_data['tags'] ?? []);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        // Use ID for admin routes, slug for public routes
        return request()->is('admin/*') ? 'id' : 'slug';
    }

    /**
     * Get the URL for the news article.
     */
    public function getUrlAttribute()
    {
        return route('news.show', $this->slug);
    }

    /**
     * Get formatted published date.
     */
    public function getFormattedDateAttribute()
    {
        return $this->published_at ? $this->published_at->format('d F Y') : null;
    }

    /**
     * Get reading time in minutes.
     */
    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return ceil($wordCount / 200); // Average reading speed: 200 words per minute
    }

    /**
     * Get excerpt or truncated content.
     */
    public function getExcerptOrContentAttribute()
    {
        return $this->excerpt ?: Str::limit(strip_tags($this->content), 150);
    }
}
