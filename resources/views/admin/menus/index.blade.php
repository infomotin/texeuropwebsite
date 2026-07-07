@extends('layouts/admin')

@section('title', 'Manage Menus')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Navigation Menus</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Create and organize your site's header, footer, or sidebar navigation menus.</p>
    </div>
    @if(Auth::user()->hasPermission('create-menus'))
        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create Navigation Menu
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Navigation Menus</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($menus->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No menus built yet. Click "Create Navigation Menu" to start.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Menu Name</th>
                            <th>Slug (Key)</th>
                            <th>Target Theme Location</th>
                            <th>Direct Embed Tag</th>
                            <th>Created At</th>
                            <th style="width: 150px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                        <tr>
                            <td><strong>{{ $menu->name }}</strong></td>
                            <td><code>{{ $menu->slug }}</code></td>
                            <td>
                                <span class="badge badge-info">{{ $menu->location ?: 'unassigned' }}</span>
                            </td>
                            <td>
                                <code style="color: var(--primary);">Menu::where('slug', '{{ $menu->slug }}')->first()</code>
                            </td>
                            <td>{{ $menu->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    @if(Auth::user()->hasPermission('edit-menus'))
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    @if(Auth::user()->hasPermission('delete-menus'))
                                        <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu?');">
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
                <x-admin-pagination :paginator="$menus" />
            </div>
        @endif
    </div>
</div>
@endsection
