<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarouselImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarouselAdminController extends Controller
{
    /**
     * Display a listing of the carousel images.
     */
    public function index()
    {
        $carouselImages = CarouselImage::orderBy('sort_order')->get();
        return view('admin.carousel.index', compact('carouselImages'));
    }

    /**
     * Show the form for creating a new carousel image.
     */
    public function create()
    {
        return view('admin.carousel.create');
    }

    /**
     * Store a newly created carousel image in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'alt_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        // Handle image upload
        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('carousel', 'public');
        }

        // Set default sort order if not provided
        if (empty($validated['sort_order'])) {
            $validated['sort_order'] = CarouselImage::max('sort_order') + 1;
        }

        CarouselImage::create($validated);

        return redirect()->route('admin.carousel.index')
            ->with('success', 'Image ajoutée au carousel avec succès.');
    }

    /**
     * Display the specified carousel image.
     */
    public function show(CarouselImage $carouselImage)
    {
        return view('admin.carousel.show', compact('carouselImage'));
    }

    /**
     * Show the form for editing the specified carousel image.
     */
    public function edit(CarouselImage $carouselImage)
    {
        return view('admin.carousel.edit', compact('carouselImage'));
    }

    /**
     * Update the specified carousel image in storage.
     */
    public function update(Request $request, CarouselImage $carouselImage)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'alt_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:1',
            'remove_image' => 'boolean',
        ]);

        // Handle image removal
        if ($validated['remove_image'] ?? false) {
            if ($carouselImage->image_path) {
                Storage::disk('public')->delete($carouselImage->image_path);
                $validated['image_path'] = null;
            }
        }

        // Handle new image upload
        if ($request->hasFile('image_path')) {
            // Delete old image
            if ($carouselImage->image_path) {
                Storage::disk('public')->delete($carouselImage->image_path);
            }
            $validated['image_path'] = $request->file('image_path')->store('carousel', 'public');
        }

        $carouselImage->update($validated);

        return redirect()->route('admin.carousel.index')
            ->with('success', 'Image du carousel mise à jour avec succès.');
    }

    /**
     * Remove the specified carousel image from storage.
     */
    public function destroy(CarouselImage $carouselImage)
    {
        // Delete associated image
        if ($carouselImage->image_path) {
            Storage::disk('public')->delete($carouselImage->image_path);
        }

        $carouselImage->delete();

        return redirect()->route('admin.carousel.index')
            ->with('success', 'Image supprimée du carousel avec succès.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(CarouselImage $carouselImage)
    {
        $carouselImage->update([
            'is_active' => !$carouselImage->is_active,
        ]);

        $status = $carouselImage->is_active ? 'activée' : 'désactivée';
        
        return redirect()->back()
            ->with('success', "Image {$status} avec succès.");
    }

    /**
     * Reorder carousel images.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:carousel_images,id',
            'order.*.sort_order' => 'required|integer|min:1',
        ]);

        foreach ($request->order as $item) {
            CarouselImage::where('id', $item['id'])
                ->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}