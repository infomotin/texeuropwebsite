<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImageAlbum;
use App\Models\AlbumImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    /**
     * List all albums.
     */
    public function index()
    {
        $albums = ImageAlbum::withCount('images')->orderBy('sort_order')->latest()->get();
        return view('admin.albums.index', compact('albums'));
    }

    /**
     * Show create album form.
     */
    public function create()
    {
        return view('admin.albums.create');
    }

    /**
     * Store new album.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|max:5120',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['title', 'description', 'status', 'sort_order']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = optimizeUploadedImage($request->file('cover_image'), 'uploads/albums');
        }

        ImageAlbum::create($data);

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album created successfully.');
    }

    /**
     * Show edit album form.
     */
    public function edit(ImageAlbum $album)
    {
        $album->load('images');
        return view('admin.albums.edit', compact('album'));
    }

    /**
     * Update album details.
     */
    public function update(Request $request, ImageAlbum $album)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|max:5120',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only(['title', 'description', 'status', 'sort_order']);
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($album->cover_image && Storage::disk('public')->exists($album->cover_image)) {
                Storage::disk('public')->delete($album->cover_image);
            }
            $data['cover_image'] = optimizeUploadedImage($request->file('cover_image'), 'uploads/albums');
        }

        $album->update($data);

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album "' . $album->title . '" updated successfully.');
    }

    /**
     * Delete album and all its images.
     */
    public function destroy(ImageAlbum $album)
    {
        // Delete all album images from storage
        foreach ($album->images as $image) {
            if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        // Delete cover image
        if ($album->cover_image && Storage::disk('public')->exists($album->cover_image)) {
            Storage::disk('public')->delete($album->cover_image);
        }

        $album->delete();

        return redirect()->route('admin.albums.index')
            ->with('success', 'Album deleted successfully.');
    }

    /**
     * Show manage images page for an album.
     */
    public function images(ImageAlbum $album)
    {
        $album->load('images');
        return view('admin.albums.images', compact('album'));
    }

    /**
     * Upload multiple images to an album.
     */
    public function uploadImages(Request $request, ImageAlbum $album)
    {
        $request->validate([
            'images' => 'required|array|max:20',
            'images.*' => 'required|image|max:5120',
            'titles' => 'nullable|array',
            'titles.*' => 'nullable|string|max:255',
        ]);

        $files = $request->file('images');
        $titles = $request->input('titles', []);

        // Get current max sort order
        $maxOrder = $album->images()->max('sort_order') ?? 0;

        foreach ($files as $index => $file) {
            $path = optimizeUploadedImage($file, 'uploads/albums/' . $album->id);

            AlbumImage::create([
                'album_id' => $album->id,
                'image_path' => $path,
                'title' => $titles[$index] ?? null,
                'alt_text' => $titles[$index] ?? $album->title,
                'sort_order' => $maxOrder + $index + 1,
            ]);
        }

        return redirect()->route('admin.albums.images', $album->id)
            ->with('success', count($files) . ' image(s) uploaded successfully.');
    }

    /**
     * Delete a single image from an album.
     */
    public function deleteImage(AlbumImage $image)
    {
        $albumId = $image->album_id;

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return redirect()->route('admin.albums.images', $albumId)
            ->with('success', 'Image deleted successfully.');
    }

    /**
     * Update image details (title, alt_text, sort_order).
     */
    public function updateImage(Request $request, AlbumImage $image)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $image->update($request->only(['title', 'alt_text', 'sort_order']));

        return redirect()->route('admin.albums.images', $image->album_id)
            ->with('success', 'Image updated successfully.');
    }
}
