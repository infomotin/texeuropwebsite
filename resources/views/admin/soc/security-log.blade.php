@extends('layouts.admin')
@section('title', 'Security Auto Check')

@section('styles')
<style>
.issue-item { padding: 10px 14px; border-left: 3px solid var(--border-color); margin-bottom: 8px; border-radius: 4px; background: var(--bg-input); }
.issue-item.critical { border-left-color: #ef4444; }
.issue-item.warning { border-left-color: #f97316; }
.issue-item.info { border-left-color: #3b82f6; }
</style>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-shield-halved" style="color:var(--primary);"></i> Security Auto Check</h2>
        <p style="color:var(--text-muted);font-size:13px;">Automated security scanning & vulnerability checks.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
        <form method="POST" action="{{ route('admin.soc.security-log.run') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-play"></i> Run Auto Check</button>
        </form>
    </div>
</div>

@if($latest && $latest->status === 'completed')
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        Latest Scan: {{ $latest->created_at->diffForHumans() }}
        <span style="float:right;font-weight:700;font-size:18px;color:{{ $latest->score >= 80 ? '#22c55e' : ($latest->score >= 50 ? '#f97316' : '#ef4444') }};">
            Score: {{ $latest->score }}%
        </span>
    </div>
    <div class="card-body">
        @if(is_array($latest->result))
            @foreach($latest->result as $issue)
                <div class="issue-item {{ $issue['severity'] ?? 'info' }}">
                    <div style="display:flex;justify-content:space-between;align-items:start;">
                        <div>
                            <strong style="font-size:13px;">{{ $issue['title'] ?? '' }}</strong>
                            @if(!empty($issue['fix']))
                                <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">Fix: {{ $issue['fix'] }}</div>
                            @endif
                        </div>
                        <span style="font-size:10px;text-transform:uppercase;padding:2px 8px;border-radius:4px;
                            {{ $issue['severity'] === 'critical' ? 'background:rgba(239,68,68,0.2);color:#ef4444;' : '' }}
                            {{ $issue['severity'] === 'warning' ? 'background:rgba(249,115,22,0.2);color:#f97316;' : '' }}
                            {{ $issue['severity'] === 'info' ? 'background:rgba(59,130,246,0.2);color:#3b82f6;' : '' }}">
                            {{ $issue['severity'] ?? 'info' }}
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@elseif($latest && $latest->status === 'running')
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="text-align:center;padding:40px;">
        <i class="fa-solid fa-spinner fa-spin" style="font-size:32px;color:var(--primary);margin-bottom:12px;display:block;"></i>
        <p>Scan in progress...</p>
        <meta http-equiv="refresh" content="3">
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">Scan History</div>
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>Type</th><th>Status</th><th>Issues</th><th>Score</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($scans as $scan)
                <tr>
                    <td>{{ $scan->scan_type }}</td>
                    <td><span style="color:{{ $scan->status === 'completed' ? '#22c55e' : ($scan->status === 'failed' ? '#ef4444' : '#f97316') }}">{{ $scan->status }}</span></td>
                    <td>{{ $scan->issues_found }}</td>
                    <td>{{ $scan->score ? $scan->score . '%' : '-' }}</td>
                    <td style="font-size:11px;">{{ $scan->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted);">No scans yet. Click "Run Auto Check" to start.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
