@extends('layouts/admin')

@section('title', 'Manage Album Images')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">
            <i class="fa-solid fa-images" style="color: var(--primary);"></i> {{ $album->title }}
        </h2>
        <p style="color: var(--text-muted); font-size: 14px;">
            {{ $album->images->count() }} image(s) in this album.
            <a href="{{ route('admin.albums.edit', $album->id) }}" style="color: var(--accent);">Edit album details →</a>
        </p>
    </div>
    <a href="{{ route('admin.albums.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<!-- Upload Form -->
<div class="card" style="margin-bottom: 25px;">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-cloud-arrow-up" style="color: var(--success);"></i> Upload Multiple Images</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.albums.upload-images', $album->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <div class="form-group">
                <label class="form-label">Select Images (max 20 at once)</label>
                <input type="file" name="images[]" id="imageInput" class="form-control" multiple accept="image/*" required>
                <small class="form-text">Hold Ctrl/Cmd to select multiple files. Max 5MB each.</small>
                @error('images')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Preview area -->
            <div id="previewContainer" style="display: none; margin-top: 15px;">
                <label class="form-label">Preview & Titles</label>
                <div id="previewGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px;"></div>
            </div>

            <div style="margin-top: 15px;">
                <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Images
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Existing Images Grid -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Album Images ({{ $album->images->count() }})</span>
    </div>
    <div class="card-body">
        @if($album->images->isEmpty())
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fa-solid fa-images" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                No images in this album yet. Upload some above.
            </div>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                @foreach($album->images as $image)
                    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden;">
                        <div style="position: relative; padding-top: 75%; overflow: hidden;">
                            <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" 
                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                            <div style="position: absolute; top: 8px; right: 8px; display: flex; gap: 5px;">
                                <form action="{{ route('admin.albums.delete-image', $image->id) }}" method="POST" onsubmit="return confirm('Delete this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 8px; font-size: 10px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <div style="position: absolute; bottom: 8px; left: 8px;">
                                <span style="font-size: 10px; background: rgba(0,0,0,0.6); color: #fff; padding: 2px 6px; border-radius: 3px;">
                                    #{{ $image->sort_order }}
                                </span>
                            </div>
                        </div>
                        <div style="padding: 10px;">
                            <form action="{{ route('admin.albums.update-image', $image->id) }}" method="POST" style="display: flex; gap: 5px;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="title" value="{{ $image->title }}" placeholder="Title" 
                                       style="flex: 1; padding: 4px 8px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff;">
                                <input type="number" name="sort_order" value="{{ $image->sort_order }}" min="0" 
                                       style="width: 50px; padding: 4px 6px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff;">
                                <button type="submit" style="padding: 4px 8px; font-size: 11px; background: var(--primary); border: none; border-radius: 4px; color: #fff; cursor: pointer;">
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
                    <div style="padding: 8px;">
                        <input type="text" name="titles[${index}]" placeholder="Image title..." 
                               style="width: 100%; padding: 4px 8px; font-size: 11px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 4px; color: #fff; box-sizing: border-box;">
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
