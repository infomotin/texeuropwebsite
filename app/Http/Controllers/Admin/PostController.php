<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Traits\HandlesDynamicFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    use HandlesDynamicFields;

    /**
     * Display a listing of posts.
     */
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show form to create a new post.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store new post.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,published',
        ]);

        $this->validateDynamicFields($request, 'posts');

        $data = $request->only(['title', 'content', 'status']);
        $data['slug'] = Str::slug($request->slug);

        if ($request->hasFile('image')) {
            $data['image'] = optimizeUploadedImage($request->file('image'), 'uploads/posts');
        }

        $data['custom_fields'] = $this->processDynamicFields($request, 'posts');

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    /**
     * Show form to edit post.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update post.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => "required|string|unique:posts,slug,{$post->id}|max:255",
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'status' => 'required|in:draft,published',
        ]);

        $this->validateDynamicFields($request, 'posts');

        $data = $request->only(['title', 'content', 'status']);
        $data['slug'] = Str::slug($request->slug);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = optimizeUploadedImage($request->file('image'), 'uploads/posts');
        }

        $data['custom_fields'] = $this->processDynamicFields($request, 'posts', $post->custom_fields);

        $post->update($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    /**
     * Delete post.
     */
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}
