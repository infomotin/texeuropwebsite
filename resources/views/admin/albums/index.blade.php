@extends('layouts/admin')

@section('title', 'Image Albums')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Image Albums</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Manage photo galleries with multiple images per album category.</p>
    </div>
    @if(Auth::user()->hasPermission('create-image_galleries'))
        <a href="{{ route('admin.albums.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create Album
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Albums ({{ $albums->count() }})</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Cover</th>
                        <th>Album Title</th>
                        <th>Slug</th>
                        <th>Images</th>
                        <th>Status</th>
                        <th style="width: 220px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($albums as $album)
                    <tr>
                        <td>{{ $album->sort_order }}</td>
                        <td>
                            @if($album->cover_image)
                                <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" style="width: 50px; height: 50px; border-radius: 6px; object-fit: cover;">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: 6px; background: var(--border-color); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-image" style="color: var(--text-muted);"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="color: #fff;">{{ $album->title }}</strong>
                            @if($album->description)
                                <div style="font-size: 11px; color: var(--text-muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $album->description }}</div>
                            @endif
                        </td>
                        <td><code style="font-size: 11px;">{{ $album->slug }}</code></td>
                        <td>
                            <span class="badge badge-info" style="font-size: 11px;">{{ $album->images_count }} image(s)</span>
                        </td>
                        <td>
                            @if($album->status === 'active')
                                <span class="badge badge-success" style="font-size: 10px;">Active</span>
                            @else
                                <span class="badge badge-warning" style="font-size: 10px;">Inactive</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 6px; flex-wrap: wrap;">
                                <a href="{{ route('admin.albums.images', $album->id) }}" class="btn btn-info btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                    <i class="fa-solid fa-images"></i> Images
                                </a>
                                @if(Auth::user()->hasPermission('edit-image_galleries'))
                                    <a href="{{ route('admin.albums.edit', $album->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                @endif
                                @if(Auth::user()->hasPermission('delete-image_galleries'))
                                    <form action="{{ route('admin.albums.destroy', $album->id) }}" method="POST" onsubmit="return confirm('Delete this album and all its images?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <i class="fa-solid fa-images" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                            No albums created yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
