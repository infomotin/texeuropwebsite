@extends('layouts.admin')
@section('title', 'Performance Test')

@section('styles')
<style>
.perf-stat { background:var(--bg-dark); border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center; }
.perf-stat .perf-value { font-size:24px; font-weight:700; margin-top:6px; }
</style>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-gauge-high" style="color:var(--primary);"></i> Website Performance Test</h2>
        <p style="color:var(--text-muted);font-size:13px;">Benchmark page load speed, database, and cache.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
        <form method="POST" action="{{ route('admin.soc.performance.run') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-play"></i> Run Test</button>
        </form>
    </div>
</div>

@if(isset($results))
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
    @foreach($results as $key => $result)
        <div class="perf-stat" style="border-left:3px solid {{ isset($result['pass']) ? ($result['pass'] ? '#22c55e' : '#ef4444') : '#3b82f6' }};">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">{{ ucwords(str_replace('_',' ',$key)) }}</div>
            <div class="perf-value" style="color:{{ isset($result['pass']) ? ($result['pass'] ? '#22c55e' : '#ef4444') : '#fff' }};">{{ $result['value'] ?? $result['detail'] ?? '-' }}</div>
        </div>
    @endforeach
</div>
@else
<div class="card">
    <div class="card-body" style="text-align:center;padding:50px;">
        <i class="fa-solid fa-gauge-high" style="font-size:48px;color:var(--border-color);margin-bottom:15px;display:block;"></i>
        <p style="color:var(--text-muted);">Click "Run Test" to measure website performance.</p>
    </div>
</div>
@endif
@endsection
