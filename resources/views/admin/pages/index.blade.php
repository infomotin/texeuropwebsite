@extends('layouts/admin')

@section('title', 'Manage Pages')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Dynamic Pages</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Build and manage customizable pages using the drag-and-drop page builder.</p>
    </div>
    @if(Auth::user()->hasPermission('create-pages'))
        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create New Page
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Pages</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($pages->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No pages created yet. Click "Create New Page" to start.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Layout Blocks</th>
                            <th>Created At</th>
                            <th style="width: 150px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                        <tr>
                            <td>
                                <strong>{{ $page->title }}</strong>
                                @if($page->isBanned())
                                    <span class="badge badge-danger" style="margin-left: 5px;">BANNED</span>
                                @endif
                            </td>
                            <td><code>/{{ $page->slug }}</code></td>
                            <td>
                                <span class="badge {{ $page->status == 'published' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $page->status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-info" style="text-transform: none;">
                                    {{ count($page->content_layout ?: []) }} block(s)
                                </span>
                            </td>
                            <td>{{ $page->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    @if(Auth::user()->hasPermission('edit-pages'))
                                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;" title="Edit Layout">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    @if(Auth::user()->hasPermission('delete-pages'))
                                        <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this page?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;" title="Delete Page">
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
            
            <div class="pagination-wrapper">
                <div class="pagination-info">Showing {{ $pages->firstItem() }} to {{ $pages->lastItem() }} of {{ $pages->total() }} pages</div>
                {{ $pages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
