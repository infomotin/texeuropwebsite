@extends('layouts.admin')
@section('title', 'Security Auto Test')

@section('styles')
<style>
.test-card { background:var(--bg-dark); border:1px solid var(--border-color); border-radius:8px; padding:16px; margin-bottom:12px; }
.test-card.pass { border-left:3px solid #22c55e; }
.test-card.fail { border-left:3px solid #ef4444; }
.test-card .test-icon { font-size:20px; margin-right:10px; }
.test-card .test-status { font-size:11px; text-transform:uppercase; font-weight:600; }
</style>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-flask" style="color:var(--primary);"></i> Security Auto Test</h2>
        <p style="color:var(--text-muted);font-size:13px;">Automated penetration testing & security assessment.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
        <form method="POST" action="{{ route('admin.soc.security-test.run') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-play"></i> Run All Tests</button>
        </form>
    </div>
</div>

@if($latest && $latest->status === 'completed' && is_array($latest->result))
    @php $results = $latest->result; @endphp
    @foreach(['ssl' => 'SSL/TLS', 'sqli' => 'SQL Injection', 'xss' => 'XSS Protection', 'csrf' => 'CSRF Protection', 'redirect' => 'Open Redirect', 'listing' => 'Directory Listing', 'version' => 'Version Disclosure'] as $key => $label)
        @if(isset($results[$key]))
            <div class="test-card {{ $results[$key]['pass'] ? 'pass' : 'fail' }}">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;">
                        <span class="test-icon"><i class="fa-solid {{ $results[$key]['pass'] ? 'fa-circle-check' : 'fa-circle-exclamation' }}" style="color:{{ $results[$key]['pass'] ? '#22c55e' : '#ef4444' }};"></i></span>
                        <div>
                            <strong>{{ $label }}</strong>
                            <div style="font-size:11px;color:var(--text-muted);">{{ $results[$key]['detail'] ?? '' }}</div>
                        </div>
                    </div>
                    <span class="test-status" style="color:{{ $results[$key]['pass'] ? '#22c55e' : '#ef4444' }};">{{ $results[$key]['pass'] ? 'PASS' : 'FAIL' }}</span>
                </div>
            </div>
        @endif
    @endforeach
@else
    <div class="card">
        <div class="card-body" style="text-align:center;padding:50px;">
            <i class="fa-solid fa-flask" style="font-size:48px;color:var(--border-color);margin-bottom:15px;display:block;"></i>
            <p style="color:var(--text-muted);">Click "Run All Tests" to perform a full security assessment.</p>
        </div>
    </div>
@endif

<div class="card" style="margin-top:20px;">
    <div class="card-header">Test History</div>
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>Date</th><th>Score</th><th>Issues</th><th>Summary</th></tr></thead>
            <tbody>
            @foreach(\App\Models\SecurityScan::where('scan_type','auto_test')->latest()->limit(10)->get() as $scan)
                <tr>
                    <td>{{ $scan->created_at->diffForHumans() }}</td>
                    <td>{{ $scan->score }}%</td>
                    <td>{{ $scan->issues_found }}</td>
                    <td>{{ $scan->summary }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
