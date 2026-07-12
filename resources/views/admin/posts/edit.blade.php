@extends('layouts/admin')

@section('title', 'Edit Blog Post')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Post: {{ $post->title }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Modify your article content and configurations below.</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Post Details</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title" class="form-label">Post Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $post->title) }}" placeholder="Enter post heading" required autofocus>
                @error('title')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="slug" class="form-label">URL Slug</label>
                <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}" placeholder="e.g. sample-post-title" required>
                <small class="form-text">Accessible at: <code>site.com/blog/{slug}</code></small>
                @error('slug')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Post Content</label>
                <textarea id="content" name="content" class="form-control" rows="8" placeholder="Write article content (HTML or Plain Text)...">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Cover Image</label>
                @if($post->image)
                    <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 15px; background: var(--bg-card); padding: 8px; border-radius: 4px; border: 1px solid var(--border-color);">
                        <img src="{{ asset('storage/' . $post->image) }}" style="max-height: 80px; border-radius: 4px;">
                        <div style="font-size: 11px; color: var(--text-muted);">
                            Active cover image file path: <code>{{ $post->image }}</code>
                        </div>
                    </div>
                @endif
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <small class="form-text">Choose file to upload (Max 5MB, replaces existing cover image).</small>
                @error('image')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Publishing Status</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                </select>
                @error('status')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Inject Custom Dynamic Metadata Fields -->
            @include('admin.partials.dynamic_fields', ['module' => 'posts', 'model' => $post])

            <!-- Inject Translation Tabs Component -->
            @include('admin.partials.translations', ['module' => 'posts', 'model' => $post])

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        titleInput.addEventListener('input', function() {
            if (!slugInput.value || slugInput.dataset.edited !== 'true') {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
            }
        });

        slugInput.addEventListener('change', function() {
            slugInput.dataset.edited = 'true';
        });
    });
</script>
@endsection
