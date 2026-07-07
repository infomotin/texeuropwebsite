@extends('layouts/admin')

@section('title', 'Table: ' . $tableName)

@section('styles')
<style>
.inline-edit-input{background:var(--bg-dark);border:1px solid var(--primary);color:#fff;padding:4px 8px;border-radius:4px;font-size:12px;width:100%;min-width:80px}
.inline-edit-input:focus{outline:none;box-shadow:0 0 0 2px rgba(26,86,50,.3)}
.cell-value{cursor:pointer;padding:4px 8px;border-radius:4px;min-height:28px;display:flex;align-items:center;font-size:12px}
.cell-value:hover{background:rgba(255,255,255,.05)}
.row-actions{display:flex;gap:4px;opacity:0;transition:opacity .2s}
tr:hover .row-actions{opacity:1}
.insert-row{background:rgba(36,202,161,.05);border:1px dashed var(--success)}
</style>
@endsection

@section('content')
<div style="margin-bottom:20px;display:flex;justify-content:space-between;align-items:center">
    <div>
        <a href="{{ route('admin.developer.index', ['tab' => 'database']) }}" style="color:var(--text-muted);font-size:12px;text-decoration:none"><i class="fa-solid fa-arrow-left"></i> Back to Developer</a>
        <h2 style="font-weight:600;color:#fff;margin-top:4px"><i class="fa-solid fa-table"></i> {{ $tableName }}</h2>
        <p style="color:var(--text-muted);font-size:12px">{{ number_format($total) }} rows &middot; {{ count($columns) }} columns &middot; Page {{ $page }} of {{ $totalPages }}</p>
    </div>
    <div style="display:flex;gap:8px">
        <button onclick="document.getElementById('insertModal').style.display='flex'" class="btn btn-success btn-sm"><i class="fa-solid fa-plus"></i> Insert Row</button>
        <a href="{{ route('admin.developer.optimize-table', ['table' => $tableName]) }}" onclick="return confirm('Optimize this table?')" style="text-decoration:none">
            <form action="{{ route('admin.developer.optimize-table') }}" method="POST" style="display:inline" onsubmit="return confirm('Optimize this table?')">
                @csrf
                <input type="hidden" name="table" value="{{ $tableName }}">
                <button class="btn btn-warning btn-sm"><i class="fa-solid fa-broom"></i> Optimize</button>
            </form>
        </a>
    </div>
</div>

<!-- Table selector -->
<div style="margin-bottom:16px;display:flex;gap:8px;flex-wrap:wrap">
    @foreach($validTables as $t)
        <a href="{{ route('admin.developer.show-table', $t) }}" style="padding:4px 10px;border-radius:4px;font-size:11px;text-decoration:none;{{ $t === $tableName ? 'background:var(--primary);color:#fff' : 'background:var(--bg-card);color:var(--text-muted);border:1px solid var(--border-color)' }}">{{ $t }}</a>
    @endforeach
</div>

<!-- Data Table -->
<div style="overflow-x:auto;border:1px solid var(--border-color);border-radius:8px">
    <table class="admin-table" style="margin:0">
        <thead>
            <tr>
                <th style="width:50px">#</th>
                @foreach($columns as $col)
                    <th>{{ $col }}</th>
                @endforeach
                <th style="width:80px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
            <tr id="row-{{ $row->{$primaryKey} ?? $loop->index }}">
                <td style="font-size:11px;color:var(--text-muted)">{{ ($page - 1) * $perPage + $loop->iteration }}</td>
                @foreach($columns as $col)
                    <td>
                        <div class="cell-value" onclick="makeEditable(this, '{{ $tableName }}', '{{ $row->{$primaryKey} ?? '' }}', '{{ $col }}', '{{ addslashes($row->$col ?? '') }}')">
                            {{ Str::limit($row->$col ?? 'NULL', 50) }}
                        </div>
                    </td>
                @endforeach
                <td>
                    <div class="row-actions">
                        @if($primaryKey && $row->{$primaryKey})
                        <form action="{{ route('admin.developer.delete-row', [$tableName, $row->{$primaryKey}]) }}" method="POST" onsubmit="return confirm('Delete this row?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px"><i class="fa-solid fa-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="{{ count($columns) + 2 }}" style="text-align:center;color:var(--text-muted);padding:30px">No data in this table.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if($totalPages > 1)
<div style="display:flex;justify-content:center;gap:6px;margin-top:20px">
    @if($page > 1)
        <a href="{{ route('admin.developer.show-table', ['tableName' => $tableName, 'page' => $page - 1]) }}" class="btn btn-sm" style="background:var(--bg-card);color:#fff;border:1px solid var(--border-color)"><i class="fa-solid fa-chevron-left"></i></a>
    @endif
    @for($i = max(1, $page - 3); $i <= min($totalPages, $page + 3); $i++)
        <a href="{{ route('admin.developer.show-table', ['tableName' => $tableName, 'page' => $i]) }}" class="btn btn-sm {{ $i === $page ? 'btn-primary' : '' }}" style="{{ $i !== $page ? 'background:var(--bg-card);color:#fff;border:1px solid var(--border-color)' : '' }}">{{ $i }}</a>
    @endfor
    @if($page < $totalPages)
        <a href="{{ route('admin.developer.show-table', ['tableName' => $tableName, 'page' => $page + 1]) }}" class="btn btn-sm" style="background:var(--bg-card);color:#fff;border:1px solid var(--border-color)"><i class="fa-solid fa-chevron-right"></i></a>
    @endif
</div>
@endif

<!-- Insert Modal -->
<div id="insertModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9999;align-items:center;justify-content:center">
    <div style="background:var(--bg-dark);border:1px solid var(--border-color);border-radius:12px;padding:24px;max-width:600px;width:90%;max-height:80vh;overflow-y:auto">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="color:#fff;font-size:16px"><i class="fa-solid fa-plus-circle"></i> Insert Row into {{ $tableName }}</h3>
            <button onclick="document.getElementById('insertModal').style.display='none'" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer">&times;</button>
        </div>
        <form action="{{ route('admin.developer.insert-row', $tableName) }}" method="POST">
            @csrf
            @foreach($columns as $col)
                @if($col === 'created_at' || $col === 'updated_at' || $col === $primaryKey)
                    <input type="hidden" name="{{ $col }}" value="">
                @else
                <div style="margin-bottom:12px">
                    <label style="display:block;font-size:12px;color:var(--text-muted);margin-bottom:4px">{{ $col }}</label>
                    <input type="text" name="{{ $col }}" class="form-control" style="width:100%;padding:8px;background:var(--bg-card);border:1px solid var(--border-color);color:#fff;border-radius:6px;font-size:12px" placeholder="NULL">
                </div>
                @endif
            @endforeach
            <div style="display:flex;gap:8px;margin-top:16px">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Insert</button>
                <button type="button" onclick="document.getElementById('insertModal').style.display='none'" class="btn" style="background:var(--bg-card);color:#fff;border:1px solid var(--border-color)">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function makeEditable(el, table, id, column, currentValue) {
    if (el.querySelector('input')) return;
    
    const original = el.innerHTML;
    el.innerHTML = `<form action="${window.location.origin}/admin/table/${table}/update/${id}" method="POST" style="display:flex;gap:4px;align-items:center">
        @csrf
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="text" name="${column}" value="${currentValue}" class="inline-edit-input" autofocus>
        <button type="submit" style="background:var(--success);border:none;color:#fff;padding:4px 8px;border-radius:4px;cursor:pointer;font-size:11px"><i class="fa-solid fa-check"></i></button>
        <button type="button" onclick="this.closest('td').querySelector('.cell-value').innerHTML='${original.replace(/'/g, "\\'")}'" style="background:var(--danger);border:none;color:#fff;padding:4px 8px;border-radius:4px;cursor:pointer;font-size:11px"><i class="fa-solid fa-times"></i></button>
    </form>`;
    
    el.querySelector('input').focus();
    el.querySelector('input').select();
}
</script>
@endsection
