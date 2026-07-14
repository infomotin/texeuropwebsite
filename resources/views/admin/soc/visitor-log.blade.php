@extends('layouts.admin')
@section('title', 'Visitor Log')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-users" style="color:var(--primary);"></i> Visitor Log</h2>
        <p style="color:var(--text-muted);font-size:13px;">Track all website visitor activity.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
        <form method="POST" action="{{ route('admin.soc.visitor-log.clear') }}" onsubmit="return confirm('Clear all visitor logs?');" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Clear</button>
        </form>
    </div>
</div>

<div style="display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap;">
    <div class="stat-item"><div class="stat-num">{{ $stats['today'] }}</div><div class="stat-label">Today</div></div>
    <div class="stat-item"><div class="stat-num">{{ $stats['uniqueToday'] }}</div><div class="stat-label">Unique Today</div></div>
    <div class="stat-item"><div class="stat-num">{{ $stats['total'] }}</div><div class="stat-label">All Time</div></div>
    <div class="stat-item"><div class="stat-num">{{ $stats['uniqueIps'] }}</div><div class="stat-label">Unique IPs</div></div>
</div>

<div class="card">
    <div class="card-header">Top Countries</div>
    <div class="card-body">
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            @foreach($countries as $c)
                <span style="background:var(--bg-input);padding:4px 12px;border-radius:4px;font-size:12px;">
                    {{ $c->country ?? 'Unknown' }} <strong>{{ $c->total }}</strong>
                </span>
            @endforeach
        </div>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="card-header">Recent Visits</div>
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr>
                <th>IP</th><th>Country</th><th>URL</th><th>Device</th><th>Browser</th><th>OS</th><th>Time</th>
            </tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td><code>{{ $log->ip }}</code></td>
                    <td>{{ $log->country ?? '-' }}</td>
                    <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $log->url }}">{{ $log->url }}</td>
                    <td>{{ $log->device_type }}</td>
                    <td>{{ $log->browser }}</td>
                    <td>{{ $log->os }}</td>
                    <td style="font-size:11px;">{{ $log->visited_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);">No visitor data yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
