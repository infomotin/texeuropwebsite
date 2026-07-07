@extends('layouts/admin')

@section('title', 'MySQL Server Status')

@section('styles')
<style>
.stat-card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:8px;padding:16px;text-align:center}
.stat-card .value{font-size:24px;font-weight:700;color:var(--primary)}
.stat-card .label{font-size:10px;color:var(--text-muted);margin-top:4px;text-transform:uppercase;letter-spacing:1px}
.query-row{padding:8px 12px;border-bottom:1px solid var(--border-color);font-size:12px;display:grid;grid-template-columns:50px 80px 80px 60px 100px 1fr 60px;gap:8px;align-items:center}
.query-row:hover{background:rgba(255,255,255,.02)}
.table-opt-row{display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-bottom:1px solid var(--border-color);font-size:12px}
.table-opt-row:hover{background:rgba(255,255,255,.02)}
.frag-bar{height:6px;border-radius:3px;background:var(--border-color);overflow:hidden;min-width:80px}
.frag-bar-fill{height:100%;border-radius:3px}
</style>
@endsection

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('admin.developer.index', ['tab' => 'database']) }}" style="color:var(--text-muted);font-size:12px;text-decoration:none"><i class="fa-solid fa-arrow-left"></i> Back to Developer</a>
    <h2 style="font-weight:600;color:#fff;margin-top:4px"><i class="fa-solid fa-server"></i> MySQL Server Status</h2>
</div>

<!-- Server Stats Cards -->
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:24px">
    <div class="stat-card">
        <div class="value">{{ number_format($mysqlStatus['uptime'] ?? 0) }}</div>
        <div class="label">Uptime (sec)</div>
    </div>
    <div class="stat-card">
        <div class="value">{{ $mysqlStatus['threads_connected'] ?? 0 }}</div>
        <div class="label">Connections</div>
    </div>
    <div class="stat-card">
        <div class="value" style="color:{{ ($mysqlStatus['threads_running'] ?? 0) > 10 ? 'var(--danger)' : 'var(--success)' }}">{{ $mysqlStatus['threads_running'] ?? 0 }}</div>
        <div class="label">Running Threads</div>
    </div>
    <div class="stat-card">
        <div class="value">{{ $mysqlStatus['queries_per_second'] ?? 0 }}</div>
        <div class="label">Queries/sec</div>
    </div>
    <div class="stat-card">
        <div class="value">{{ number_format($mysqlStatus['total_queries'] ?? 0) }}</div>
        <div class="label">Total Queries</div>
    </div>
    <div class="stat-card">
        <div class="value" style="color:{{ ($mysqlStatus['slow_queries'] ?? 0) > 100 ? 'var(--danger)' : '#fff' }}">{{ number_format($mysqlStatus['slow_queries'] ?? 0) }}</div>
        <div class="label">Slow Queries</div>
    </div>
</div>

<!-- Running Queries -->
<div class="card" style="margin-bottom:24px">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <span class="card-title"><i class="fa-solid fa-list-check"></i> Running Queries ({{ count($runningQueries) }})</span>
        <form action="{{ route('admin.developer.mysql-status') }}" method="GET" style="display:inline">
            <button class="btn btn-sm btn-primary"><i class="fa-solid fa-refresh"></i> Refresh</button>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        @if(count($runningQueries) > 0)
            <div class="query-row" style="background:var(--bg-dark);font-weight:600;color:var(--text-muted);font-size:11px;text-transform:uppercase">
                <span>ID</span><span>User</span><span>Host</span><span>DB</span><span>Time</span><span>Query</span><span>Action</span>
            </div>
            @foreach($runningQueries as $q)
            <div class="query-row">
                <span style="color:var(--text-muted)">{{ $q['id'] }}</span>
                <span>{{ $q['user'] }}</span>
                <span style="font-size:11px;color:var(--text-muted)">{{ $q['host'] }}</span>
                <span>{{ $q['db'] }}</span>
                <span style="color:{{ $q['time'] > 10 ? 'var(--danger)' : ($q['time'] > 5 ? 'var(--warning)' : 'var(--success)') }}">{{ $q['time'] }}s</span>
                <span style="font-family:monospace;font-size:11px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $q['info'] }}">{{ $q['info'] }}</span>
                <span>
                    @if($q['command'] !== 'Sleep' && $q['user'] !== 'system user')
                    <form action="{{ route('admin.developer.kill-query') }}" method="POST" style="display:inline" onsubmit="return confirm('Kill this query?')">
                        @csrf
                        <input type="hidden" name="process_id" value="{{ $q['id'] }}">
                        <button class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px"><i class="fa-solid fa-xmark"></i></button>
                    </form>
                    @endif
                </span>
            </div>
            @endforeach
        @else
            <p style="text-align:center;color:var(--text-muted);padding:20px;font-size:13px">No running queries.</p>
        @endif
    </div>
