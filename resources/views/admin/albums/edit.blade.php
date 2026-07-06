@extends('layouts/admin')

@section('title', 'Edit Album')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">
        <i class="fa-solid fa-pen-to-square" style="color: var(--primary);"></i> {{ $album->title }}
    </h2>
    <p style="color: var(--text-muted); font-size: 14px;">Edit album details and manage images in one place.</p>
</div>

<!-- Album Details -->
<div class="card" style="margin-bottom: 25px;">
    <div class="card-header">
        <span class="card-title">Album Details</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.albums.update', $album->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="title" class="form-label">Album Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $album->title) }}" required>
                    @error('title')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="cover_image" class="form-label">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                    @if($album->cover_image)
                        <div style="margin-top: 8px;">
                            <img src="{{ $album->cover_url }}" alt="Cover" style="max-width: 120px; max-height: 70px; border-radius: 6px; object-fit: cover;">
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="2">{{ old('description', $album->description) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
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
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Multi Image Upload -->
<div class="card" style="margin-bottom: 25px;">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-cloud-arrow-up" style="color: var(--success);"></i> Upload Multiple Images</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.albums.upload-images', $album->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="form-group">
                <input type="file" name="images[]" id="imageInput" class="form-control" multiple accept="image/*" required>
                <small class="form-text">Hold Ctrl/Cmd to select multiple. Max 20 images, 5MB each.</small>
                @error('images')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div id="previewContainer" style="display: none; margin-top: 15px;">
                <label class="form-label">Preview & Titles</label>
                <div id="previewGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;"></div>
            </div>

            <div style="margin-top: 15px;">
                <button type="submit" class="btn btn-success" id="uploadBtn" disabled>
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Now
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Existing Images -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-images" style="color: var(--accent);"></i> 
            Album Images ({{ $album->images->count() }})
        </span>
    </div>
    <div class="card-body">
        @if($album->images->isEmpty())
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fa-solid fa-images" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                No images yet. Upload some above.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px;">
                @foreach($album->images as $image)
                    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
                        <div style="position: relative; padding-top: 75%; overflow: hidden;">
                            <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" 
                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                            <form action="{{ route('admin.albums.delete-image', $image->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this image?');"
                                  style="position: absolute; top: 6px; right: 6px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: rgba(239,68,68,0.9); border: none; color: #fff; width: 26px; height: 26px; border-radius: 50%; cursor: pointer; font-size: 11px;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            <span style="position: absolute; bottom: 6px; left: 6px; font-size: 10px; background: rgba(0,0,0,0.6); color: #fff; padding: 2px 6px; border-radius: 3px;">
                                #{{ $image->sort_order }}
                            </span>
                        </div>
                        <div style="padding: 8px;">
                            <form action="{{ route('admin.albums.update-image', $image->id) }}" method="POST" style="display: flex; gap: 4px;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="title" value="{{ $image->title }}" placeholder="Title" 
                                       style="flex: 1; padding: 4px 6px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff; min-width: 0;">
                                <input type="number" name="sort_order" value="{{ $image->sort_order }}" min="0" 
                                       style="width: 45px; padding: 4px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff;">
                                <button type="submit" style="padding: 4px 8px; font-size: 10px; background: var(--primary); border: none; border-radius: 4px; color: #fff; cursor: pointer;">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('imageInput');
    const container = document.getElementById('previewContainer');
    const grid = document.getElementById('previewGrid');
    const uploadBtn = document.getElementById('uploadBtn');

    input.addEventListener('change', function() {
        grid.innerHTML = '';
        const files = Array.from(this.files);

        if (files.length === 0) {
            container.style.display = 'none';
            uploadBtn.disabled = true;
            return;
        }

        container.style.display = 'block';
        uploadBtn.disabled = false;

        files.forEach(function(file, index) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.style.cssText = 'background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 6px; overflow: hidden;';
                div.innerHTML = `
                    <div style="position: relative; padding-top: 75%; overflow: hidden;">
                        <img src="${e.target.result}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 6px;">
                        <input type="text" name="titles[${index}]" placeholder="Title..." 
                               style="width: 100%; padding: 3px 6px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff; box-sizing: border-box;">
                    </div>
                `;
                grid.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });
});
</script>
@endsection
