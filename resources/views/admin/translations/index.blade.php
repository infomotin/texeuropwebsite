@extends('layouts.admin')

@section('title', 'Translation Manager')

@section('styles')
<style>
.translations-container { max-width: 100%; }
.locale-tabs { display: flex; gap: 4px; margin-bottom: 20px; flex-wrap: wrap; }
.locale-tab { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid var(--border-color); background: var(--bg-dark); color: var(--text-muted); transition: all 0.2s; }
.locale-tab:hover { border-color: var(--primary); color: #fff; }
.locale-tab.active { background: var(--primary); color: #fff; border-color: var(--primary); }
.search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
.search-bar input { flex: 1; }
.stats-bar { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
.stat-item { padding: 12px 20px; background: var(--bg-dark); border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px; }
.stat-item .stat-num { font-size: 22px; font-weight: 700; color: #fff; }
.stat-item .stat-label { color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
table.translations-table { width: 100%; border-collapse: collapse; }
table.translations-table th { text-align: left; padding: 12px 16px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); border-bottom: 2px solid var(--border-color); font-weight: 600; }
table.translations-table td { padding: 8px 16px; border-bottom: 1px solid var(--border-color); font-size: 13px; }
table.translations-table tr:hover td { background: rgba(255,255,255,0.02); }
.translation-input { width: 100%; background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-main); border-radius: 4px; padding: 6px 10px; font-size: 12px; transition: border-color 0.2s; }
.translation-input:focus { border-color: var(--primary); outline: none; }
.translation-input.missing { border-color: rgba(239,68,68,0.5); }
.key-cell { color: var(--text-muted); font-size: 11px; font-family: monospace; word-break: break-all; max-width: 250px; }
.save-cell { white-space: nowrap; width: 60px; }
.btn-save-translation { padding: 6px 12px; font-size: 11px; }
.flag-icon { font-size: 16px; vertical-align: middle; margin-right: 4px; }
.pagination-info { font-size: 12px; color: var(--text-muted); margin-top: 15px; }
</style>
@endsection

@section('content')
<div class="translations-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;"><i class="fa-solid fa-language" style="color: var(--primary);"></i> Translation Manager</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Manage all frontend translation keys across {{ count($locales) }} languages.</p>
        </div>
        <div style="display: flex; gap: 8px;">
            <form method="POST" action="{{ route('admin.translations.scan') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary" style="background: var(--accent); border: none;">
                    <i class="fa-solid fa-magnifying-glass"></i> Scan All
                </button>
            </form>
            <a href="{{ route('admin.translations.missing') }}" class="btn btn-primary">
                <i class="fa-solid fa-circle-exclamation"></i> Missing ({{ $missingCount }})
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">{{ count($allKeys) }}</div>
            <div class="stat-label">Total Keys</div>
        </div>
        @foreach($locales as $loc)
            @php
                $total = count($allKeys);
                $filled = collect($allKeys)->filter(fn($k) => !empty($k['translations'][$loc]))->count();
                $pct = $total > 0 ? round($filled / $total * 100) : 0;
            @endphp
            <div class="stat-item">
                <div class="stat-num">{{ $pct }}%</div>
                <div class="stat-label">
                    @php
                        $flags = ['en' => '🇬🇧', 'ru' => '🇷🇺', 'de' => '🇩🇪', 'fr' => '🇫🇷', 'it' => '🇮🇹'];
                    @endphp
                    {{ $flags[$loc] ?? '' }} {{ strtoupper($loc) }}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Locale Tabs -->
    <div class="locale-tabs">
        @foreach($locales as $loc)
            @php
                $flags = ['en' => '🇬🇧', 'ru' => '🇷🇺', 'de' => '🇩🇪', 'fr' => '🇫🇷', 'it' => '🇮🇹'];
            @endphp
            <a href="{{ route('admin.translations.index', ['locale' => $loc, 'search' => $search]) }}"
               class="locale-tab {{ $locale === $loc ? 'active' : '' }}">
                <span class="flag-icon">{{ $flags[$loc] ?? '' }}</span> {{ strtoupper($loc) }}
            </a>
        @endforeach
    </div>

    <!-- Search -->
    <form method="GET" action="{{ route('admin.translations.index') }}" class="search-bar">
        <input type="hidden" name="locale" value="{{ $locale }}">
        <input type="text" name="search" class="form-control" placeholder="Search keys or values..." value="{{ $search }}">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
        @if($search)
            <a href="{{ route('admin.translations.index', ['locale' => $locale]) }}" class="btn btn-secondary" style="background: var(--border-color);">Clear</a>
        @endif
    </form>

    @if(empty($allKeys))
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 60px 30px;">
                <i class="fa-solid fa-language" style="font-size: 48px; color: var(--border-color); margin-bottom: 15px;"></i>
                <h3 style="color: #fff; margin-bottom: 10px;">No Translation Keys Found</h3>
                <p style="color: var(--text-muted); font-size: 14px;">Click "Scan All" to sync all model content into translation files, or load the frontend pages to generate keys.</p>
                <form method="POST" action="{{ route('admin.translations.scan') }}" style="margin-top: 15px;">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> Scan & Sync All Models
                    </button>
                </form>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('admin.translations.bulkUpdate') }}" id="bulkForm">
            @csrf
            <div style="overflow-x: auto;">
                <table class="translations-table">
                    <thead>
                        <tr>
                            <th style="width: 220px;">Key</th>
                            @foreach($locales as $loc)
                                @php
                                    $flags = ['en' => '🇬🇧', 'ru' => '🇷🇺', 'de' => '🇩🇪', 'fr' => '🇫🇷', 'it' => '🇮🇹'];
                                @endphp
                                <th><span class="flag-icon">{{ $flags[$loc] ?? '' }}</span> {{ strtoupper($loc) }}</th>
                            @endforeach
                            <th class="save-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allKeys as $item)
                            <tr>
                                <td class="key-cell" title="{{ $item['key'] }}">{{ $item['key'] }}</td>
                                @foreach($locales as $loc)
                                    <td>
                                        <input type="text"
                                               name="translations[{{ $loc }}][{{ $item['key'] }}]"
                                               value="{{ $item['translations'][$loc] ?? '' }}"
                                               class="translation-input {{ empty($item['translations'][$loc]) && $loc !== 'en' ? 'missing' : '' }}"
                                               placeholder="{{ $loc === 'en' ? 'English' : 'Translate...' }}">
                                    </td>
                                @endforeach
                                <td class="save-cell">
                                    <button type="submit" class="btn btn-primary btn-save-translation" form="bulkForm">
                                        <i class="fa-solid fa-save"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-info">
                Showing {{ count($allKeys) }} translation keys. Changes are saved immediately for all locales.
            </div>
        </form>
    @endif
</div>
@endsection
