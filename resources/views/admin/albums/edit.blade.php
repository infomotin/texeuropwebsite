@extends('layouts/admin')

@section('title', 'Edit Album')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Album: {{ $album->title }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Update album details. <a href="{{ route('admin.albums.images', $album->id) }}" style="color: var(--accent);">Manage images →</a></p>
</div>

<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Album Details</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.albums.update', $album->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title" class="form-label">Album Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $album->title) }}" required autofocus>
                @error('title')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $album->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="cover_image" class="form-label">Cover Image</label>
                @if($album->cover_image)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $album->cover_url }}" alt="Cover" style="max-width: 200px; max-height: 120px; border-radius: 6px; object-fit: cover;">
                    </div>
                @endif
                <input type="file" id="cover_image" name="cover_image" class="form-control" accept="image/*">
                <small class="form-text">Leave empty to keep current cover.</small>
                @error('cover_image')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="active" {{ old('status', $album->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $album->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $album->sort_order) }}" min="0">
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px;">
                <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Update Album
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
