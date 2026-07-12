@extends('layouts.admin')

@section('title', $config['title'] ?? 'DPP Entities')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">
            <i class="fa-solid fa-database" style="color: var(--primary);"></i> {{ $config['title'] ?? 'DPP Entities' }}
        </h2>
        <p style="color: var(--text-muted); font-size: 14px;">
            Manage {{ strtolower($config['singular'] ?? 'items') }} for the DPP system.
        </p>
    </div>
    <a href="{{ route('admin.dpp-crud.create', $entity) }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add New {{ $config['singular'] ?? 'Item' }}
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All {{ $config['title'] ?? 'Items' }}</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        @foreach($config['columns'] as $col)
                            <th>{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                        @endforeach
                        <th style="width: 150px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        @foreach($config['columns'] as $col)
                            <td>
                                @php
                                    $val = $record->$col;
                                    if ($col === 'category_id' && method_exists($record, 'category')) {
                                        $val = $record->category->name ?? '—';
                                    }
                                @endphp
                                {{ $val ?? '—' }}
                            </td>
                        @endforeach
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                <a href="{{ route('admin.dpp-crud.edit', [$entity, $record->id]) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.dpp-crud.destroy', [$entity, $record->id]) }}" method="POST" onsubmit="return confirm('Delete this {{ strtolower($config['singular']) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ count($config['columns']) + 1 }}" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            No {{ strtolower($config['singular'] ?? 'items') }} found. <a href="{{ route('admin.dpp-crud.create', $entity) }}" style="color: var(--primary);">Create the first one</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 20px; border-top: 1px solid var(--border-color);">
            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection