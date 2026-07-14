@extends('layouts.admin')
@section('title', 'Download Log')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-download" style="color:var(--primary);"></i> Download Log</h2>
        <p style="color:var(--text-muted);font-size:13px;">Track all file downloads.</p>
    </div>
    <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
</div>

<div style="display:flex;gap:15px;margin-bottom:20px;">
    <div class="stat-item"><div class="stat-num">{{ $totalDownloads }}</div><div class="stat-label">Total Downloads</div></div>
    <div class="stat-item"><div class="stat-num">{{ number_format($totalSize / 1024, 1) }} KB</div><div class="stat-label">Total Size</div></div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>File</th><th>Type</th><th>Size</th><th>IP</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td><code>{{ $log->filename }}</code></td>
                    <td>{{ $log->download_type ?? '-' }}</td>
                    <td>{{ number_format($log->file_size / 1024, 1) }} KB</td>
                    <td><code>{{ $log->ip ?? '-' }}</code></td>
                    <td style="font-size:11px;">{{ $log->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-muted);">No downloads recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
