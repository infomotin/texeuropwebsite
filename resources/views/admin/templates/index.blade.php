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

/* Section Builder */
.section-builder-list { display: flex; flex-direction: column; gap: 6px; max-height: 420px; overflow-y: auto; padding-right: 5px; }
.section-builder-list::-webkit-scrollbar { width: 4px; }
.section-builder-list::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 2px; }
.section-builder-row { display: grid; grid-template-columns: 24px 1fr 50px 90px 70px 70px 36px; align-items: center; gap: 8px; padding: 10px 12px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 6px; transition: all 0.2s; }
.section-builder-row:hover { border-color: var(--primary); }
.section-builder-row .drag-handle { cursor: grab; color: var(--text-muted); font-size: 14px; text-align: center; }
.section-builder-row .drag-handle:active { cursor: grabbing; }
.section-builder-row .sec-label { font-size: 13px; color: #fff; font-weight: 500; }
.section-builder-row input[type="text"],
.section-builder-row input[type="number"] { background: var(--bg-dark); border: 1px solid var(--border-color); color: var(--text-main); border-radius: 4px; padding: 5px 8px; font-size: 12px; width: 100%; }
.section-builder-row select { background: var(--bg-dark); border: 1px solid var(--border-color); color: var(--text-main); border-radius: 4px; padding: 5px 6px; font-size: 11px; width: 100%; }
.toggle-switch { position: relative; width: 36px; height: 20px; display: inline-block; }
.toggle-switch input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; cursor: pointer; inset: 0; background: var(--border-color); border-radius: 20px; transition: 0.3s; }
.toggle-slider::before { content: ''; position: absolute; height: 14px; width: 14px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: 0.3s; }
.toggle-switch input:checked + .toggle-slider { background: var(--primary); }
.toggle-switch input:checked + .toggle-slider::before { transform: translateX(16px); }
.btn-remove-section { background: none; border: none; color: var(--danger); cursor: pointer; font-size: 14px; padding: 4px; border-radius: 4px; transition: 0.2s; }
.btn-remove-section:hover { background: rgba(239,68,68,0.15); }
.builder-header { display: grid; grid-template-columns: 24px 1fr 50px 90px 70px 70px 36px; gap: 8px; padding: 0 12px 8px; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
.builder-header span:first-child { text-align: center; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Homepage Layout Templates</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Save, activate, and manage homepage layout configurations. Switch layouts instantly.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <button onclick="document.getElementById('createTemplateModal').classList.add('active')" class="btn btn-primary" style="background: #6366f1;">
            <i class="fa-solid fa-wand-magic-sparkles"></i> Create New Template
        </button>
        <button onclick="document.getElementById('saveTemplateModal').classList.add('active')" class="btn btn-primary">
            <i class="fa-solid fa-copy"></i> Save Current as Template
        </button>
    </div>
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
                @if($template->is_active)
                    <form action="{{ route('admin.templates.deactivate', $template->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-warning" style="width: 100%;" onclick="return confirm('Deactivate this template? All homepage sections will be disabled.');">
                            <i class="fa-solid fa-power-off"></i> Deactivate
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.templates.activate', $template->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width: 100%;" onclick="return confirm('Activate this template? This will replace current sections.');">
                            <i class="fa-solid fa-check"></i> Activate
                        </button>
                    </form>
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

<!-- Create New Template Modal -->
<div class="modal-overlay" id="createTemplateModal">
    <div class="modal-content" style="max-width: 700px;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid var(--border-color);">
            <h3 style="font-weight: 600; color: #fff;"><i class="fa-solid fa-wand-magic-sparkles" style="color: #6366f1;"></i> Create New Template</h3>
            <button onclick="document.getElementById('createTemplateModal').classList.remove('active')" style="background: none; border: none; color: var(--text-muted); font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('admin.templates.storeCustom') }}" method="POST" id="createTemplateForm">
            @csrf
            <div style="padding: 20px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label class="form-label">Template Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Product Focus Layout" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Brief description of this layout...">
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <label class="form-label" style="margin: 0; font-weight: 600;">Section Layout</label>
                    <button type="button" onclick="addAllSections()" class="btn btn-sm" style="background: var(--bg-card); color: var(--text-muted); border: 1px solid var(--border-color); font-size: 11px; padding: 4px 10px;">
                        <i class="fa-solid fa-plus"></i> Add All Sections
                    </button>
                </div>

                <div class="builder-header">
                    <span><i class="fa-solid fa-grip-vertical"></i></span>
                    <span>Section</span>
                    <span>On</span>
                    <span>Background</span>
                    <span>Pad Top</span>
                    <span>Pad Bot</span>
                    <span></span>
                </div>

                <div class="section-builder-list" id="sectionBuilderList">
                    <!-- Sections will be added dynamically -->
                </div>

                <div style="margin-top: 15px; padding: 12px; background: var(--bg-card); border-radius: 6px; border: 1px dashed var(--border-color); text-align: center;">
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 8px;">Add a section to your template</p>
                    <select id="addSectionSelect" style="background: var(--bg-dark); border: 1px solid var(--border-color); color: var(--text-main); border-radius: 4px; padding: 6px 12px; font-size: 12px; min-width: 250px;">
                        <option value="">-- Select a section --</option>
                        @foreach($availableSections as $key => $title)
                            <option value="{{ $key }}" data-title="{{ $title }}">{{ $title }}</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="addSelectedSection()" class="btn btn-primary btn-sm" style="margin-left: 8px; padding: 6px 14px;">
                        <i class="fa-solid fa-plus"></i> Add
                    </button>
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; padding: 15px 20px; border-top: 1px solid var(--border-color);">
                <button type="button" onclick="document.getElementById('createTemplateModal').classList.remove('active')" class="btn btn-secondary" style="background: var(--border-color);">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: #6366f1;"><i class="fa-solid fa-floppy-disk"></i> Create Template</button>
            </div>
        </form>
    </div>
</div>

<!-- Save Current as Template Modal -->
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

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
const availableSections = @json($availableSections);
let addedKeys = [];
let sortCounter = 0;

function addSectionRow(key, title, isActive, bgType, padTop, padBottom) {
    if (addedKeys.includes(key)) return;
    addedKeys.push(key);
    sortCounter++;

    const list = document.getElementById('sectionBuilderList');
    const row = document.createElement('div');
    row.className = 'section-builder-row';
    row.setAttribute('data-key', key);
    row.innerHTML = `
        <span class="drag-handle" title="Drag to reorder"><i class="fa-solid fa-grip-vertical"></i></span>
        <span class="sec-label">${title}</span>
        <label class="toggle-switch">
            <input type="checkbox" name="section_active[]" value="${key}" ${isActive ? 'checked' : ''}>
            <span class="toggle-slider"></span>
        </label>
        <select name="section_bg[${key}]">
            <option value="default" ${bgType === 'default' ? 'selected' : ''}>Default</option>
            <option value="alt" ${bgType === 'alt' ? 'selected' : ''}>Alt</option>
            <option value="dark" ${bgType === 'dark' ? 'selected' : ''}>Dark</option>
        </select>
        <input type="number" name="section_pt[${key}]" value="${padTop}" min="0" max="200" step="10">
        <input type="number" name="section_pb[${key}]" value="${padBottom}" min="0" max="200" step="10">
        <button type="button" class="btn-remove-section" onclick="removeSection('${key}')" title="Remove"><i class="fa-solid fa-xmark"></i></button>
    `;

    // Hidden inputs for key and title
    const hiddenKey = document.createElement('input');
    hiddenKey.type = 'hidden';
    hiddenKey.name = 'section_key[]';
    hiddenKey.value = key;
    row.appendChild(hiddenKey);

    const hiddenTitle = document.createElement('input');
    hiddenTitle.type = 'hidden';
    hiddenTitle.name = `section_title[${key}]`;
    hiddenTitle.value = title;
    row.appendChild(hiddenTitle);

    list.appendChild(row);
    updateSelectOptions();
}

function addSelectedSection() {
    const sel = document.getElementById('addSectionSelect');
    const key = sel.value;
    if (!key) return;
    const title = sel.options[sel.selectedIndex].getAttribute('data-title');
    addSectionRow(key, title, true, 'default', '100', '100');
    sel.value = '';
}

function addAllSections() {
    for (const [key, title] of Object.entries(availableSections)) {
        addSectionRow(key, title, true, 'default', '100', '100');
    }
}

function removeSection(key) {
    const row = document.querySelector(`.section-builder-row[data-key="${key}"]`);
    if (row) row.remove();
    addedKeys = addedKeys.filter(k => k !== key);
    updateSelectOptions();
}

function updateSelectOptions() {
    const sel = document.getElementById('addSectionSelect');
    for (const opt of sel.options) {
        if (opt.value === '') continue;
        opt.disabled = addedKeys.includes(opt.value);
    }
}

// Init SortableJS on the builder list
document.addEventListener('DOMContentLoaded', function() {
    const list = document.getElementById('sectionBuilderList');
    if (list) {
        new Sortable(list, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function() {
                // Update hidden section_key[] inputs to match new order
                const rows = list.querySelectorAll('.section-builder-row');
                const container = list;
                // Remove existing hidden key inputs and re-add in new order
                rows.forEach(row => {
                    const key = row.getAttribute('data-key');
                    let hiddenInput = row.querySelector('input[name="section_key[]"]');
                    if (hiddenInput) hiddenInput.remove();
                    const newHidden = document.createElement('input');
                    newHidden.type = 'hidden';
                    newHidden.name = 'section_key[]';
                    newHidden.value = key;
                    row.appendChild(newHidden);
                });
            }
        });
    }
});
</script>
@endsection
