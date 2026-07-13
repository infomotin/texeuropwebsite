@extends('layouts.admin')

@section('title', 'Hero Slider Management')

@section('styles')
<style>
.hs-section { background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 10px; padding: 24px; margin-bottom: 24px; }
.hs-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.hs-title { font-size: 16px; font-weight: 600; color: #fff; }
.hs-title i { color: var(--primary); margin-right: 8px; }
.hs-count { font-size: 12px; color: var(--text-muted); font-weight: 400; margin-left: 6px; }

/* Slide cards */
.slide-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 16px; margin-bottom: 10px; display: flex; gap: 16px; align-items: flex-start; transition: border-color 0.2s; }
.slide-card:hover { border-color: var(--primary); }
.slide-thumb { width: 180px; height: 100px; border-radius: 6px; object-fit: cover; flex-shrink: 0; background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); }
.slide-info { flex: 1; min-width: 0; }
.slide-title { font-weight: 600; color: #fff; font-size: 15px; margin-bottom: 4px; }
.slide-desc { font-size: 12px; color: var(--text-muted); margin-top: 4px; line-height: 1.5; }
.slide-meta { font-size: 12px; color: var(--text-muted); display: flex; gap: 14px; flex-wrap: wrap; margin-top: 8px; }
.slide-meta span { display: flex; align-items: center; gap: 4px; }
.badge { font-size: 10px; padding: 2px 8px; border-radius: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.badge-active { background: rgba(36,202,161,0.12); color: #24caA1; }
.badge-inactive { background: rgba(239,68,68,0.12); color: #ef4444; }
.slide-actions { display: flex; gap: 5px; flex-shrink: 0; }
.slide-actions .btn { padding: 6px 10px; font-size: 12px; border-radius: 6px; }

/* Stat cards */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px; }
.stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 18px; transition: border-color 0.2s; position: relative; }
.stat-card:hover { border-color: var(--primary); }
.stat-num { font-size: 26px; font-weight: 800; color: #fff; line-height: 1.1; }
.stat-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
.stat-key { font-size: 10px; font-family: monospace; color: var(--text-muted); background: rgba(255,255,255,0.05); padding: 2px 6px; border-radius: 3px; margin-top: 8px; display: inline-block; }
.stat-actions { position: absolute; top: 12px; right: 12px; display: flex; gap: 4px; }

/* Form card */
.form-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; margin-bottom: 24px; }
.form-card-header { padding: 16px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; gap: 10px; }
.form-card-header h4 { font-size: 14px; font-weight: 600; color: #fff; margin: 0; }
.form-card-header i { color: var(--primary); }
.form-card-body { padding: 20px; }
.form-card-footer { padding: 14px 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 10px; background: rgba(0,0,0,0.15); }

/* Form fields */
.hs-field { margin-bottom: 16px; }
.hs-field label { display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
.hs-field label .req { color: var(--danger); }
.hs-input { width: 100%; padding: 10px 14px; background: var(--bg-dark); border: 1px solid var(--border-color); border-radius: 6px; color: #fff; font-size: 13px; font-family: inherit; transition: border-color 0.2s; }
.hs-input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(36,202,161,0.1); }
.hs-input::placeholder { color: rgba(255,255,255,0.25); }
.hs-textarea { resize: vertical; min-height: 80px; }
.hs-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; cursor: pointer; }
.hs-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.hs-help { font-size: 11px; color: var(--text-muted); margin-top: 4px; }
.hs-divider { height: 1px; background: var(--border-color); margin: 20px 0; }

/* File input */
.hs-file-wrap { position: relative; }
.hs-file-wrap input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; }
.hs-file-label { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: var(--bg-dark); border: 2px dashed var(--border-color); border-radius: 6px; color: var(--text-muted); font-size: 13px; cursor: pointer; transition: border-color 0.2s; }
.hs-file-wrap:hover .hs-file-label { border-color: var(--primary); color: var(--primary); }
.hs-file-label i { font-size: 18px; }

/* Preview */
.hs-img-preview { width: 100%; max-width: 300px; border-radius: 6px; margin-top: 10px; display: none; }

/* Buttons */
.btn-hs { padding: 8px 18px; border-radius: 6px; font-size: 13px; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
.btn-hs-primary { background: var(--primary); color: #fff; }
.btn-hs-primary:hover { opacity: 0.9; }
.btn-hs-cancel { background: var(--bg-dark); color: var(--text-muted); border: 1px solid var(--border-color); }
.btn-hs-cancel:hover { color: #fff; }
.btn-hs-danger { background: rgba(239,68,68,0.1); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }
.btn-hs-danger:hover { background: rgba(239,68,68,0.2); }
.btn-hs-warning { background: rgba(255,193,7,0.1); color: #ffc107; border: 1px solid rgba(255,193,7,0.2); }
.btn-hs-warning:hover { background: rgba(255,193,7,0.2); }
.btn-hs-edit { background: rgba(36,202,161,0.1); color: var(--primary); border: 1px solid rgba(36,202,161,0.2); }
.btn-hs-edit:hover { background: rgba(36,202,161,0.2); }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="font-weight: 600; color: #fff; margin: 0;"><i class="fa-solid fa-images" style="color: var(--primary);"></i> Hero Slider Management</h2>
        <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">Manage hero slides and the stats bar displayed at the bottom of the homepage slider.</p>
    </div>
    <a href="{{ url('/') }}" target="_blank" class="btn-hs btn-hs-edit"><i class="fa-solid fa-eye"></i> Preview</a>
</div>

{{-- ==================== ADD SLIDE FORM ==================== --}}
<div class="form-card" id="addSlideForm">
    <div class="form-card-header">
        <i class="fa-solid fa-plus-circle"></i>
        <h4>Add New Slide</h4>
    </div>
    <form action="{{ route('admin.hero-slider.slide.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-card-body">
            <div class="hs-row">
                <div class="hs-field">
                    <label>Badge / Subtitle <span class="req">*</span></label>
                    <input type="text" name="subtitle" class="hs-input" placeholder="e.g. TexEurop Group" required>
                </div>
                <div class="hs-field">
                    <label>Button Text <span class="req">*</span></label>
                    <input type="text" name="button_text" class="hs-input" placeholder="e.g. Explore Division" required>
                </div>
            </div>
            <div class="hs-field">
                <label>Slide Title <span class="req">*</span></label>
                <input type="text" name="title" class="hs-input" placeholder="e.g. 30+ Years of Excellence" required>
            </div>
            <div class="hs-field">
                <label>Description</label>
                <textarea name="description" class="hs-input hs-textarea" placeholder="Brief description for this slide..."></textarea>
            </div>
            <div class="hs-field">
                <label>Target Link <span class="req">*</span></label>
                <input type="text" name="link" class="hs-input" placeholder="e.g. /industry or /sustainability" required>
            </div>
            <div class="hs-row">
                <div class="hs-field">
                    <label>Slide Image <span class="req">*</span></label>
                    <div class="hs-file-wrap">
                        <input type="file" name="image" accept="image/*" required onchange="previewImage(this, 'addImgPreview')">
                        <div class="hs-file-label">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Choose image (1920×800 recommended)</span>
                        </div>
                    </div>
                    <img id="addImgPreview" class="hs-img-preview" alt="Preview">
                </div>
                <div class="hs-field">
                    <label>Display Order</label>
                    <input type="number" name="order" class="hs-input" value="{{ $slides->count() }}" min="0">
                    <div class="hs-help">Lower numbers appear first.</div>
                </div>
            </div>
            <div class="hs-row">
                <div class="hs-field">
                    <label>Status</label>
                    <select name="status" class="hs-input hs-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="hs-field"></div>
            </div>
        </div>
        <div class="form-card-footer">
            <button type="reset" class="btn-hs btn-hs-cancel"><i class="fa-solid fa-rotate-left"></i> Reset</button>
            <button type="submit" class="btn-hs btn-hs-primary"><i class="fa-solid fa-save"></i> Save Slide</button>
        </div>
    </form>
</div>

{{-- ==================== SLIDES LIST ==================== --}}
<div class="hs-section">
    <div class="hs-header">
        <div class="hs-title"><i class="fa-solid fa-layer-group"></i> Hero Slides <span class="hs-count">({{ $slides->count() }})</span></div>
    </div>

    @if($slides->isEmpty())
        <div style="text-align: center; padding: 50px 20px; color: var(--text-muted);">
            <i class="fa-solid fa-images" style="font-size: 40px; opacity: 0.2; margin-bottom: 12px; display: block;"></i>
            No slides yet. Add your first hero slide above.
        </div>
    @else
        @foreach($slides as $slide)
        <div class="slide-card">
            @if($slide->image)
                <img src="{{ asset('storage/' . $slide->image) }}" alt="{{ $slide->title }}" class="slide-thumb">
            @else
                <div class="slide-thumb" style="display:flex;align-items:center;justify-content:center;">
                    <i class="fa-solid fa-image" style="font-size:24px;opacity:0.15;"></i>
                </div>
            @endif
            <div class="slide-info">
                <div class="slide-title">
                    {{ $slide->title ?: 'Untitled Slide' }}
                    <span class="badge {{ $slide->status === 'active' ? 'badge-active' : 'badge-inactive' }}">{{ $slide->status }}</span>
                </div>
                @if($slide->subtitle)
                    <div style="font-size:13px;color:var(--primary);margin-top:2px;">{{ $slide->subtitle }}</div>
                @endif
                @if($slide->description)
                    <div class="slide-desc">{{ Str::limit($slide->description, 150) }}</div>
                @endif
                <div class="slide-meta">
                    <span><i class="fa-solid fa-link"></i> {{ $slide->link ?: 'No link' }}</span>
                    <span><i class="fa-solid fa-arrow-down"></i> Order: {{ $slide->order }}</span>
                    @if($slide->button_text)
                        <span><i class="fa-solid fa-hand-pointer"></i> {{ $slide->button_text }}</span>
                    @endif
                </div>
            </div>
            <div class="slide-actions">
                <button class="btn-hs btn-hs-edit edit-slide-btn" title="Edit"
                    data-id="{{ $slide->id }}"
                    data-title="{{ htmlspecialchars($slide->title) }}"
                    data-subtitle="{{ htmlspecialchars($slide->subtitle) }}"
                    data-description="{{ htmlspecialchars($slide->description) }}"
                    data-button_text="{{ htmlspecialchars($slide->button_text) }}"
                    data-link="{{ htmlspecialchars($slide->link) }}"
                    data-order="{{ $slide->order }}"
                    data-status="{{ $slide->status }}"
                    data-image="{{ $slide->image ? asset('storage/' . $slide->image) : '' }}">
                    <i class="fa-solid fa-pen"></i>
                </button>
                <form action="{{ route('admin.hero-slider.slide.toggle', $slide->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-hs btn-hs-warning" title="Toggle Status">
                        <i class="fa-solid fa-toggle-{{ $slide->status === 'active' ? 'on' : 'off' }}"></i>
                    </button>
                </form>
                <form action="{{ route('admin.hero-slider.slide.destroy', $slide->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-hs btn-hs-danger" onclick="return confirm('Delete this slide permanently?');" title="Delete">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    @endif
</div>

{{-- ==================== EDIT SLIDE FORM (hidden by default) ==================== --}}
<div class="form-card" id="editSlideCard" style="display:none; border-color: var(--primary);">
    <div class="form-card-header" style="background: rgba(36,202,161,0.05);">
        <i class="fa-solid fa-pen-to-square"></i>
        <h4>Edit Slide</h4>
    </div>
    <form id="editSlideForm" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-card-body">
            <div class="hs-row">
                <div class="hs-field">
                    <label>Badge / Subtitle <span class="req">*</span></label>
                    <input type="text" name="subtitle" id="edit_subtitle" class="hs-input" required>
                </div>
                <div class="hs-field">
                    <label>Button Text <span class="req">*</span></label>
                    <input type="text" name="button_text" id="edit_button_text" class="hs-input" required>
                </div>
            </div>
            <div class="hs-field">
                <label>Slide Title <span class="req">*</span></label>
                <input type="text" name="title" id="edit_title" class="hs-input" required>
            </div>
            <div class="hs-field">
                <label>Description</label>
                <textarea name="description" id="edit_description" class="hs-input hs-textarea"></textarea>
            </div>
            <div class="hs-field">
                <label>Target Link <span class="req">*</span></label>
                <input type="text" name="link" id="edit_link" class="hs-input" required>
            </div>
            <div class="hs-row">
                <div class="hs-field">
                    <label>Current Image</label>
                    <img id="editCurrentImg" class="hs-img-preview" style="display:block;" alt="Current">
                    <div class="hs-divider"></div>
                    <label>Replace Image (optional)</label>
                    <div class="hs-file-wrap">
                        <input type="file" name="image" accept="image/*" onchange="previewImage(this, 'editImgPreview')">
                        <div class="hs-file-label">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span>Choose new image</span>
                        </div>
                    </div>
                    <img id="editImgPreview" class="hs-img-preview" alt="New preview">
                </div>
                <div class="hs-field">
                    <label>Display Order</label>
                    <input type="number" name="order" id="edit_order" class="hs-input" min="0">
                    <div class="hs-help">Lower numbers appear first.</div>
                    <div class="hs-divider"></div>
                    <label>Status</label>
                    <select name="status" id="edit_status" class="hs-input hs-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="form-card-footer">
            <button type="button" class="btn-hs btn-hs-cancel" onclick="closeEditSlide()"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="submit" class="btn-hs btn-hs-primary"><i class="fa-solid fa-save"></i> Update Slide</button>
        </div>
    </form>
</div>

{{-- ==================== ADD STAT FORM ==================== --}}
<div class="form-card" id="addStatForm">
    <div class="form-card-header">
        <i class="fa-solid fa-plus-circle"></i>
        <h4>Add New Stat</h4>
    </div>
    <form action="{{ route('admin.hero-slider.stat.store') }}" method="POST">
        @csrf
        <div class="form-card-body">
            <div class="hs-row">
                <div class="hs-field">
                    <label>Stat Value <span class="req">*</span></label>
                    <input type="text" name="title" class="hs-input" placeholder="e.g. $38.7B" required>
                    <div class="hs-help">The big number shown on the stat card.</div>
                </div>
                <div class="hs-field">
                    <label>Stat Label</label>
                    <input type="text" name="content" class="hs-input" placeholder="e.g. Annual Exports">
                </div>
            </div>
            <div class="hs-row">
                <div class="hs-field">
                    <label>Unique Key <span class="req">*</span></label>
                    <input type="text" name="key" class="hs-input" placeholder="e.g. stat_annual_exports" required>
                    <div class="hs-help">Lowercase, underscores only. Must be unique.</div>
                </div>
                <div class="hs-field">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" class="hs-input" value="{{ $stats->count() }}" min="0">
                </div>
            </div>
        </div>
        <div class="form-card-footer">
            <button type="reset" class="btn-hs btn-hs-cancel"><i class="fa-solid fa-rotate-left"></i> Reset</button>
            <button type="submit" class="btn-hs btn-hs-primary"><i class="fa-solid fa-save"></i> Save Stat</button>
        </div>
    </form>
</div>

{{-- ==================== STATS LIST ==================== --}}
<div class="hs-section">
    <div class="hs-header">
        <div class="hs-title"><i class="fa-solid fa-chart-simple"></i> Stats Bar <span class="hs-count">({{ $stats->count() }})</span></div>
    </div>

    @if($stats->isEmpty())
        <div style="text-align: center; padding: 50px 20px; color: var(--text-muted);">
            <i class="fa-solid fa-chart-simple" style="font-size: 40px; opacity: 0.2; margin-bottom: 12px; display: block;"></i>
            No stats yet. Add stats for the hero slider bar above.
        </div>
    @else
        <div class="stats-grid">
            @foreach($stats as $stat)
            <div class="stat-card">
                <div class="stat-actions">
                    <button class="btn-hs btn-hs-edit edit-stat-btn" title="Edit"
                        data-id="{{ $stat->id }}"
                        data-key="{{ $stat->key }}"
                        data-title="{{ htmlspecialchars($stat->title) }}"
                        data-content="{{ htmlspecialchars($stat->content) }}"
                        data-sort_order="{{ $stat->sort_order }}"
                        data-is_active="{{ $stat->is_active ? '1' : '0' }}">
                        <i class="fa-solid fa-pen" style="font-size:11px;"></i>
                    </button>
                    <form action="{{ route('admin.hero-slider.stat.destroy', $stat->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-hs btn-hs-danger" onclick="return confirm('Delete this stat?');" title="Delete">
                            <i class="fa-solid fa-trash" style="font-size:11px;"></i>
                        </button>
                    </form>
                </div>
                <div class="stat-num">{{ $stat->title }}</div>
                <div class="stat-label">{{ $stat->content }}</div>
                <div class="stat-key">{{ $stat->key }}</div>
                <div style="margin-top:6px;">
                    <span class="badge {{ $stat->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $stat->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ==================== EDIT STAT FORM (hidden by default) ==================== --}}
<div class="form-card" id="editStatCard" style="display:none; border-color: var(--primary);">
    <div class="form-card-header" style="background: rgba(36,202,161,0.05);">
        <i class="fa-solid fa-pen-to-square"></i>
        <h4>Edit Stat</h4>
    </div>
    <form id="editStatForm" method="POST">
        @csrf @method('PUT')
        <div class="form-card-body">
            <div class="hs-row">
                <div class="hs-field">
                    <label>Stat Value <span class="req">*</span></label>
                    <input type="text" name="title" id="edit_stat_title" class="hs-input" required>
                </div>
                <div class="hs-field">
                    <label>Stat Label</label>
                    <input type="text" name="content" id="edit_stat_content" class="hs-input">
                </div>
            </div>
            <div class="hs-row">
                <div class="hs-field">
                    <label>Unique Key <span class="req">*</span></label>
                    <input type="text" name="key" id="edit_stat_key" class="hs-input" required>
                </div>
                <div class="hs-field">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" id="edit_stat_sort_order" class="hs-input" min="0">
                </div>
            </div>
            <div class="hs-field" style="max-width:200px;">
                <label>Status</label>
                <select name="is_active" id="edit_stat_is_active" class="hs-input hs-select">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <div class="form-card-footer">
            <button type="button" class="btn-hs btn-hs-cancel" onclick="closeEditStat()"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="submit" class="btn-hs btn-hs-primary"><i class="fa-solid fa-save"></i> Update Stat</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Slide — scroll to form and populate
    document.querySelectorAll('.edit-slide-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var card = document.getElementById('editSlideCard');
            document.getElementById('editSlideForm').action = '/admin/hero-slider/slides/' + this.dataset.id;
            document.getElementById('edit_title').value = this.dataset.title || '';
            document.getElementById('edit_subtitle').value = this.dataset.subtitle || '';
            document.getElementById('edit_description').value = this.dataset.description || '';
            document.getElementById('edit_button_text').value = this.dataset.button_text || '';
            document.getElementById('edit_link').value = this.dataset.link || '';
            document.getElementById('edit_order').value = this.dataset.order || 0;
            document.getElementById('edit_status').value = this.dataset.status || 'active';
            var img = document.getElementById('editCurrentImg');
            if (this.dataset.image) { img.src = this.dataset.image; img.style.display = 'block'; }
            else { img.style.display = 'none'; }
            document.getElementById('editImgPreview').style.display = 'none';
            card.style.display = 'block';
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Edit Stat — scroll to form and populate
    document.querySelectorAll('.edit-stat-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var card = document.getElementById('editStatCard');
            document.getElementById('editStatForm').action = '/admin/hero-slider/stats/' + this.dataset.id;
            document.getElementById('edit_stat_title').value = this.dataset.title || '';
            document.getElementById('edit_stat_content').value = this.dataset.content || '';
            document.getElementById('edit_stat_key').value = this.dataset.key || '';
            document.getElementById('edit_stat_sort_order').value = this.dataset.sort_order || 0;
            document.getElementById('edit_stat_is_active').value = this.dataset.is_active || '1';
            card.style.display = 'block';
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});

function closeEditSlide() {
    document.getElementById('editSlideCard').style.display = 'none';
}
function closeEditStat() {
    document.getElementById('editStatCard').style.display = 'none';
}
function previewImage(input, previewId) {
    var preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
