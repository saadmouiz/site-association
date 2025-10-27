<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsAdminController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index()
    {
        $news = News::latest()->paginate(15);
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new news.
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created news in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url',
            'video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,webm|max:40960',
            'author' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ], [
            'gallery_images.*.max' => 'Chaque image ne doit pas dépasser 2MB.',
            'gallery_images.*.mimes' => 'Les images doivent être au format JPG, PNG, GIF ou WebP.',
            'video_file.max' => 'La vidéo ne doit pas dépasser 10MB.',
            'video_file.mimes' => 'La vidéo doit être au format MP4, AVI, MOV, WMV ou WebM.',
            'video_url.url' => 'L\'URL de la vidéo doit être valide.',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);
        
        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $galleryImages = [];
            $maxImages = config('upload.max_gallery_images', 10);
            
            if (count($request->file('gallery_images')) > $maxImages) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['gallery_images' => "Vous ne pouvez pas uploader plus de {$maxImages} images à la fois."]);
            }
            
            foreach ($request->file('gallery_images') as $image) {
                $galleryImages[] = $image->store('news/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryImages;
        }

        // Handle video file upload
        if ($request->hasFile('video_file')) {
            $validated['video_file'] = $request->file('video_file')->store('news/videos', 'public');
        }

        // Set published_at if publishing
        if (($validated['is_published'] ?? false) && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        News::create($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'Actualité créée avec succès.');
    }

    /**
     * Display the specified news.
     */
    public function show(News $news)
    {
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified news.
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * Update the specified news in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url',
            'video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,webm|max:10240',
            'author' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'remove_gallery_images' => 'nullable|array',
            'remove_gallery_images.*' => 'string',
            'remove_video_file' => 'boolean',
        ], [
            'gallery_images.*.max' => 'Chaque image ne doit pas dépasser 2MB.',
            'gallery_images.*.mimes' => 'Les images doivent être au format JPG, PNG, GIF ou WebP.',
            'video_file.max' => 'La vidéo ne doit pas dépasser 10MB.',
            'video_file.mimes' => 'La vidéo doit être au format MP4, AVI, MOV, WMV ou WebM.',
            'video_url.url' => 'L\'URL de la vidéo doit être valide.',
        ]);

        // Update slug if title changed
        if ($news->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery_images')) {
            $existingImages = $news->gallery_images ?? [];
            $newImages = [];
            $maxImages = config('upload.max_gallery_images', 10);
            
            if (count($request->file('gallery_images')) + count($existingImages) > $maxImages) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['gallery_images' => "Vous ne pouvez pas avoir plus de {$maxImages} images au total."]);
            }
            
            foreach ($request->file('gallery_images') as $image) {
                $newImages[] = $image->store('news/gallery', 'public');
            }
            $validated['gallery_images'] = array_merge($existingImages, $newImages);
        }

        // Handle video file upload
        if ($request->hasFile('video_file')) {
            // Delete old video
            if ($news->video_file) {
                Storage::disk('public')->delete($news->video_file);
            }
            $validated['video_file'] = $request->file('video_file')->store('news/videos', 'public');
        }

        // Handle gallery images removal
        if ($request->has('remove_gallery_images')) {
            $existingImages = $news->gallery_images ?? [];
            $imagesToRemove = $request->input('remove_gallery_images', []);
            
            // Delete files from storage
            foreach ($imagesToRemove as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            
            // Remove from array
            $validated['gallery_images'] = array_diff($existingImages, $imagesToRemove);
        }

        // Handle video file removal
        if ($validated['remove_video_file'] ?? false) {
            if ($news->video_file) {
                Storage::disk('public')->delete($news->video_file);
                $validated['video_file'] = null;
            }
        }

        // Set published_at if publishing for first time
        if (($validated['is_published'] ?? false) && !$news->published_at && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'Actualité mise à jour avec succès.');
    }

    /**
     * Remove the specified news from storage.
     */
    public function destroy(News $news)
    {
        // Delete associated featured image
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        // Delete gallery images
        if ($news->gallery_images) {
            foreach ($news->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Delete video file
        if ($news->video_file) {
            Storage::disk('public')->delete($news->video_file);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Actualité supprimée avec succès.');
    }

    /**
     * Toggle publication status.
     */
    public function togglePublish(News $news)
    {
        $news->update([
            'is_published' => !$news->is_published,
            'published_at' => !$news->is_published ? null : ($news->published_at ?? now()),
        ]);

        $status = $news->is_published ? 'publiée' : 'dépubliée';
        
        return redirect()->back()
            ->with('success', "Actualité {$status} avec succès.");
    }
}
