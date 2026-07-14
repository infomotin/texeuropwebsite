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

.nav-tabs-custom { display: flex; gap: 0; margin-bottom: 25px; border-bottom: 2px solid var(--border-color); }
.nav-tab-custom { padding: 10px 22px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; background: transparent; color: var(--text-muted); border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s; }
.nav-tab-custom:hover { color: #fff; }
.nav-tab-custom.active { color: var(--primary); border-bottom-color: var(--primary); }
.nav-tab-custom i { margin-right: 6px; }

.log-timeline { max-height: 600px; overflow-y: auto; }
.log-entry { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border-color); font-size: 12px; }
.log-entry:last-child { border-bottom: none; }
.log-badge { font-size: 10px; padding: 2px 8px; border-radius: 10px; font-weight: 600; white-space: nowrap; }
.log-badge.created { background: rgba(34,197,94,0.15); color: #22c55e; }
.log-badge.updated { background: rgba(59,130,246,0.15); color: #3b82f6; }
.log-badge.deleted { background: rgba(239,68,68,0.15); color: #ef4444; }
.log-badge.synced { background: rgba(139,92,246,0.15); color: #8b5cf6; }
.log-badge.scanned { background: rgba(139,92,246,0.15); color: #8b5cf6; }
.log-badge.filled { background: rgba(249,115,22,0.15); color: #f97316; }
.log-badge.bulk_updated { background: rgba(6,182,212,0.15); color: #06b6d4; }
.log-badge.model_form { background: rgba(236,72,153,0.15); color: #ec4899; }
.log-key { font-family: monospace; color: var(--text-muted); font-size: 11px; }
.log-old { color: #ef4444; text-decoration: line-through; }
.log-new { color: #22c55e; }
.log-time { color: var(--text-muted); font-size: 10px; white-space: nowrap; min-width: 130px; }
.log-user { color: var(--text-muted); font-size: 11px; }

.model-stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px; }
.model-stat-card { background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 8px; padding: 16px; }
.model-stat-card h4 { margin: 0 0 8px; font-size: 14px; color: #fff; }
.model-stat-card .model-stat-bar { height: 6px; background: var(--border-color); border-radius: 3px; overflow: hidden; margin: 8px 0; }
.model-stat-card .model-stat-fill { height: 100%; background: var(--primary); border-radius: 3px; transition: width 0.3s; }
.model-stat-card .model-stat-detail { font-size: 11px; color: var(--text-muted); }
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

    <!-- Tab Navigation -->
    <div class="nav-tabs-custom">
        <a href="{{ route('admin.translations.index', ['tab' => 'translations', 'locale' => $locale, 'search' => $search]) }}"
           class="nav-tab-custom {{ $tab === 'translations' ? 'active' : '' }}">
            <i class="fa-solid fa-pen-to-square"></i> Translations
        </a>
        <a href="{{ route('admin.translations.index', ['tab' => 'activity', 'locale' => $locale, 'search' => $search]) }}"
           class="nav-tab-custom {{ $tab === 'activity' ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left"></i> Activity Log
            <span style="background: var(--primary); color: #fff; font-size: 10px; padding: 1px 6px; border-radius: 8px; margin-left: 4px;">{{ $logs->count() }}</span>
        </a>
        <a href="{{ route('admin.translations.index', ['tab' => 'models', 'locale' => $locale, 'search' => $search]) }}"
           class="nav-tab-custom {{ $tab === 'models' ? 'active' : '' }}">
            <i class="fa-solid fa-cube"></i> Per-Model Status
        </a>
    </div>

    @if($tab === 'activity')
        <!-- ========== ACTIVITY LOG TAB ========== -->
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i> Translation Activity Log</span>
                <span style="font-size: 11px; color: var(--text-muted);">Last {{ $logs->count() }} operations</span>
            </div>
            <div class="card-body log-timeline">
                @forelse($logs as $log)
                    @php
                        $actionLabels = [
                            'created' => 'Created',
                            'updated' => 'Updated',
                            'deleted' => 'Deleted',
                            'synced' => 'Synced',
                            'scanned' => 'Scanned',
                            'filled' => 'Auto-filled',
                            'bulk_updated' => 'Bulk Updated',
                            'model_form' => 'From Form',
                        ];
                        $actionLabel = $actionLabels[$log->action] ?? ucfirst($log->action);
                    @endphp
                    <div class="log-entry">
                        <div>
                            <span class="log-badge {{ $log->action }}">{{ $actionLabel }}</span>
                        </div>
                        <div style="flex: 1;">
                            <div class="log-key">{{ $log->translation_key }}</div>
                            <div style="margin-top: 2px;">
                                <span style="font-size: 11px; color: #94a3b8;">[{{ strtoupper($log->locale) }}]</span>
                                @if($log->old_value && $log->old_value !== $log->new_value)
                                    <span class="log-old">{{ \Illuminate\Support\Str::limit($log->old_value, 60) }}</span>
                                    <span style="color: var(--text-muted); margin: 0 4px;">→</span>
                                @endif
                                @if($log->new_value)
                                    <span class="log-new">{{ \Illuminate\Support\Str::limit($log->new_value, 60) }}</span>
                                @else
                                    <span style="color: #ef4444; font-size: 11px;">[removed]</span>
                                @endif
                            </div>
                            @if($log->model_type)
                                <div style="font-size: 10px; color: var(--text-muted); margin-top: 1px;">
                                    {{ class_basename($log->model_type) }} #{{ $log->model_id }} · field: {{ $log->field }}
                                </div>
                            @endif
                        </div>
                        <div style="text-align: right;">
                            <div class="log-time">{{ $log->created_at->format('M j, g:ia') }}</div>
                            @if($log->user)
                                <div class="log-user">{{ $log->user->name }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="fa-solid fa-clock-rotate-left" style="font-size: 36px; margin-bottom: 12px; opacity: 0.3; display: block;"></i>
                        No translation activity logged yet. Make some changes to see activity here.
                    </div>
                @endforelse
            </div>
        </div>

    @elseif($tab === 'models')
        <!-- ========== PER-MODEL STATUS TAB ========== -->
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-cube" style="color: var(--primary);"></i> Translation Status by Model
            </div>
            <div class="card-body">
                <div class="model-stats-grid">
                    @forelse($modelStats as $stat)
                        <div class="model-stat-card">
                            <h4>{{ $stat['label'] }}</h4>
                            <div class="model-stat-bar">
                                <div class="model-stat-fill" style="width: {{ $stat['pct'] }}%;"></div>
                            </div>
                            <div class="model-stat-detail">
                                <strong>{{ $stat['total'] }}</strong> keys ·
                                <strong style="color: #22c55e;">{{ $stat['translated'] }}</strong> translated ·
                                <strong style="color: #f97316;">{{ $stat['missing'] }}</strong> missing
                                ({{ $stat['pct'] }}% complete)
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">
                            No model data found. Run "Scan All" to populate translation keys.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    @else
        <!-- ========== TRANSLATIONS TAB (EXISTING) ========== -->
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
                <a href="{{ route('admin.translations.index', ['tab' => 'translations', 'locale' => $loc, 'search' => $search]) }}"
                   class="locale-tab {{ $locale === $loc ? 'active' : '' }}">
                    <span class="flag-icon">{{ $flags[$loc] ?? '' }}</span> {{ strtoupper($loc) }}
                </a>
            @endforeach
        </div>

        <!-- Search -->
        <form method="GET" action="{{ route('admin.translations.index') }}" class="search-bar">
            <input type="hidden" name="tab" value="translations">
            <input type="hidden" name="locale" value="{{ $locale }}">
            <input type="text" name="search" class="form-control" placeholder="Search keys or values..." value="{{ $search }}">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Search</button>
            @if($search)
                <a href="{{ route('admin.translations.index', ['tab' => 'translations', 'locale' => $locale]) }}" class="btn btn-secondary" style="background: var(--border-color);">Clear</a>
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
    @endif
</div>
@endsection
