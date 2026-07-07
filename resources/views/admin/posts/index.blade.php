@extends('layouts/admin')

@section('title', 'Manage Posts')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Blog Posts</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Publish articles, announcements, and news updates on the website.</p>
    </div>
    @if(Auth::user()->hasPermission('create-posts'))
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Write Blog Post
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Posts</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($posts->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No blog posts written yet. Click "Write Blog Post" to start.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Cover</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width: 150px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" style="max-height: 40px; border-radius: 4px;">
                                @else
                                    <span style="color: var(--text-muted); font-size: 11px;">No cover</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $post->title }}</strong>
                                @if($post->isBanned())
                                    <span class="badge badge-danger" style="margin-left: 5px;">BANNED</span>
                                @endif
                            </td>
                            <td><code>/blog/{{ $post->slug }}</code></td>
                            <td>
                                <span class="badge {{ $post->status == 'published' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $post->status }}
                                </span>
                            </td>
                            <td>{{ $post->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    @if(Auth::user()->hasPermission('edit-posts'))
                                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    @if(Auth::user()->hasPermission('delete-posts'))
                                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                <x-admin-pagination :paginator="$posts" />
            </div>
        @endif
    </div>
</div>
@endsection
