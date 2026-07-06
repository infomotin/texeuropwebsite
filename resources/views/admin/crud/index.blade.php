@extends('layouts/admin')

@section('title', $config['title'])

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">{{ $config['title'] }}</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Administrate entries and manage dynamic settings for this module.</p>
    </div>
    <!-- Gated Create Button -->
    @if(Auth::user()->hasPermission("create-{$module}") && $module !== 'contact_submissions')
        <a href="{{ route('admin.crud.create', $module) }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create {{ $config['singular'] }}
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Records ({{ $records->total() }} total)</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($records->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No records found. Click create to add one.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            @foreach($config['columns'] as $col)
                                <th>{{ str_replace('_', ' ', $col) }}</th>
                            @endforeach
                            <th style="width: 150px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                        <tr>
                            @foreach($config['columns'] as $col)
                                <td>
                                    @php
                                        $val = $record->$col;
                                    @endphp

                                    @if(is_array($val))
                                        <!-- Render JSON / array properties -->
                                        @foreach($val as $k => $v)
                                            <div style="font-size: 12px; margin-bottom: 3px;">
                                                <strong style="color: var(--text-muted);">{{ ucfirst($k) }}:</strong>
                                                <span>{{ Str::limit($v, 40) }}</span>
                                            </div>
                                        @endforeach
                                    @elseif(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $val) || in_array($col, ['image', 'image_path', 'thumbnail_path']))
                                        <!-- Render Images -->
                                        @if($val)
                                            @if(Str::startsWith($val, 'http'))
                                                <img src="{{ $val }}" style="max-height: 40px; border-radius: 4px;">
                                            @else
                                                <img src="{{ asset('storage/' . $val) }}" style="max-height: 40px; border-radius: 4px;">
                                            @endif
                                        @else
                                            <span style="color: var(--text-muted); font-size: 12px;">No Image</span>
                                        @endif
                                    @elseif($col === 'created_at' || $col === 'updated_at' || $col === 'deadline')
                                        <!-- Format dates -->
                                        {{ $val ? \Carbon\Carbon::parse($val)->format('M d, Y') : 'N/A' }}
                                    @elseif($col === 'status')
                                        <!-- Render Status badge -->
                                        <span class="badge {{ in_array($val, ['active', 'published', 'subscribed', 'read', 'replied']) ? 'badge-success' : 'badge-danger' }}">
                                            {{ $val }}
                                        </span>
                                    @else
                                        <!-- Plain text -->
                                        {{ Str::limit(strip_tags($val), 60) }}
                                    @endif
                                </td>
                            @endforeach
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    @if(Auth::user()->hasPermission("edit-{$module}"))
                                        <a href="{{ route('admin.crud.edit', [$module, $record->id]) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    @if(Auth::user()->hasPermission("delete-{$module}"))
                                        <form action="{{ route('admin.crud.destroy', [$module, $record->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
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
            
            <div class="pagination-wrapper">
                <div class="pagination-info">Showing {{ $records->firstItem() }} to {{ $records->lastItem() }} of {{ $records->total() }} records</div>
                {{ $records->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
