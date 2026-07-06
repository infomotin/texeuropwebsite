<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Traits\HandlesDynamicFields;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    use HandlesDynamicFields;

    /**
     * Display a listing of pages.
     */
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show form to create a new page.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a new page in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug|max:255',
            'status' => 'required|in:draft,published',
            'content_layout' => 'nullable|string', // JSON string from page builder
        ]);

        $this->validateDynamicFields($request, 'pages');

        $data = $request->only(['title', 'status']);
        $data['slug'] = Str::slug($request->slug);
        
        // Parse content layout JSON
        $data['content_layout'] = json_decode($request->content_layout, true) ?: [];

        // Handle dynamic fields
        $data['custom_fields'] = $this->processDynamicFields($request, 'pages');

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    /**
     * Show the form for editing the page.
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the page.
     */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|unique:pages,slug,{$page->id}|max:255",
            'status' => 'required|in:draft,published',
            'content_layout' => 'nullable|string',
        ]);

        $this->validateDynamicFields($request, 'pages');

        $data = $request->only(['title', 'status']);
        $data['slug'] = Str::slug($request->slug);
        
        // Parse content layout JSON
        $data['content_layout'] = json_decode($request->content_layout, true) ?: [];

        // Handle dynamic fields
        $data['custom_fields'] = $this->processDynamicFields($request, 'pages', $page->custom_fields);

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the page.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page deleted successfully.');
    }

    /**
     * Real-time file upload endpoint for Page Builder elements.
     */
    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
        ]);

        if ($request->hasFile('file')) {
            $path = optimizeUploadedImage($request->file('file'), 'uploads/page_builder');
            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded.'
        ], 400);
    }
}
