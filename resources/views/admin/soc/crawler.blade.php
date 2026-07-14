@extends('layouts.admin')
@section('title', 'Web Crawler')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-spider" style="color:var(--primary);"></i> Web Crawler</h2>
        <p style="color:var(--text-muted);font-size:13px;">Crawl websites, collect content, and download photos from target URLs. Supports authenticated sites.</p>
    </div>
    <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">New Crawl Job</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.soc.crawler.run') }}">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">Target URL *</label>
                    <input type="url" name="target_url" class="form-control" required placeholder="https://example.com">
                </div>
                <div>
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">Max Pages</label>
                    <input type="number" name="max_pages" class="form-control" value="30" min="1" max="200">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label><input type="checkbox" name="download_images" value="1" checked> Download images from target</label>
            </div>

            <div class="card" style="background:var(--bg-input);margin-bottom:12px;">
                <div class="card-header" style="font-size:12px;padding:8px 12px;">
                    <i class="fa-solid fa-lock"></i> Authentication (for login-protected sites)
                </div>
                <div class="card-body" style="padding:12px;">
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                        <div>
                            <label style="font-size:11px;color:var(--text-muted);display:block;margin-bottom:3px;">Login Page URL</label>
                            <input type="url" name="auth_login_url" class="form-control" placeholder="https://example.com/login" style="font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;color:var(--text-muted);display:block;margin-bottom:3px;">Username</label>
                            <input type="text" name="auth_username" class="form-control" placeholder="username or email" style="font-size:12px;">
                        </div>
                        <div>
                            <label style="font-size:11px;color:var(--text-muted);display:block;margin-bottom:3px;">Password</label>
                            <input type="password" name="auth_password" class="form-control" placeholder="password" style="font-size:12px;">
                        </div>
                    </div>
                    <div style="font-size:10px;color:var(--text-muted);margin-top:6px;">The crawler will attempt to auto-detect form fields (username/password/token) and submit the login form before crawling.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-play"></i> Start Crawl</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Crawl Jobs</div>
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>Target</th><th>Auth</th><th>Status</th><th>Pages</th><th>Images</th><th>Size</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($jobs as $job)
                <tr>
                    <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $job->target_url }}"><code>{{ $job->target_url }}</code></td>
                    <td>@if($job->auth_username)<i class="fa-solid fa-lock" style="color:#f97316;" title="Authenticated"></i>@else<span style="color:var(--text-muted);">-</span>@endif</td>
                    <td><span style="color:{{ $job->status === 'completed' ? '#22c55e' : ($job->status === 'failed' ? '#ef4444' : '#f97316') }};">{{ $job->status }}</span></td>
                    <td>{{ $job->pages_crawled }}</td>
                    <td>{{ $job->images_downloaded }}</td>
                    <td>{{ $job->total_size ? number_format($job->total_size / 1024, 1) . ' KB' : '-' }}</td>
                    <td style="font-size:11px;">{{ $job->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.soc.crawler.view', $job) }}" class="btn btn-sm btn-secondary" style="padding:3px 8px;font-size:11px;"><i class="fa-solid fa-eye"></i></a>
                        <form method="POST" action="{{ route('admin.soc.crawler.delete', $job) }}" style="display:inline;" onsubmit="return confirm('Delete this crawl job?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" style="padding:3px 8px;font-size:11px;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-muted);">No crawl jobs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
