@extends('layouts.admin')

@section('title', 'Missing Translations')

@section('styles')
<style>
.missing-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px; }
.locale-card { background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 10px; overflow: hidden; }
.locale-card-header { padding: 15px 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
.locale-card-header h3 { font-weight: 600; color: #fff; font-size: 16px; }
.locale-card-body { padding: 15px 20px; }
.missing-item { padding: 8px 0; border-bottom: 1px solid var(--border-color); }
.missing-item:last-child { border-bottom: none; }
.missing-key { font-size: 11px; color: var(--text-muted); font-family: monospace; word-break: break-all; margin-bottom: 4px; }
.missing-value { font-size: 13px; color: var(--text-main); }
.missing-count { font-size: 22px; font-weight: 700; color: var(--primary); }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;"><i class="fa-solid fa-circle-exclamation" style="color: var(--primary);"></i> Missing Translations</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Translation keys that exist in English but are empty or missing in other locales.</p>
    </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <form method="POST" action="{{ route('admin.translations.scan') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-secondary" style="background: var(--accent); border: none;">
                <i class="fa-solid fa-magnifying-glass"></i> Scan & Sync All Models
            </button>
        </form>
        <form method="POST" action="{{ route('admin.translations.fillMissing') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-copy"></i> Fill Missing with English
            </button>
        </form>
        <a href="{{ route('admin.translations.index') }}" class="btn btn-secondary" style="background: var(--border-color);">
            <i class="fa-solid fa-arrow-left"></i> Back to Manager
        </a>
    </div>
</div>

@if(empty($missingByLocale))
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 60px 30px;">
            <i class="fa-solid fa-check-circle" style="font-size: 48px; color: var(--primary); margin-bottom: 15px;"></i>
            <h3 style="color: #fff; margin-bottom: 10px;">All Languages Complete</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Every translation key has been filled for all locales.</p>
        </div>
    </div>
@else
    <div class="missing-grid">
        @foreach($missingByLocale as $loc => $missing)
            @php
                $flags = ['en' => '🇬🇧', 'ru' => '🇷🇺', 'de' => '🇩🇪', 'fr' => '🇫🇷', 'it' => '🇮🇹'];
                $names = ['en' => 'English', 'ru' => 'Russian', 'de' => 'German', 'fr' => 'French', 'it' => 'Italian'];
            @endphp
            <div class="locale-card">
                <div class="locale-card-header">
                    <h3><span class="flag-icon">{{ $flags[$loc] ?? '' }}</span> {{ $names[$loc] ?? strtoupper($loc) }}</h3>
                    <span class="missing-count">{{ count($missing) }}</span>
                </div>
                <div class="locale-card-body">
                    @foreach($missing as $key => $enValue)
                        <div class="missing-item">
                            <div class="missing-key">{{ $key }}</div>
                            <div class="missing-value">{{ Str::limit($enValue, 80) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
