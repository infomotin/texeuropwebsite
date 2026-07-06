@extends('layouts.admin')

@section('title', 'Content Blocks')

@section('styles')
<style>
.group-tabs { display: flex; gap: 4px; margin-bottom: 20px; flex-wrap: wrap; }
.group-tab { padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid var(--border-color); background: var(--bg-dark); color: var(--text-muted); transition: all 0.2s; text-decoration: none; }
.group-tab:hover { border-color: var(--primary); color: #fff; }
.group-tab.active { background: var(--primary); color: #fff; border-color: var(--primary); }
.block-card { background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; margin-bottom: 15px; }
.block-card:hover { border-color: var(--primary); }
.block-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
.block-title { font-weight: 600; color: #fff; font-size: 15px; }
.block-subtitle { font-size: 12px; color: var(--text-muted); margin-top: 3px; }
.block-content { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
.block-meta { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
.block-tag { font-size: 11px; padding: 3px 8px; border-radius: 3px; background: rgba(36,202,161,0.1); color: var(--primary); }
.block-key { font-size: 10px; font-family: monospace; color: var(--text-muted); background: var(--bg-card); padding: 2px 6px; border-radius: 3px; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;"><i class="fa-solid fa-cubes" style="color: var(--primary);"></i> Content Blocks</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Manage reusable content blocks — pillars, certifications, office locations, and more.</p>
    </div>
    <a href="{{ route('admin.content-blocks.create', ['group' => $group]) }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add Block
    </a>
</div>

<!-- Group Tabs -->
<div class="group-tabs">
    @php
        $groups = [
            'sustainability_pillar' => 'Sustainability Pillars',
            'certification' => 'Certifications',
            'office_location' => 'Office Locations',
        ];
    @endphp
    @foreach($groups as $key => $label)
        <a href="{{ route('admin.content-blocks.index', ['group' => $key]) }}"
           class="group-tab {{ $group === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

@if($blocks->isEmpty())
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 60px 30px;">
            <i class="fa-solid fa-cube" style="font-size: 48px; color: var(--border-color); margin-bottom: 15px;"></i>
            <h3 style="color: #fff; margin-bottom: 10px;">No Blocks in This Group</h3>
            <p style="color: var(--text-muted); font-size: 14px;">
                <a href="{{ route('admin.content-blocks.create', ['group' => $group]) }}" style="color: var(--primary);">Add the first block</a> to this group.
            </p>
        </div>
    </div>
@else
    @foreach($blocks as $block)
        <div class="block-card">
            <div class="block-header">
                <div>
                    <div class="block-title">
                        @if($block->icon)
                            <i class="fa-solid {{ $block->icon }}" style="color: var(--primary); width: 20px;"></i>
                        @endif
                        {{ $block->title }}
                        @if(!$block->is_active)
                            <span style="font-size: 10px; color: var(--danger); margin-left: 8px;">(Inactive)</span>
                        @endif
                    </div>
                    @if($block->subtitle)
                        <div class="block-subtitle">{{ $block->subtitle }}</div>
                    @endif
                </div>
                <div style="display: flex; gap: 6px;">
                    <a href="{{ route('admin.content-blocks.edit', $block->id) }}" class="btn btn-sm" style="background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color); padding: 4px 10px; font-size: 11px;">
                        <i class="fa-solid fa-pen"></i>
                    </a>
                    <form action="{{ route('admin.content-blocks.destroy', $block->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background: rgba(239,68,68,0.1); color: var(--danger); border: 1px solid rgba(239,68,68,0.3); padding: 4px 10px; font-size: 11px;" onclick="return confirm('Delete this block?');">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @if($block->content)
                <div class="block-content">{{ Str::limit($block->content, 200) }}</div>
            @endif
            <div class="block-meta">
                <span class="block-key">{{ $block->key }}</span>
                <span style="font-size: 11px; color: var(--text-muted);">Order: {{ $block->sort_order }}</span>
                @if($block->url)
                    <span style="font-size: 11px; color: var(--text-muted);">URL: {{ $block->url }}</span>
                @endif
            </div>
        </div>
    @endforeach
@endif
@endsection
