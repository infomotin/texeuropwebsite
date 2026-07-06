@extends('layouts/admin')

@section('title', 'Homepage Layout Templates')

@section('styles')
<style>
.template-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
.template-card { background: var(--bg-dark); border: 2px solid var(--border-color); border-radius: 10px; overflow: hidden; transition: all 0.3s; }
.template-card:hover { border-color: var(--primary); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
.template-card.active { border-color: var(--primary); }
.template-header { padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
.template-name { font-weight: 600; color: #fff; font-size: 16px; }
.template-badge { font-size: 10px; padding: 3px 8px; border-radius: 3px; font-weight: 600; text-transform: uppercase; }
.template-badge.active { background: rgba(36,202,161,0.15); color: var(--primary); }
.template-badge.inactive { background: rgba(148,163,184,0.15); color: var(--text-muted); }
.template-body { padding: 20px; }
.template-desc { font-size: 13px; color: var(--text-muted); margin-bottom: 15px; line-height: 1.6; }
.template-sections { display: flex; flex-direction: column; gap: 8px; }
.template-section-item { display: flex; align-items: center; gap: 10px; padding: 8px 12px; background: var(--bg-card); border-radius: 4px; font-size: 12px; }
.template-section-item .sec-icon { width: 24px; text-align: center; color: var(--primary); }
.template-section-item .sec-name { flex: 1; color: var(--text-main); }
.template-section-item .sec-status { font-size: 10px; }
.template-section-item .sec-status.on { color: var(--primary); }
.template-section-item .sec-status.off { color: var(--danger); }
.template-footer { padding: 15px 20px; border-top: 1px solid var(--border-color); display: flex; gap: 8px; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Homepage Layout Templates</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Save, activate, and manage homepage layout configurations. Switch layouts instantly.</p>
    </div>
    <button onclick="document.getElementById('saveTemplateModal').classList.add('active')" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Save Current as Template
    </button>
</div>

@if($templates->isEmpty())
    <div class="card">
        <div class="card-body" style="text-align: center; padding: 60px 30px;">
            <i class="fa-solid fa-layer-group" style="font-size: 48px; color: var(--border-color); margin-bottom: 15px;"></i>
            <h3 style="color: #fff; margin-bottom: 10px;">No Templates Yet</h3>
            <p style="color: var(--text-muted); font-size: 14px;">Save the current homepage section configuration as a template, then activate different layouts.</p>
        </div>
    </div>
@else
    <div class="template-grid">
        @foreach($templates as $template)
        <div class="template-card {{ $template->is_active ? 'active' : '' }}">
            <div class="template-header">
                <span class="template-name">{{ $template->name }}</span>
                @if($template->is_active)
                    <span class="template-badge active">Active</span>
                @else
                    <span class="template-badge inactive">Inactive</span>
                @endif
            </div>
            <div class="template-body">
                @if($template->description)
                    <p class="template-desc">{{ $template->description }}</p>
                @endif
                <div class="template-sections">
                    @foreach($template->sections_config as $sec)
                        <div class="template-section-item">
                            <span class="sec-icon"><i class="fa-solid fa-layer-group"></i></span>
                            <span class="sec-name">{{ $sec['title'] }}</span>
                            <span class="sec-status {{ $sec['is_active'] ? 'on' : 'off' }}">{{ $sec['is_active'] ? 'ON' : 'OFF' }}</span>
                        </div>
                    @endforeach
                </div>
                <p style="font-size: 11px; color: var(--text-muted); margin-top: 10px;">
                    <i class="fa-regular fa-clock"></i> Saved {{ $template->created_at->diffForHumans() }}
                </p>
            </div>
            <div class="template-footer">
                @if(!$template->is_active)
                    <form action="{{ route('admin.templates.activate', $template->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%;" onclick="return confirm('Activate this template? This will replace current sections.');">
                            <i class="fa-solid fa-check"></i> Activate
                        </button>
                    </form>
                @endif
                @if(!$template->is_active)
                    <form action="{{ route('admin.templates.destroy', $template->id) }}" method="POST" style="flex: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this template?');">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif

<!-- Save Template Modal -->
<div class="modal-overlay" id="saveTemplateModal">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid var(--border-color);">
            <h3 style="font-weight: 600; color: #fff;">Save Homepage as Template</h3>
            <button onclick="document.getElementById('saveTemplateModal').classList.remove('active')" style="background: none; border: none; color: var(--text-muted); font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('admin.templates.store') }}" method="POST" style="padding: 20px;">
            @csrf
            <div class="form-group">
                <label class="form-label">Template Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Homepage v2 - Corporate" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description (optional)</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe this layout template..."></textarea>
            </div>

            <div style="background: var(--bg-card); border-radius: 6px; padding: 15px; margin-bottom: 20px;">
                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;"><strong>Will save {{ $sections->count() }} sections:</strong></p>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    @foreach($sections as $sec)
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-main);">
                        <span style="color: {{ $sec->is_active ? 'var(--primary)' : 'var(--danger)' }};">
                            <i class="fa-solid fa-{{ $sec->is_active ? 'circle-check' : 'circle-xmark' }}"></i>
                        </span>
                        <span>{{ $sec->title }}</span>
                        <span style="color: var(--text-muted);">#{{ $sec->sort_order }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('saveTemplateModal').classList.remove('active')" class="btn btn-secondary" style="background: var(--border-color);">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Template</button>
            </div>
        </form>
    </div>
</div>
@endsection
