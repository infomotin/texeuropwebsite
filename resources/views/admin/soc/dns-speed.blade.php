@extends('layouts.admin')
@section('title', 'DNS & Speed Test')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-globe" style="color:var(--primary);"></i> DNS & Speed Test</h2>
        <p style="color:var(--text-muted);font-size:13px;">DNS lookup, ping, and network diagnostics.</p>
    </div>
    <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.soc.dns-speed.run') }}" style="display:flex;gap:10px;align-items:end;">
            @csrf
            <div style="flex:1;">
                <label style="font-size:12px;color:var(--text-muted);margin-bottom:4px;display:block;">Hostname / URL</label>
                <input type="text" name="host" class="form-control" value="{{ old('host', parse_url(config('app.url'), PHP_URL_HOST) ?? '') }}" required placeholder="example.com">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-play"></i> Test</button>
        </form>
    </div>
</div>

@if(isset($results))
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
    <div class="card">
        <div class="card-header">DNS Records</div>
        <div class="card-body" style="font-size:12px;">
            <div><strong>Host:</strong> {{ $host }}</div>
            <div><strong>IPs:</strong> <code>{{ $results['dns']['ips'] ?? 'N/A' }}</code></div>
            <div><strong>Resolve Time:</strong> {{ $results['dns']['time'] ?? 'N/A' }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Ping / HTTP Test</div>
        <div class="card-body" style="font-size:12px;">
            @if(isset($results['ping']['pass']))
                <div><strong>Status:</strong> <span style="color:{{ $results['ping']['pass'] ? '#22c55e' : '#ef4444' }};">{{ $results['ping']['pass'] ? 'ONLINE' : 'OFFLINE' }}</span></div>
                <div><strong>HTTP Code:</strong> {{ $results['ping']['status'] ?? '-' }}</div>
                <div><strong>Response Time:</strong> {{ $results['ping']['time'] ?? '-' }}</div>
            @else
                <div style="color:var(--text-muted);">{{ $results['ping']['error'] ?? 'No data' }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">Mail Exchange (MX)</div>
        <div class="card-body" style="font-size:12px;">
            <code>{{ $results['mx']['records'] ?? 'N/A' }}</code>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Nameservers (NS)</div>
        <div class="card-body" style="font-size:12px;">
            <code>{{ $results['ns']['records'] ?? 'N/A' }}</code>
        </div>
    </div>
</div>
@endif
@endsection
