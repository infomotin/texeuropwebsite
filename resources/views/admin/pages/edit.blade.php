@extends('layouts/admin')

@section('title', 'Edit Page')

@section('styles')
<style>
    /* Layout Selector */
    .layout-selector {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }
    .layout-option {
        flex: 1;
        min-width: 120px;
        max-width: 180px;
        padding: 16px;
        border: 2px solid var(--border-color);
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.25s;
        background: var(--bg-card);
    }
    .layout-option:hover {
        border-color: var(--primary);
        background: rgba(36, 202, 161, 0.05);
    }
    .layout-option.active {
        border-color: var(--primary);
        background: rgba(36, 202, 161, 0.1);
        box-shadow: 0 0 0 3px rgba(36, 202, 161, 0.15);
    }
    .layout-option .layout-preview {
        display: flex;
        gap: 4px;
        height: 50px;
        margin-bottom: 10px;
    }
    .layout-option .layout-preview .col {
        background: var(--primary);
        border-radius: 3px;
        opacity: 0.7;
    }
    .layout-option.active .layout-preview .col {
        opacity: 1;
    }
    .layout-option .layout-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
    }
    .layout-option.active .layout-label {
        color: var(--primary);
    }

    /* Builder 3-column layout */
    .page-builder-wrapper {
        display: grid;
        grid-template-columns: 240px 1fr 340px;
        gap: 0;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        overflow: hidden;
        min-height: 600px;
        background: var(--bg-dark);
    }

    /* Elements Palette (left) */
    .elements-palette {
        background: var(--bg-card);
        border-right: 1px solid var(--border-color);
        padding: 16px;
        overflow-y: auto;
        max-height: 70vh;
    }
    .palette-title {
        font-size: 11px;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 1px;
        margin-bottom: 12px;
        font-weight: 600;
    }
    .palette-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: var(--bg-dark);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        margin-bottom: 8px;
        cursor: grab;
        font-size: 12px;
        font-weight: 500;
        color: var(--text-main);
        transition: all 0.2s;
        user-select: none;
    }
    .palette-item:hover {
        border-color: var(--primary);
        background: rgba(36, 202, 161, 0.05);
        transform: translateX(3px);
    }
    .palette-item:active {
        cursor: grabbing;
        opacity: 0.7;
    }
    .palette-item i {
        width: 20px;
        text-align: center;
        font-size: 14px;
    }
    .palette-divider {
        height: 1px;
        background: var(--border-color);
        margin: 12px 0;
    }

    /* Canvas / Drop Zones (center) */
    .builder-canvas-area {
        padding: 20px;
        overflow-y: auto;
        max-height: 70vh;
        background: var(--bg-darker);
    }
    .drop-zone {
        min-height: 80px;
        border: 2px dashed var(--border-color);
        border-radius: 8px;
        padding: 12px;
        transition: all 0.25s;
        margin-bottom: 12px;
        position: relative;
    }
    .drop-zone.dragover {
        border-color: var(--primary);
        background: rgba(36, 202, 161, 0.05);
        box-shadow: inset 0 0 20px rgba(36, 202, 161, 0.05);
    }
    .drop-zone-label {
        text-align: center;
        color: var(--text-muted);
        font-size: 11px;
        padding: 20px 0;
        pointer-events: none;
    }
    .zone-element {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }
    .zone-element:hover {
        border-color: var(--secondary);
    }
    .zone-element.selected {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(36, 202, 161, 0.2);
    }
    .zone-element-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
    }
    .zone-element-type {
        font-size: 10px;
        text-transform: uppercase;
        color: var(--primary);
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .zone-element-actions {
        display: flex;
        gap: 4px;
    }
    .zone-element-actions button {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 2px 5px;
        font-size: 11px;
        border-radius: 3px;
        transition: all 0.15s;
    }
    .zone-element-actions button:hover {
        background: var(--bg-input);
        color: var(--danger);
    }
    .zone-element-actions button.move-btn:hover {
        color: var(--primary);
    }
    .zone-element-summary {
        font-size: 12px;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Properties Panel (right) */
    .properties-panel {
        background: var(--bg-card);
        border-left: 1px solid var(--border-color);
        padding: 16px;
        overflow-y: auto;
        max-height: 70vh;
    }
    .props-empty {
        text-align: center;
        padding: 40px 16px;
        color: var(--text-muted);
        font-size: 13px;
    }
    .props-empty i {
        font-size: 28px;
        margin-bottom: 10px;
        display: block;
        opacity: 0.5;
    }
    .prop-section {
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border-color);
    }
    .prop-section:last-child {
        border-bottom: none;
    }
    .prop-section-title {
        font-size: 10px;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 1px;
        margin-bottom: 10px;
        font-weight: 600;
    }
    .prop-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 8px;
    }
    .prop-row.full {
        grid-template-columns: 1fr;
    }
    .prop-label {
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 4px;
        font-weight: 500;
    }
    .prop-input {
        width: 100%;
        background: var(--bg-input);
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 7px 10px;
        color: #fff;
        font-size: 12px;
        font-family: inherit;
        transition: border-color 0.2s;
    }
    .prop-input:focus {
        outline: none;
        border-color: var(--primary);
    }
    select.prop-input {
        cursor: pointer;
    }
    textarea.prop-input {
        resize: vertical;
        min-height: 60px;
    }
    .prop-color-wrap {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .prop-color-wrap input[type="color"] {
        width: 32px;
        height: 32px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        cursor: pointer;
        padding: 2px;
        background: var(--bg-input);
    }
    .prop-color-wrap .prop-input {
        flex: 1;
    }

    /* Live Preview Panel */
    .preview-panel {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }
    .preview-header {
        background: var(--bg-card);
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border-color);
    }
    .preview-header-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .preview-body {
        padding: 0;
        min-height: 200px;
        font-family: 'Open Sans', sans-serif;
        color: #333;
        font-size: 14px;
    }
    .preview-body .prev-banner {
        padding: 40px 20px;
        text-align: center;
        color: #fff;
    }
    .preview-body .prev-banner h2 {
        font-family: 'Montserrat', sans-serif;
        font-size: 24px;
        margin-bottom: 8px;
    }
    .preview-body .prev-banner p {
        font-size: 14px;
        opacity: 0.9;
    }
    .preview-body .prev-content {
        padding: 16px 20px;
    }
    .preview-body .prev-content h3 {
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
        margin-bottom: 8px;
        color: #003849;
    }
    .preview-body .prev-box {
        margin: 12px 0;
        padding: 16px;
        border-radius: 6px;
    }
    .preview-body .prev-image {
        max-width: 100%;
        border-radius: 4px;
    }
    .preview-body .prev-table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
        font-size: 13px;
    }
    .preview-body .prev-table th,
    .preview-body .prev-table td {
        border: 1px solid #ddd;
        padding: 8px 12px;
        text-align: left;
    }
    .preview-body .prev-table th {
        background: #f5f5f5;
        font-weight: 600;
    }
    .preview-body .prev-divider {
        border: none;
        border-top: 1px solid #ddd;
        margin: 16px 0;
    }
    .preview-body .prev-spacer {
        height: 40px;
    }
    .preview-body .prev-btn {
        display: inline-block;
        padding: 10px 24px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        margin: 8px 0;
    }
    .preview-empty {
        text-align: center;
        padding: 40px 20px;
        color: #999;
        font-size: 13px;
    }

    /* Page Config */
    .page-config-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .config-full {
        grid-column: 1 / -1;
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 20px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Page: {{ $page->title }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Select a layout, drag elements into zones, configure properties, and see a live preview.</p>
</div>

<form id="page-form" action="{{ route('admin.pages.update', $page->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="content_layout" id="content_layout_input" value="[]">
    <input type="hidden" name="selected_layout" id="selected_layout_input" value="{{ $page->selected_layout ?? '1col' }}">

    <!-- STEP 1: Layout Selector -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-table-cells-large" style="color:var(--primary);margin-right:8px;"></i> Step 1: Choose Page Layout</span>
        </div>
        <div class="card-body">
            <div class="layout-selector" id="layoutSelector">
                @php $currentLayout = $page->selected_layout ?? '1col'; @endphp
                <div class="layout-option {{ $currentLayout==='1col'?'active':'' }}" data-layout="1col" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:1;"></div></div>
                    <div class="layout-label">1 Column</div>
                </div>
                <div class="layout-option {{ $currentLayout==='2col'?'active':'' }}" data-layout="2col" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:1;"></div><div class="col" style="flex:1;"></div></div>
                    <div class="layout-label">2 Columns</div>
                </div>
                <div class="layout-option {{ $currentLayout==='3col'?'active':'' }}" data-layout="3col" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:1;"></div><div class="col" style="flex:1;"></div><div class="col" style="flex:1;"></div></div>
                    <div class="layout-label">3 Columns</div>
                </div>
                <div class="layout-option {{ $currentLayout==='3row'?'active':'' }}" data-layout="3row" onclick="selectLayout(this)">
                    <div class="layout-preview" style="flex-direction:column;"><div class="col" style="flex:1;"></div><div class="col" style="flex:1;"></div><div class="col" style="flex:1;"></div></div>
                    <div class="layout-label">3 Rows</div>
                </div>
                <div class="layout-option {{ $currentLayout==='2col-1-2'?'active':'' }}" data-layout="2col-1-2" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:1;"></div><div class="col" style="flex:2;"></div></div>
                    <div class="layout-label">1:2 Split</div>
                </div>
                <div class="layout-option {{ $currentLayout==='2col-2-1'?'active':'' }}" data-layout="2col-2-1" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:2;"></div><div class="col" style="flex:1;"></div></div>
                    <div class="layout-label">2:1 Split</div>
                </div>
                <div class="layout-option {{ $currentLayout==='canvas'?'active':'' }}" data-layout="canvas" onclick="selectLayout(this)">
                    <div class="layout-preview"><div class="col" style="flex:1;border:2px dashed var(--text-muted);background:transparent;"></div></div>
                    <div class="layout-label">Free Canvas</div>
                </div>
            </div>
        </div>
    </div>

    <!-- STEP 2 & 3 & 4: Builder + Properties + Preview -->
    <div class="page-builder-wrapper" id="builderWrapper">
        <!-- Left: Elements Palette -->
        <div class="elements-palette">
            <div class="palette-title">Elements</div>
            <div class="palette-item" draggable="true" data-type="content_block">
                <i class="fa-solid fa-align-left" style="color:var(--primary);"></i> Content Block
            </div>
            <div class="palette-item" draggable="true" data-type="banner">
                <i class="fa-solid fa-rectangle-ad" style="color:#f59e0b;"></i> Banner
            </div>
            <div class="palette-item" draggable="true" data-type="slider">
                <i class="fa-solid fa-images" style="color:#10b981;"></i> Image Slider
            </div>
            <div class="palette-item" draggable="true" data-type="description">
                <i class="fa-solid fa-file-lines" style="color:#6366f1;"></i> Description
            </div>
            <div class="palette-item" draggable="true" data-type="show_more">
                <i class="fa-solid fa-chevron-down" style="color:#8b5cf6;"></i> Show More
            </div>
            <div class="palette-item" draggable="true" data-type="button_design">
                <i class="fa-solid fa-hand-pointer" style="color:#ec4899;"></i> Button
            </div>
            <div class="palette-item" draggable="true" data-type="detail_images">
                <i class="fa-solid fa-images" style="color:#14b8a6;"></i> Detail + Images
            </div>
            <div class="palette-item" draggable="true" data-type="table">
                <i class="fa-solid fa-table" style="color:#f97316;"></i> Table
            </div>
            <div class="palette-divider"></div>
            <div class="palette-item" draggable="true" data-type="box">
                <i class="fa-regular fa-square" style="color:var(--secondary);"></i> Box Card
            </div>
            <div class="palette-item" draggable="true" data-type="image">
                <i class="fa-regular fa-image" style="color:var(--warning);"></i> Image
            </div>
            <div class="palette-item" draggable="true" data-type="video">
                <i class="fa-solid fa-circle-play" style="color:var(--danger);"></i> Video
            </div>
            <div class="palette-item" draggable="true" data-type="link">
                <i class="fa-solid fa-link" style="color:#a855f7;"></i> Hyperlink
            </div>
            <div class="palette-item" draggable="true" data-type="file">
                <i class="fa-solid fa-file-arrow-up" style="color:#06b6d4;"></i> File Download
            </div>
            <div class="palette-divider"></div>
            <div class="palette-item" draggable="true" data-type="divider">
                <i class="fa-solid fa-minus" style="color:#64748b;"></i> Divider
            </div>
            <div class="palette-item" draggable="true" data-type="spacer">
                <i class="fa-solid fa-arrows-up-down" style="color:#94a3b8;"></i> Spacer
            </div>
        </div>

        <!-- Center: Canvas with Drop Zones -->
        <div class="builder-canvas-area" id="canvasArea">
            <div id="dropZones"></div>
        </div>

        <!-- Right: Properties Panel -->
        <div class="properties-panel" id="propertiesPanel">
            <div class="props-empty" id="propsEmpty">
                <i class="fa-solid fa-sliders"></i>
                Click an element in the canvas to edit its properties here.
            </div>
            <div id="propsContent" style="display:none;"></div>
        </div>
    </div>

    <!-- STEP 3: Live Preview -->
    <div class="preview-panel" style="margin-top: 20px;">
        <div class="preview-header">
            <span class="preview-header-title"><i class="fa-solid fa-eye" style="margin-right:6px;"></i> Live Preview</span>
            <span style="font-size:11px;color:var(--text-muted);">Updates as you build</span>
        </div>
        <div class="preview-body" id="previewBody">
            <div class="preview-empty"><i class="fa-solid fa-eye" style="font-size:24px;margin-bottom:8px;display:block;opacity:0.3;"></i> Live preview will appear here as you add elements.</div>
        </div>
    </div>

    <!-- STEP 5: Page Configurations -->
    <div class="card" style="margin-top: 20px;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-gear" style="color:var(--primary);margin-right:8px;"></i> Step 5: Page Configurations</span>
        </div>
        <div class="card-body">
            <div class="page-config-grid">
                <div class="form-group">
                    <label class="form-label">Page Title *</label>
                    <input type="text" name="title" class="form-control" value="{{ $page->title }}" required placeholder="Enter page title...">
                </div>
                <div class="form-group">
                    <label class="form-label">Slug (URL Key)</label>
                    <input type="text" name="slug" class="form-control" value="{{ $page->slug }}" placeholder="auto-generated-from-title">
                </div>
                <div class="form-group">
                    <label class="form-label">Template</label>
                    <select name="template" class="form-control">
                        <option value="default" {{ ($page->template ?? '') === 'default' ? 'selected' : '' }}>Default</option>
                        <option value="full_width" {{ ($page->template ?? '') === 'full_width' ? 'selected' : '' }}>Full Width</option>
                        <option value="sidebar_left" {{ ($page->template ?? '') === 'sidebar_left' ? 'selected' : '' }}>Sidebar Left</option>
                        <option value="sidebar_right" {{ ($page->template ?? '') === 'sidebar_right' ? 'selected' : '' }}>Sidebar Right</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="draft" {{ ($page->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ ($page->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <div class="form-group config-full">
                    <label class="form-label">Meta Description (SEO)</label>
                    <textarea name="meta_description" class="form-control" rows="2" placeholder="Short description for search engines...">{{ $page->meta_description ?? '' }}</textarea>
                </div>
                <div class="form-group config-full">
                    <label class="form-label">Featured Image URL</label>
                    <input type="text" name="featured_image" class="form-control" value="{{ $page->featured_image ?? '' }}" placeholder="Path to featured image...">
                </div>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <a href="{{ route('admin.pages.index') }}" class="btn btn-danger">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Update Page</button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
// =============================================
// STATE
// =============================================
let currentLayout = '{{ $page->selected_layout ?? "1col" }}';
let zones = {};
let selectedZoneId = null;
let selectedElementId = null;
let elementCounter = 0;

const ZONE_LABELS = {
    '1col': ['Full Width Content'],
    '2col': ['Left Column', 'Right Column'],
    '3col': ['Left Column', 'Center Column', 'Right Column'],
    '3row': ['Top Row', 'Middle Row', 'Bottom Row'],
    '2col-1-2': ['Narrow (1/3)', 'Wide (2/3)'],
    '2col-2-1': ['Wide (2/3)', 'Narrow (1/3)'],
    'canvas': ['Canvas']
};

// =============================================
// LAYOUT SELECTOR
// =============================================
function selectLayout(el) {
    document.querySelectorAll('.layout-option').forEach(o => o.classList.remove('active'));
    el.classList.add('active');
    currentLayout = el.dataset.layout;
    document.getElementById('selected_layout_input').value = currentLayout;
    renderDropZones();
}

// =============================================
// RENDER DROP ZONES
// =============================================
function renderDropZones() {
    const container = document.getElementById('dropZones');
    const labels = ZONE_LABELS[currentLayout] || ['Content'];
    const oldZones = { ...zones };
    zones = {};

    let html = '';
    labels.forEach((label, i) => {
        const zoneId = 'zone_' + i;
        zones[zoneId] = oldZones[zoneId] || [];
        html += `<div class="drop-zone" id="${zoneId}" data-zone="${zoneId}"
                      ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
            <div class="drop-zone-label" id="${zoneId}_label"><i class="fa-solid fa-plus-circle"></i> Drop elements here — ${label}</div>
            <div id="${zoneId}_elements"></div>
        </div>`;
    });
    container.innerHTML = html;
    renderAllZoneElements();
}

// =============================================
// DRAG & DROP
// =============================================
document.querySelectorAll('.palette-item').forEach(item => {
    item.addEventListener('dragstart', function(e) {
        e.dataTransfer.setData('text/plain', this.dataset.type);
        e.dataTransfer.effectAllowed = 'copy';
        this.style.opacity = '0.5';
    });
    item.addEventListener('dragend', function(e) {
        this.style.opacity = '1';
    });
});

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'copy';
    e.currentTarget.classList.add('dragover');
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('dragover');
}

function handleDrop(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('dragover');
    const type = e.dataTransfer.getData('text/plain');
    if (!type) return;
    const zoneId = e.currentTarget.dataset.zone;
    addElementToZone(zoneId, type);
}

// =============================================
// ELEMENT CRUD
// =============================================
function addElementToZone(zoneId, type, data) {
    const id = 'el_' + (++elementCounter);
    const elData = data || getDefaultData(type);
    zones[zoneId].push({ id, type, data: elData });
    renderZoneElements(zoneId);
    selectElement(id);
    updatePreview();
}

function removeElement(id) {
    for (const zoneId in zones) {
        zones[zoneId] = zones[zoneId].filter(el => el.id !== id);
    }
    if (selectedElementId === id) {
        selectedElementId = null;
        showPropsEmpty();
    }
    renderAllZoneElements();
    updatePreview();
}

function moveElement(id, dir) {
    for (const zoneId in zones) {
        const arr = zones[zoneId];
        const idx = arr.findIndex(el => el.id === id);
        if (idx === -1) continue;
        const newIdx = idx + dir;
        if (newIdx < 0 || newIdx >= arr.length) return;
        [arr[idx], arr[newIdx]] = [arr[newIdx], arr[idx]];
        renderZoneElements(zoneId);
        updatePreview();
        return;
    }
}

function selectElement(id) {
    selectedElementId = id;
    document.querySelectorAll('.zone-element').forEach(el => el.classList.remove('selected'));
    const domEl = document.querySelector(`[data-element-id="${id}"]`);
    if (domEl) domEl.classList.add('selected');
    showProperties(id);
}

function getElementById(id) {
    for (const zoneId in zones) {
        const found = zones[zoneId].find(el => el.id === id);
        if (found) return found;
    }
    return null;
}

// =============================================
// RENDER ZONE ELEMENTS
// =============================================
function renderAllZoneElements() {
    for (const zoneId in zones) {
        renderZoneElements(zoneId);
    }
}

function renderZoneElements(zoneId) {
    const container = document.getElementById(zoneId + '_elements');
    const label = document.getElementById(zoneId + '_label');
    const elements = zones[zoneId];

    if (elements.length === 0) {
        if (label) label.style.display = '';
        container.innerHTML = '';
        return;
    }
    if (label) label.style.display = 'none';

    container.innerHTML = elements.map(el => {
        const summary = getSummary(el.type, el.data);
        const icon = getIcon(el.type);
        return `<div class="zone-element ${selectedElementId===el.id?'selected':''}" data-element-id="${el.id}" onclick="selectElement('${el.id}')">
            <div class="zone-element-header">
                <span class="zone-element-type"><i class="${icon}" style="margin-right:4px;"></i> ${el.type.replace(/_/g,' ')}</span>
                <div class="zone-element-actions">
                    <button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',-1)" title="Move Up"><i class="fa-solid fa-chevron-up"></i></button>
                    <button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',1)" title="Move Down"><i class="fa-solid fa-chevron-down"></i></button>
                    <button onclick="event.stopPropagation();removeElement('${el.id}')" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </div>
            </div>
            <div class="zone-element-summary">${summary}</div>
        </div>`;
    }).join('');
}

function getIcon(type) {
    const icons = {
        content_block:'fa-solid fa-align-left', banner:'fa-solid fa-rectangle-ad', slider:'fa-solid fa-images',
        description:'fa-solid fa-file-lines', show_more:'fa-solid fa-chevron-down', button_design:'fa-solid fa-hand-pointer',
        detail_images:'fa-solid fa-images', table:'fa-solid fa-table', box:'fa-regular fa-square',
        image:'fa-regular fa-image', video:'fa-solid fa-circle-play', link:'fa-solid fa-link',
        file:'fa-solid fa-file-arrow-up', divider:'fa-solid fa-minus', spacer:'fa-solid fa-arrows-up-down'
    };
    return icons[type] || 'fa-solid fa-cube';
}

function getSummary(type, data) {
    switch(type) {
        case 'content_block': return data.title || 'Untitled block';
        case 'banner': return data.title || 'Banner';
        case 'slider': return (data.images||[]).length + ' images';
        case 'description': return (data.content||'').substring(0,40) || 'Empty description';
        case 'show_more': return data.title || 'Show More';
        case 'button_design': return data.text || 'Button';
        case 'detail_images': return data.title || 'Detail + Images';
        case 'table': return (data.columns||[]).length + ' columns, ' + (data.rows||[]).length + ' rows';
        case 'box': return (data.content||'').substring(0,40) || 'Box card';
        case 'image': return data.url ? 'Image set' : 'No image';
        case 'video': return data.url || 'No video';
        case 'link': return data.text || 'Link';
        case 'file': return data.label || 'File';
        case 'divider': return 'Divider';
        case 'spacer': return (data.height||40) + 'px height';
        default: return type;
    }
}

// =============================================
// DEFAULT DATA
// =============================================
function getDefaultData(type) {
    const defaults = {
        content_block: { title:'', content:'' },
        banner: { title:'', subtitle:'', bg_image:'', bg_color:'#003849', text_color:'#ffffff', height:'300' },
        slider: { images:[], autoplay:'0' },
        description: { content:'', alignment:'left', font_size:'16' },
        show_more: { title:'Read More', preview:'', full_content:'' },
        button_design: { text:'Click Here', url:'/', icon:'', bg_color:'#107eb6', text_color:'#ffffff', size:'medium', style:'rounded', target:'_self' },
        detail_images: { title:'', content:'', images:[] },
        table: { title:'', columns:['Column 1','Column 2','Column 3'], rows:[['Cell 1','Cell 2','Cell 3'],['Cell 4','Cell 5','Cell 6']] },
        box: { content:'', bg_color:'#1b2a47', text_color:'#ffffff', padding:'20' },
        image: { url:'', caption:'' },
        video: { url:'', category:'' },
        link: { text:'', url:'/', target:'_self' },
        file: { path:'', label:'' },
        divider: { color:'#dde3ea', thickness:'1', divider_style:'solid' },
        spacer: { height:'40' }
    };
    return defaults[type] || {};
}

// =============================================
// PROPERTIES PANEL
// =============================================
function showPropsEmpty() {
    document.getElementById('propsEmpty').style.display = '';
    document.getElementById('propsContent').style.display = 'none';
}

function showProperties(id) {
    const el = getElementById(id);
    if (!el) return showPropsEmpty();
    document.getElementById('propsEmpty').style.display = 'none';
    const pc = document.getElementById('propsContent');
    pc.style.display = '';

    let html = `<div class="prop-section"><div class="prop-section-title">Element: ${el.type.replace(/_/g,' ')}</div></div>`;

    switch(el.type) {
        case 'content_block':
            html += propText('Title', 'title', el.data.title);
            html += propTextarea('Content', 'content', el.data.content);
            break;
        case 'banner':
            html += propText('Title', 'title', el.data.title);
            html += propText('Subtitle', 'subtitle', el.data.subtitle);
            html += propFile('Background Image', 'bg_image', el.data.bg_image);
            html += propColor('Background Color', 'bg_color', el.data.bg_color);
            html += propColor('Text Color', 'text_color', el.data.text_color);
            html += propNumber('Height (px)', 'height', el.data.height, 100, 800);
            break;
        case 'slider':
            html += propSliderImages(el.data.images || []);
            html += propNumber('Autoplay (ms, 0=off)', 'autoplay', el.data.autoplay, 0, 10000);
            break;
        case 'description':
            html += propTextarea('Content', 'content', el.data.content);
            html += propSelect('Alignment', 'alignment', el.data.alignment, ['left','center','right','justify']);
            html += propNumber('Font Size (px)', 'font_size', el.data.font_size, 12, 32);
            break;
        case 'show_more':
            html += propText('Button Text', 'title', el.data.title);
            html += propTextarea('Preview Content', 'preview', el.data.preview);
            html += propTextarea('Full Content', 'full_content', el.data.full_content);
            break;
        case 'button_design':
            html += propText('Button Text', 'text', el.data.text);
            html += propText('URL', 'url', el.data.url);
            html += propText('Icon (FA class)', 'icon', el.data.icon);
            html += propColor('BG Color', 'bg_color', el.data.bg_color);
            html += propColor('Text Color', 'text_color', el.data.text_color);
            html += propSelect('Size', 'size', el.data.size, ['small','medium','large']);
            html += propSelect('Style', 'style', el.data.style, ['rounded','pill','square','outline']);
            html += propSelect('Target', 'target', el.data.target, ['_self','_blank']);
            break;
        case 'detail_images':
            html += propText('Section Title', 'title', el.data.title);
            html += propTextarea('Content', 'content', el.data.content);
            html += propDetailImages(el.data.images || []);
            break;
        case 'table':
            html += propText('Table Title', 'title', el.data.title);
            html += propTableEditor(el.data);
            break;
        case 'box':
            html += propTextarea('Content', 'content', el.data.content);
            html += propColor('BG Color', 'bg_color', el.data.bg_color);
            html += propColor('Text Color', 'text_color', el.data.text_color);
            html += propNumber('Padding (px)', 'padding', el.data.padding, 0, 100);
            break;
        case 'image':
            html += propFile('Image', 'url', el.data.url);
            html += propText('Caption / Alt', 'caption', el.data.caption);
            break;
        case 'video':
            html += propText('Video URL', 'url', el.data.url);
            html += propText('Category', 'category', el.data.category);
            break;
        case 'link':
            html += propText('Link Text', 'text', el.data.text);
            html += propText('URL', 'url', el.data.url);
            html += propSelect('Target', 'target', el.data.target, ['_self','_blank']);
            break;
        case 'file':
            html += propFile('File', 'path', el.data.path);
            html += propText('Label', 'label', el.data.label);
            break;
        case 'divider':
            html += propColor('Color', 'color', el.data.color);
            html += propNumber('Thickness (px)', 'thickness', el.data.thickness, 1, 10);
            html += propSelect('Style', 'divider_style', el.data.divider_style, ['solid','dashed','dotted']);
            break;
        case 'spacer':
            html += propNumber('Height (px)', 'height', el.data.height, 10, 300);
            break;
    }

    pc.innerHTML = html;
}

// Property helpers
function propText(label, key, val) {
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <input class="prop-input" type="text" value="${escHtml(val||'')}" onchange="updateProp('${key}',this.value)"></div></div>`;
}
function propNumber(label, key, val, min, max) {
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <input class="prop-input" type="number" value="${escHtml(val||'')}" min="${min}" max="${max}" onchange="updateProp('${key}',this.value)"></div></div>`;
}
function propTextarea(label, key, val) {
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <textarea class="prop-input" rows="3" onchange="updateProp('${key}',this.value)">${escHtml(val||'')}</textarea></div></div>`;
}
function propColor(label, key, val) {
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <div class="prop-color-wrap"><input type="color" value="${val||'#000000'}" onchange="updateProp('${key}',this.value);this.nextElementSibling.value=this.value;">
        <input class="prop-input" type="text" value="${escHtml(val||'')}" onchange="updateProp('${key}',this.value);this.previousElementSibling.value=this.value;"></div></div></div>`;
}
function propFile(label, key, val) {
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <input class="prop-input" type="file" accept="image/*,.pdf,.zip,.doc,.docx" onchange="uploadFile(this,'${key}')">
        <input type="hidden" class="prop-file-hidden" data-key="${key}" value="${escHtml(val||'')}">
        ${val ? '<div style="font-size:10px;color:var(--primary);margin-top:3px;">Active: <code>'+escHtml(val)+'</code></div>' : ''}
        </div></div>`;
}
function propSelect(label, key, val, options) {
    let opts = options.map(o => `<option value="${o}" ${val===o?'selected':''}>${o.replace(/^_/,'')}</option>`).join('');
    return `<div class="prop-row full"><div><div class="prop-label">${label}</div>
        <select class="prop-input" onchange="updateProp('${key}',this.value)">${opts}</select></div></div>`;
}

function propSliderImages(images) {
    let items = images.map((img,i) => `<div style="display:flex;gap:6px;align-items:center;margin-bottom:6px;background:var(--bg-input);padding:6px;border-radius:4px;">
        <img src="${escHtml(img.url)}" style="width:40px;height:30px;object-fit:cover;border-radius:3px;">
        <input class="prop-input" style="flex:1;font-size:11px;" value="${escHtml(img.caption||'')}" placeholder="Caption..." onchange="updateSliderCaption(${i},this.value)">
        <button type="button" class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px;" onclick="removeSliderImage(${i})"><i class="fa-solid fa-xmark"></i></button>
    </div>`).join('');
    return `<div class="prop-row full"><div><div class="prop-label">Slider Images</div>
        <input class="prop-input" type="file" accept="image/*" multiple onchange="uploadSliderImages(this)">
        <div style="margin-top:6px;">${items}</div></div></div>`;
}

function propDetailImages(images) {
    let items = images.map((img,i) => `<div style="display:flex;gap:6px;align-items:center;margin-bottom:6px;background:var(--bg-input);padding:6px;border-radius:4px;">
        <img src="${escHtml(img.url)}" style="width:40px;height:40px;object-fit:cover;border-radius:3px;">
        <input class="prop-input" style="flex:1;font-size:11px;" value="${escHtml(img.title||'')}" placeholder="Title..." onchange="updateDetailImgTitle(${i},this.value)">
        <button type="button" class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px;" onclick="removeDetailImg(${i})"><i class="fa-solid fa-xmark"></i></button>
    </div>`).join('');
    return `<div class="prop-row full"><div><div class="prop-label">Images</div>
        <input class="prop-input" type="file" accept="image/*" multiple onchange="uploadDetailImages(this)">
        <div style="margin-top:6px;">${items}</div></div></div>`;
}

function propTableEditor(data) {
    let cols = (data.columns||[]).map((c,i) => `<input class="prop-input" style="font-size:11px;padding:4px 6px;" value="${escHtml(c)}" onchange="updateTableCol(${i},this.value)">`).join('');
    let rows = (data.rows||[]).map((row, ri) => {
        let cells = row.map((cell, ci) => `<td><input class="prop-input" style="font-size:11px;padding:4px 6px;border:none;background:transparent;color:#fff;" value="${escHtml(cell)}" onchange="updateTableCell(${ri},${ci},this.value)"></td>`).join('');
        return `<tr>${cells}<td><button type="button" class="btn btn-danger btn-sm" style="padding:2px 5px;font-size:10px;" onclick="removeTableRow(${ri})"><i class="fa-solid fa-xmark"></i></button></td></tr>`;
    }).join('');
    return `<div class="prop-row full"><div>
        <div class="prop-label">Columns (click to rename)</div>
        <div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:8px;">${cols}
            <button type="button" class="btn btn-success btn-sm" style="padding:3px 8px;font-size:10px;" onclick="addTableCol()"><i class="fa-solid fa-plus"></i></button>
        </div>
        <div class="prop-label">Rows</div>
        <table style="width:100%;font-size:11px;border-collapse:collapse;">
            <tbody>${rows}</tbody>
        </table>
        <button type="button" class="btn btn-success btn-sm" style="margin-top:6px;padding:3px 8px;font-size:10px;" onclick="addTableRow()"><i class="fa-solid fa-plus"></i> Add Row</button>
    </div></div>`;
}

// =============================================
// PROPERTY UPDATE FUNCTIONS
// =============================================
function updateProp(key, value) {
    if (!selectedElementId) return;
    const el = getElementById(selectedElementId);
    if (!el) return;
    el.data[key] = value;
    renderAllZoneElements();
    updatePreview();
}

function escHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// File upload
function uploadFile(input, key) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('file', file);
    fetch('{{ route("admin.pages.upload_file") }}', {
        method: 'POST', body: fd,
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    }).then(r => r.json()).then(res => {
        if (res.success) {
            updateProp(key, res.path);
            showProperties(selectedElementId);
        }
    });
}

// Slider images
function uploadSliderImages(input) {
    const files = Array.from(input.files);
    const el = getElementById(selectedElementId);
    if (!el) return;
    let uploaded = 0;
    files.forEach(file => {
        const fd = new FormData();
        fd.append('file', file);
        fetch('{{ route("admin.pages.upload_file") }}', {
            method: 'POST', body: fd,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(r => r.json()).then(res => {
            if (res.success) {
                el.data.images.push({ url: res.path, caption: '' });
                uploaded++;
                if (uploaded === files.length) {
                    showProperties(selectedElementId);
                    updatePreview();
                }
            }
        });
    });
}
function updateSliderCaption(i, val) {
    const el = getElementById(selectedElementId);
    if (el && el.data.images[i]) { el.data.images[i].caption = val; updatePreview(); }
}
function removeSliderImage(i) {
    const el = getElementById(selectedElementId);
    if (el) { el.data.images.splice(i,1); showProperties(selectedElementId); updatePreview(); }
}

// Detail images
function uploadDetailImages(input) {
    const files = Array.from(input.files);
    const el = getElementById(selectedElementId);
    if (!el) return;
    let uploaded = 0;
    files.forEach(file => {
        const fd = new FormData();
        fd.append('file', file);
        fetch('{{ route("admin.pages.upload_file") }}', {
            method: 'POST', body: fd,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(r => r.json()).then(res => {
            if (res.success) {
                el.data.images.push({ url: res.path, title: '' });
                uploaded++;
                if (uploaded === files.length) {
                    showProperties(selectedElementId);
                    updatePreview();
                }
            }
        });
    });
}
function updateDetailImgTitle(i, val) {
    const el = getElementById(selectedElementId);
    if (el && el.data.images[i]) { el.data.images[i].title = val; updatePreview(); }
}
function removeDetailImg(i) {
    const el = getElementById(selectedElementId);
    if (el) { el.data.images.splice(i,1); showProperties(selectedElementId); updatePreview(); }
}

// Table
function updateTableCol(i, val) {
    const el = getElementById(selectedElementId);
    if (el) { el.data.columns[i] = val; updatePreview(); }
}
function updateTableCell(ri, ci, val) {
    const el = getElementById(selectedElementId);
    if (el && el.data.rows[ri]) { el.data.rows[ri][ci] = val; updatePreview(); }
}
function addTableCol() {
    const el = getElementById(selectedElementId);
    if (!el) return;
    el.data.columns.push('Column ' + (el.data.columns.length + 1));
    el.data.rows.forEach(row => row.push(''));
    showProperties(selectedElementId);
    updatePreview();
}
function addTableRow() {
    const el = getElementById(selectedElementId);
    if (!el) return;
    el.data.rows.push(new Array(el.data.columns.length).fill(''));
    showProperties(selectedElementId);
    updatePreview();
}
function removeTableRow(ri) {
    const el = getElementById(selectedElementId);
    if (el) { el.data.rows.splice(ri,1); showProperties(selectedElementId); updatePreview(); }
}

// =============================================
// LIVE PREVIEW (below builder)
// =============================================
function updatePreview() {
    const previewBody = document.getElementById('previewBody');
    if (!previewBody) return;

    const allElements = [];
    for (const zoneId in zones) {
        zones[zoneId].forEach(el => allElements.push(el));
    }

    if (allElements.length === 0) {
        previewBody.innerHTML = '<div class="preview-empty"><i class="fa-solid fa-eye" style="font-size:24px;margin-bottom:8px;display:block;opacity:0.3;"></i> Live preview will appear here as you add elements.</div>';
        return;
    }

    let html = '';
    allElements.forEach(el => {
        html += renderPreviewElement(el);
    });
    previewBody.innerHTML = html;
}

function renderPreviewElement(el) {
    const d = el.data;
    switch(el.type) {
        case 'content_block':
            return `<div class="prev-content">${d.title ? '<h3>'+escHtml(d.title)+'</h3>' : ''}<div>${d.content||''}</div></div>`;
        case 'banner':
            return `<div class="prev-banner" style="background:${d.bg_color||'#003849'};color:${d.text_color||'#fff'};padding:${d.height||300}px 20px;${d.bg_image?'background-image:url('+d.bg_image+');background-size:cover;background-position:center;':''}">
                ${d.title?'<h2>'+escHtml(d.title)+'</h2>':''}
                ${d.subtitle?'<p>'+escHtml(d.subtitle)+'</p>':''}
            </div>`;
        case 'slider':
            const imgs = d.images||[];
            if (imgs.length===0) return '<div class="prev-content" style="color:#999;text-align:center;padding:20px;">No slider images</div>';
            return `<div style="display:flex;gap:8px;overflow-x:auto;padding:8px 0;">${imgs.map(img=>`<img src="${escHtml(img.url)}" style="height:150px;border-radius:4px;object-fit:cover;">`).join('')}</div>`;
        case 'description':
            return `<div class="prev-content" style="text-align:${d.alignment||'left'};font-size:${d.font_size||16}px;">${d.content||''}</div>`;
        case 'show_more':
            return `<div class="prev-content"><div>${d.preview||''}</div><div style="margin-top:8px;padding:8px 16px;background:#f0f0f0;border-radius:4px;font-size:12px;color:#666;">[Hidden content: ${(d.full_content||'').substring(0,80)}...]</div></div>`;
        case 'button_design':
            return `<div style="padding:8px 0;"><a class="prev-btn" style="background:${d.bg_color||'#107eb6'};color:${d.text_color||'#fff'};border-radius:${d.style==='pill'?'50px':d.style==='square'?'0':d.style==='outline'?'0':'4px'};border:${d.style==='outline'?'2px solid '+d.bg_color:'none'};${d.style==='outline'?'background:transparent;color:'+d.bg_color:''}padding:${d.size==='small'?'6px 16px':d.size==='large'?'14px 32px':'10px 24px'};">${d.icon?'<i class="'+escHtml(d.icon)+'" style="margin-right:6px;"></i>':''}${escHtml(d.text||'Button')}</a></div>`;
        case 'detail_images':
            let dimHtml = d.title?'<h3>'+escHtml(d.title)+'</h3>':'';
            dimHtml += d.content?'<div>'+d.content+'</div>':'';
            if ((d.images||[]).length > 0) {
                dimHtml += '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:8px;margin-top:12px;">';
                dimHtml += d.images.map(img => `<div><img src="${escHtml(img.url)}" style="width:100%;border-radius:4px;">${img.title?'<div style="font-size:11px;color:#666;margin-top:4px;">'+escHtml(img.title)+'</div>':''}</div>`).join('');
                dimHtml += '</div>';
            }
            return `<div class="prev-content">${dimHtml}</div>`;
        case 'table':
            let tHtml = d.title?'<h3 style="font-size:16px;margin-bottom:8px;">'+escHtml(d.title)+'</h3>':'';
            tHtml += '<table class="prev-table"><thead><tr>';
            (d.columns||[]).forEach(c => tHtml += '<th>'+escHtml(c)+'</th>');
            tHtml += '</tr></thead><tbody>';
            (d.rows||[]).forEach(row => {
                tHtml += '<tr>';
                row.forEach(cell => tHtml += '<td>'+escHtml(cell)+'</td>');
                tHtml += '</tr>';
            });
            tHtml += '</tbody></table>';
            return `<div class="prev-content">${tHtml}</div>`;
        case 'box':
            return `<div class="prev-box" style="background:${d.bg_color||'#1b2a47'};color:${d.text_color||'#fff'};padding:${d.padding||20}px;">${d.content||''}</div>`;
        case 'image':
            return d.url ? `<div style="padding:8px 0;"><img class="prev-image" src="${escHtml(d.url)}" style="max-width:100%;">${d.caption?'<div style="font-size:12px;color:#666;margin-top:4px;">'+escHtml(d.caption)+'</div>':''}</div>` : '';
        case 'video':
            const vidMatch = (d.url||'').match(/(?:v=|youtu\.be\/|v\/)([a-zA-Z0-9_-]+)/);
            const ytId = vidMatch ? vidMatch[1] : '';
            return ytId ? `<div style="padding:8px 0;"><iframe src="https://www.youtube.com/embed/${ytId}?rel=0" style="width:100%;height:250px;border:none;border-radius:4px;" allowfullscreen></iframe></div>` : (d.url ? `<div style="padding:8px 0;"><a href="${escHtml(d.url)}" target="_blank" style="color:var(--primary);">${escHtml(d.url)}</a></div>` : '');
        case 'link':
            return `<div style="padding:8px 0;"><a href="${escHtml(d.url||'#')}" target="${d.target||'_self'}" style="color:var(--primary);text-decoration:underline;">${escHtml(d.text||d.url||'Link')}</a></div>`;
        case 'file':
            return d.path ? `<div style="padding:8px 0;"><a href="${escHtml(d.path)}" target="_blank" style="color:var(--primary);"><i class="fa-solid fa-download"></i> ${escHtml(d.label||'Download File')}</a></div>` : '';
        case 'divider':
            return `<hr class="prev-divider" style="border-top-color:${d.color||'#ddd'};border-top-width:${d.thickness||1}px;border-top-style:${d.divider_style||'solid'};">`;
        case 'spacer':
            return `<div class="prev-spacer" style="height:${d.height||40}px;"></div>`;
        default:
            return '';
    }
}

// =============================================
// SERIALIZE ON SUBMIT
// =============================================
document.getElementById('page-form').addEventListener('submit', function(e) {
    const layout = [];
    for (const zoneId in zones) {
        zones[zoneId].forEach(el => {
            layout.push({ zone: zoneId, type: el.type, ...el.data });
        });
    }
    document.getElementById('content_layout_input').value = JSON.stringify(layout);
});

// =============================================
// INIT: Load existing blocks
// =============================================
@php
    $layoutJson = json_encode($page->content_layout ?: []);
@endphp
const existingBlocks = {!! $layoutJson !!};

// First set layout and render zones
selectLayout(document.querySelector('[data-layout="{{ $currentLayout }}"]'));

// Then load existing elements into zones
if (existingBlocks && existingBlocks.length > 0) {
    existingBlocks.forEach(function(block) {
        const zoneId = block.zone || 'zone_0';
        if (!zones[zoneId]) zoneId = Object.keys(zones)[0] || 'zone_0';
        const elData = { ...block };
        delete elData.zone;
        delete elData.type;
        addElementToZone(zoneId, block.type, elData);
    });
    // Re-render to show loaded elements without selecting last one
    selectedElementId = null;
    showPropsEmpty();
    renderAllZoneElements();
}
</script>
@endsection
