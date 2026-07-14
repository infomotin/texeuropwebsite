@extends('layouts.admin')
@section('title', 'Visitor Uploads')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-upload" style="color:var(--primary);"></i> Visitor Uploads</h2>
        <p style="color:var(--text-muted);font-size:13px;">Track files uploaded by visitors.</p>
    </div>
    <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
</div>

<div style="display:flex;gap:15px;margin-bottom:20px;">
    <div class="stat-item"><div class="stat-num">{{ count($uploads) }}</div><div class="stat-label">Recent Uploads</div></div>
    <div class="stat-item"><div class="stat-num">{{ number_format($totalSize / 1024, 1) }} KB</div><div class="stat-label">Total Size</div></div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>File</th><th>Original Name</th><th>Type</th><th>Size</th><th>IP</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($uploads as $u)
                <tr>
                    <td><code>{{ $u->filename }}</code></td>
                    <td>{{ $u->original_name }}</td>
                    <td>{{ $u->file_type }}</td>
                    <td>{{ number_format($u->file_size / 1024, 1) }} KB</td>
                    <td><code>{{ $u->ip }}</code></td>
                    <td style="font-size:11px;">{{ $u->created_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted);">No uploads recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
