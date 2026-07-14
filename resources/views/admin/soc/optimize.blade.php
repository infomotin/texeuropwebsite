@extends('layouts.admin')
@section('title', 'Image Optimization')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-compress" style="color:var(--primary);"></i> Image & Content Optimization</h2>
        <p style="color:var(--text-muted);font-size:13px;">Compress and optimize uploaded images. Total: {{ count($images) }} images, {{ number_format($totalSize / 1024 / 1024, 2) }} MB.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
        @if(count($images))
        <form method="POST" action="{{ route('admin.soc.optimize.all') }}" style="display:inline;" onsubmit="return confirm('Optimize ALL images? This may take a while.');">
            @csrf
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-wand-magic-sparkles"></i> Optimize All</button>
        </form>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>File</th><th>Type</th><th>Size</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($images as $img)
                <tr>
                    <td><code>{{ $img['relative'] }}</code></td>
                    <td>{{ strtoupper($img['ext']) }}</td>
                    <td>{{ number_format($img['size'] / 1024, 1) }} KB</td>
                    <td>
                        <form method="POST" action="{{ route('admin.soc.optimize.run') }}" style="display:inline;">
                            @csrf
                            <input type="hidden" name="file" value="{{ $img['relative'] }}">
                            <button type="submit" class="btn btn-sm btn-secondary" style="padding:3px 10px;font-size:11px;"><i class="fa-solid fa-compress"></i> Optimize</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text-muted);">No images found in storage.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
