@extends('layouts.admin')

@section('title', 'SOC Dashboard')

@section('styles')
<style>
.soc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-bottom: 30px; }
.soc-card { background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 10px; padding: 20px; transition: all 0.2s; }
.soc-card:hover { border-color: var(--primary); transform: translateY(-1px); }
.soc-card .soc-icon { font-size: 28px; color: var(--primary); margin-bottom: 10px; }
.soc-card h3 { margin: 0 0 4px; font-size: 15px; color: #fff; }
.soc-card p { margin: 0; font-size: 12px; color: var(--text-muted); }
.soc-card .soc-stat { font-size: 28px; font-weight: 700; color: #fff; margin-top: 10px; }
.soc-card .soc-link { display: inline-block; margin-top: 12px; font-size: 12px; color: var(--primary); text-decoration: none; }
.soc-card .soc-link:hover { text-decoration: underline; }
.soc-card.danger { border-left: 3px solid #ef4444; }
.soc-card.success { border-left: 3px solid #22c55e; }
.soc-card.warning { border-left: 3px solid #f97316; }
.soc-card.info { border-left: 3px solid #3b82f6; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;"><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> SOC Dashboard</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Security Observation & Control — monitor, test, and secure your website.</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <form method="POST" action="{{ route('admin.soc.vpn-toggle') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-{{ Cache::get('soc_vpn_blocked', false) ? 'danger' : 'secondary' }}">
                <i class="fa-solid fa-shield"></i> VPN: {{ Cache::get('soc_vpn_blocked', false) ? 'BLOCKED' : 'ALLOWED' }}
            </button>
        </form>
    </div>
</div>

<div class="soc-grid">
    <a href="{{ route('admin.soc.visitor-log') }}" class="soc-card info" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-users"></i></div>
        <h3>Visitor Log</h3>
        <p>Track all website visitors</p>
        <div class="soc-stat">{{ $visitorStats['today'] ?? 0 }}</div>
        <div style="font-size:11px;color:var(--text-muted);">today · {{ $visitorStats['uniqueToday'] ?? 0 }} unique</div>
        <span class="soc-link">View details →</span>
    </a>

    <a href="{{ route('admin.soc.visitor-uploads') }}" class="soc-card warning" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-upload"></i></div>
        <h3>Visitor Uploads</h3>
        <p>Files uploaded by visitors</p>
        <div class="soc-stat">{{ \App\Models\VisitorUpload::count() }}</div>
        <span class="soc-link">View details →</span>
    </a>

    <a href="{{ route('admin.soc.download-log') }}" class="soc-card info" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-download"></i></div>
        <h3>Download Log</h3>
        <p>Track file downloads</p>
        <div class="soc-stat">{{ $totalDownloads }}</div>
        <span class="soc-link">View details →</span>
    </a>

    <a href="{{ route('admin.soc.security-log') }}" class="soc-card danger" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Security Auto Check</h3>
        <p>Automated security scanning</p>
        <div class="soc-stat">{{ $totalScans }} scans</div>
        <span class="soc-link">View details →</span>
    </a>

    <a href="{{ route('admin.soc.security-test') }}" class="soc-card danger" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-flask"></i></div>
        <h3>Security Auto Test</h3>
        <p>SSL, XSS, SQLi, CSRF tests</p>
        <div class="soc-stat">{{ \App\Models\SecurityScan::where('scan_type', 'auto_test')->count() }} tests</div>
        <span class="soc-link">Run tests →</span>
    </a>

    <a href="{{ route('admin.soc.performance') }}" class="soc-card success" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-gauge-high"></i></div>
        <h3>Performance Test</h3>
        <p>Website speed & benchmarks</p>
        <div class="soc-stat"><i class="fa-solid fa-play"></i></div>
        <span class="soc-link">Run test →</span>
    </a>

    <a href="{{ route('admin.soc.optimize') }}" class="soc-card success" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-compress"></i></div>
        <h3>Image Optimization</h3>
        <p>Compress & optimize images</p>
        <div class="soc-stat"><i class="fa-solid fa-image"></i></div>
        <span class="soc-link">Optimize →</span>
    </a>

    <a href="{{ route('admin.soc.dns-speed') }}" class="soc-card info" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-globe"></i></div>
        <h3>DNS & Speed Test</h3>
        <p>DNS lookup, ping, network tests</p>
        <div class="soc-stat"><i class="fa-solid fa-network-wired"></i></div>
        <span class="soc-link">Run test →</span>
    </a>

    <a href="{{ route('admin.soc.crawler') }}" class="soc-card warning" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-spider"></i></div>
        <h3>Web Crawler</h3>
        <p>Crawl websites, collect content & images</p>
        <div class="soc-stat">{{ \App\Models\CrawlJob::count() }} jobs</div>
        <span class="soc-link">Manage →</span>
    </a>

    <a href="{{ route('admin.soc.blocking') }}" class="soc-card danger" style="text-decoration:none;color:inherit;">
        <div class="soc-icon"><i class="fa-solid fa-ban"></i></div>
        <h3>IP & Country Blocking</h3>
        <p>Block IPs or entire countries</p>
        <div class="soc-stat">{{ $blockedCount }}</div>
        <div style="font-size:11px;color:var(--text-muted);">active rules</div>
        <span class="soc-link">Manage →</span>
    </a>
</div>
@endsection