</div>

<!-- Table Optimization -->
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <span class="card-title"><i class="fa-solid fa-broom"></i> Table Optimization</span>
        <form action="{{ route('admin.developer.optimize-all') }}" method="POST" style="display:inline" onsubmit="return confirm('Optimize ALL tables?')">
            @csrf
            <button class="btn btn-sm btn-warning"><i class="fa-solid fa-broom"></i> Optimize All Tables</button>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        @php $totalFrag = 0; @endphp
        @foreach($tableStatus as $tbl)
            @php $totalFrag += $tbl['fragmented']; @endphp
        @endforeach

        <div style="padding:8px 12px;background:var(--bg-dark);display:grid;grid-template-columns:1fr 60px 80px 80px 80px 80px 80px 100px;gap:8px;font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;border-bottom:1px solid var(--border-color)">
            <span>Table</span><span>Rows</span><span>Data</span><span>Index</span><span>Total</span><span>Frag</span><span>Engine</span><span>Action</span>
        </div>

        @forelse($tableStatus as $tbl)
        <div class="table-opt-row" style="display:grid;grid-template-columns:1fr 60px 80px 80px 80px 80px 80px 100px;gap:8px">
            <span style="font-family:monospace;font-weight:600">{{ $tbl['name'] }}</span>
            <span>{{ number_format($tbl['rows']) }}</span>
            <span>{{ $tbl['data_size'] }} MB</span>
            <span>{{ $tbl['index_size'] }} MB</span>
            <span style="font-weight:600">{{ $tbl['total_size'] }} MB</span>
            <span>
                @if($tbl['fragmented'] > 0)
                    <div class="frag-bar">
                        <div class="frag-bar-fill" style="width:{{ min(100, ($tbl['fragmented'] / max($tbl['total_size'], 0.01)) * 100) }}%;background:{{ $tbl['fragmented'] > 10 ? 'var(--danger)' : 'var(--warning)' }}"></div>
                    </div>
                    <span style="font-size:10px;color:var(--text-muted)">{{ $tbl['fragmented'] }} MB</span>
                @else
                    <span style="color:var(--success);font-size:11px"><i class="fa-solid fa-check"></i> 0</span>
                @endif
            </span>
            <span style="font-size:11px">{{ $tbl['engine'] }}</span>
            <span>
                <form action="{{ route('admin.developer.optimize-table') }}" method="POST" style="display:inline" onsubmit="return confirm('Optimize {{ $tbl['name'] }}?')">
                    @csrf
                    <input type="hidden" name="table" value="{{ $tbl['name'] }}">
                    <button class="btn btn-sm btn-outline" style="padding:2px 8px;font-size:10px"><i class="fa-solid fa-broom"></i> Optimize</button>
                </form>
            </span>
        </div>
        @empty
        <p style="text-align:center;color:var(--text-muted);padding:20px">No table status available.</p>
        @endforelse

        @if(count($tableStatus) > 0)
        <div style="padding:10px 12px;background:var(--bg-dark);display:flex;justify-content:space-between;font-size:12px;border-top:1px solid var(--border-color)">
            <span>Total: {{ count($tableStatus) }} tables</span>
            <span style="color:{{ $totalFrag > 50 ? 'var(--danger)' : 'var(--success)' }}">Total fragmentation: {{ round($totalFrag, 2) }} MB</span>
        </div>
        @endif
    </div>
</div>
@endsection
