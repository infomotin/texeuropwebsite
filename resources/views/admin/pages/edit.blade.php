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
    .page-config-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .config-full { grid-column:1/-1; }

    /* Free Canvas Sketcher */
    .canvas-sketcher-wrap { display:none; }
    .canvas-sketcher-wrap.active { display:block; }
    .canvas-toolbar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; padding:12px; background:var(--bg-card); border:1px solid var(--border-color); border-radius:8px; align-items:center; }
    .canvas-toolbar .tb-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 14px; background:var(--bg-dark); border:1px solid var(--border-color); border-radius:6px; color:var(--text-main); font-size:12px; font-weight:500; cursor:pointer; transition:all 0.2s; }
    .canvas-toolbar .tb-btn:hover { border-color:var(--primary); background:rgba(36,202,161,0.05); color:var(--primary); }
    .canvas-toolbar .tb-btn.active { border-color:var(--primary); background:rgba(36,202,161,0.15); color:var(--primary); }
    .canvas-toolbar .tb-btn.danger:hover { border-color:var(--danger); color:var(--danger); }
    .canvas-toolbar .tb-sep { width:1px; height:28px; background:var(--border-color); }
    .sketch-canvas { background:var(--bg-dark); border:2px dashed var(--border-color); border-radius:8px; min-height:500px; padding:16px; position:relative; transition:all 0.25s; }
    .sketch-canvas.has-rows { border-style:solid; }
    .sketch-row { border:2px solid var(--secondary); border-radius:6px; margin-bottom:12px; padding:8px; position:relative; background:rgba(19,160,255,0.03); }
    .sketch-row:hover { border-color:var(--primary); }
    .sketch-row.selected-row { border-color:var(--primary); box-shadow:0 0 0 2px rgba(36,202,161,0.2); }
    .sketch-row-label { position:absolute; top:-10px; left:12px; background:var(--bg-darker); padding:0 8px; font-size:10px; color:var(--secondary); font-weight:600; text-transform:uppercase; }
    .sketch-row-actions { position:absolute; top:-10px; right:12px; display:flex; gap:4px; }
    .sketch-row-actions button { background:var(--bg-darker); border:1px solid var(--border-color); color:var(--text-muted); width:22px; height:22px; border-radius:4px; cursor:pointer; font-size:10px; display:flex; align-items:center; justify-content:center; }
    .sketch-row-actions button:hover { border-color:var(--primary); color:var(--primary); }
    .sketch-row-actions button.del-row:hover { border-color:var(--danger); color:var(--danger); }
    .sketch-cols { display:flex; gap:8px; min-height:80px; }
    .sketch-col { flex:1; border:1px dashed var(--warning); border-radius:6px; padding:10px; position:relative; background:rgba(255,184,77,0.03); min-width:80px; }
    .sketch-col:hover { border-color:var(--primary); }
    .sketch-col.selected-col { border-color:var(--primary); border-style:solid; box-shadow:0 0 0 2px rgba(36,202,161,0.15); }
    .sketch-col-label { position:absolute; top:-8px; left:8px; background:var(--bg-darker); padding:0 6px; font-size:9px; color:var(--warning); font-weight:600; }
    .sketch-col-actions { position:absolute; top:-8px; right:8px; display:flex; gap:3px; }
    .sketch-col-actions button { background:var(--bg-darker); border:1px solid var(--border-color); color:var(--text-muted); width:18px; height:18px; border-radius:3px; cursor:pointer; font-size:9px; display:flex; align-items:center; justify-content:center; }
    .sketch-col-actions button:hover { border-color:var(--primary); color:var(--primary); }
    .sketch-col-actions button.del-col:hover { border-color:var(--danger); color:var(--danger); }
    .sketch-zone { min-height:60px; border:2px dashed var(--border-color); border-radius:6px; padding:10px; transition:all 0.25s; display:flex; flex-direction:column; gap:6px; }
    .sketch-zone.dragover { border-color:var(--primary); background:rgba(36,202,161,0.05); }
    .sketch-zone-label { text-align:center; color:var(--text-muted); font-size:10px; padding:12px 0; pointer-events:none; }
    .sketch-empty-msg { text-align:center; color:var(--text-muted); padding:60px 20px; font-size:14px; }
    .sketch-empty-msg i { font-size:36px; margin-bottom:12px; display:block; opacity:0.4; }
    .sketch-zone .zone-element { padding:8px 10px; }
    .sketch-zone .zone-element-header { margin-bottom:4px; }
    .sketch-zone .zone-element-type { font-size:9px; }
    .sketch-zone .zone-element-summary { font-size:11px; }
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

    <!-- ===== FREE CANVAS SKETCHER ===== -->
    <div class="canvas-sketcher-wrap" id="canvasSketcherWrap">
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-pen-ruler" style="color:var(--warning);margin-right:8px;"></i> Sketch Your Layout</span></div>
            <div class="card-body" style="padding:0;">
                <div class="canvas-toolbar" id="canvasToolbar">
                    <button type="button" class="tb-btn" onclick="sketchAddRow()"><i class="fa-solid fa-plus"></i> Add Row</button>
                    <button type="button" class="tb-btn" onclick="sketchSplitCol()"><i class="fa-solid fa-columns"></i> Split Column</button>
                    <button type="button" class="tb-btn" onclick="sketchSplit3()"><i class="fa-solid fa-table-columns"></i> Split 3</button>
                    <div class="tb-sep"></div>
                    <button type="button" class="tb-btn" onclick="sketchMoveRow(-1)"><i class="fa-solid fa-arrow-up"></i></button>
                    <button type="button" class="tb-btn" onclick="sketchMoveRow(1)"><i class="fa-solid fa-arrow-down"></i></button>
                    <button type="button" class="tb-btn" onclick="sketchMoveCol(-1)"><i class="fa-solid fa-arrow-left"></i></button>
                    <button type="button" class="tb-btn" onclick="sketchMoveCol(1)"><i class="fa-solid fa-arrow-right"></i></button>
                    <div class="tb-sep"></div>
                    <button type="button" class="tb-btn danger" onclick="sketchDeleteRow()"><i class="fa-solid fa-trash"></i> Del Row</button>
                    <button type="button" class="tb-btn danger" onclick="sketchDeleteCol()"><i class="fa-solid fa-xmark"></i> Del Col</button>
                    <div class="tb-sep"></div>
                    <button type="button" class="tb-btn" onclick="sketchAddPreset('hero')"><i class="fa-solid fa-rectangle-ad"></i> Hero</button>
                    <button type="button" class="tb-btn" onclick="sketchAddPreset('2equal')"><i class="fa-solid fa-table-columns"></i> 2 Eq</button>
                    <button type="button" class="tb-btn" onclick="sketchAddPreset('3equal')"><i class="fa-solid fa-grip"></i> 3 Eq</button>
                    <button type="button" class="tb-btn" onclick="sketchAddPreset('sidebar')"><i class="fa-solid fa-table-columns"></i> Sidebar</button>
                    <button type="button" class="tb-btn" onclick="sketchClearAll()"><i class="fa-solid fa-eraser"></i> Clear</button>
                </div>
                <div class="sketch-canvas" id="sketchCanvas">
                    <div class="sketch-empty-msg" id="sketchEmptyMsg"><i class="fa-solid fa-pen-ruler"></i>Start sketching!<p>Click "Add Row" or use presets.</p></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== STANDARD BUILDER ===== -->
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
            <div class="palette-divider"></div>
            <div class="palette-item" draggable="true" data-type="icon_text"><i class="fa-solid fa-icons" style="color:#f59e0b;"></i> Icon + Text</div>
            <div class="palette-item" draggable="true" data-type="testimonial"><i class="fa-solid fa-quote-left" style="color:#06b6d4;"></i> Testimonial</div>
            <div class="palette-item" draggable="true" data-type="team_member"><i class="fa-solid fa-user-tie" style="color:#8b5cf6;"></i> Team Member</div>
            <div class="palette-item" draggable="true" data-type="pricing_table"><i class="fa-solid fa-tag" style="color:#10b981;"></i> Pricing Table</div>
            <div class="palette-item" draggable="true" data-type="faq"><i class="fa-solid fa-circle-question" style="color:#f97316;"></i> FAQ</div>
            <div class="palette-item" draggable="true" data-type="social_links"><i class="fa-solid fa-share-nodes" style="color:#ec4899;"></i> Social Links</div>
            <div class="palette-item" draggable="true" data-type="map_embed"><i class="fa-solid fa-map-location-dot" style="color:#ef4444;"></i> Map</div>
            <div class="palette-item" draggable="true" data-type="countdown"><i class="fa-solid fa-clock" style="color:#14b8a6;"></i> Countdown</div>
            <div class="palette-item" draggable="true" data-type="code_block"><i class="fa-solid fa-code" style="color:#64748b;"></i> Code Block</div>
            <div class="palette-item" draggable="true" data-type="raw_html"><i class="fa-solid fa-terminal" style="color:#94a3b8;"></i> Raw HTML</div>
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
            <!-- Inject Translation Tabs Component -->
            @include('admin.partials.translations', ['module' => 'pages', 'model' => $page])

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
let selectedElementId = null;
let elementCounter = 0;

// Sketch state
let sketchRows = [];
let sketchRowCounter = 0;
let sketchColCounter = 0;
let selectedSketchRow = null;
let selectedSketchCol = null;

const ZONE_LABELS = {
    '1col':['Full Width'],'2col':['Left','Right'],'3col':['Left','Center','Right'],
    '3row':['Top','Middle','Bottom'],'2col-1-2':['Narrow','Wide'],'2col-2-1':['Wide','Narrow'],'canvas':['Canvas']
};

// =============================================
// LAYOUT SELECTOR
// =============================================
function selectLayout(el) {
    document.querySelectorAll('.layout-option').forEach(o => o.classList.remove('active'));
    el.classList.add('active');
    currentLayout = el.dataset.layout;
    document.getElementById('selected_layout_input').value = currentLayout;
    const isCanvas = currentLayout === 'canvas';
    document.getElementById('canvasSketcherWrap').classList.toggle('active', isCanvas);
    document.getElementById('builderWrapper').style.display = isCanvas ? 'none' : '';
    if (isCanvas) renderSketchCanvas();
    else renderDropZones();
}

// =============================================
// STANDARD DROP ZONES
// =============================================
function renderDropZones() {
    const container = document.getElementById('dropZones');
    const labels = ZONE_LABELS[currentLayout] || ['Content'];
    const oldZones = {...zones};
    zones = {};
    let html = '';
    labels.forEach((label, i) => {
        const zoneId = 'zone_' + i;
        zones[zoneId] = oldZones[zoneId] || [];
        html += `<div class="drop-zone" id="${zoneId}" data-zone="${zoneId}" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
            <div class="drop-zone-label" id="${zoneId}_label"><i class="fa-solid fa-plus-circle"></i> Drop elements — ${label}</div>
            <div id="${zoneId}_elements"></div></div>`;
    });
    container.innerHTML = html;
    renderAllZoneElements();
}

// =============================================
// FREE CANVAS SKETCHER
// =============================================
function renderSketchCanvas() {
    const canvas = document.getElementById('sketchCanvas');
    if (sketchRows.length === 0) {
        canvas.innerHTML = '<div class="sketch-empty-msg" id="sketchEmptyMsg"><i class="fa-solid fa-pen-ruler"></i>Start sketching!<p>Click "Add Row" or use presets.</p></div>';
        canvas.classList.remove('has-rows');
        return;
    }
    canvas.classList.add('has-rows');
    let html = '';
    sketchRows.forEach((row, ri) => {
        let colsHtml = row.cols.map((col, ci) => {
            let zonesHtml = col.zones.map(z => {
                const elements = zones[z.zoneId] || [];
                let elemHtml = elements.map(el => {
                    const summary = getSummary(el.type, el.data);
                    const icon = getIcon(el.type);
                    return `<div class="zone-element ${selectedElementId===el.id?'selected':''}" data-element-id="${el.id}" onclick="selectElement('${el.id}')">
                        <div class="zone-element-header"><span class="zone-element-type"><i class="${icon}" style="margin-right:3px;"></i> ${el.type.replace(/_/g,' ')}</span>
                        <div class="zone-element-actions">
                            <button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',-1)"><i class="fa-solid fa-chevron-up"></i></button>
                            <button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',1)"><i class="fa-solid fa-chevron-down"></i></button>
                            <button onclick="event.stopPropagation();removeElement('${el.id}')"><i class="fa-solid fa-trash"></i></button>
                        </div></div><div class="zone-element-summary">${summary}</div></div>`;
                }).join('');
                return `<div class="sketch-zone" id="${z.zoneId}" data-zone="${z.zoneId}" data-col="${col.id}"
                    ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)"
                    onclick="selectSketchCol('${col.id}','${row.id}')">
                    ${elements.length===0?'<div class="sketch-zone-label"><i class="fa-solid fa-plus-circle"></i> Drop here</div>':''}${elemHtml}</div>`;
            }).join('');
            return `<div class="sketch-col ${selectedSketchCol===col.id?'selected-col':''}" data-col-id="${col.id}" onclick="selectSketchCol('${col.id}','${row.id}')">
                <div class="sketch-col-label">Col ${ci+1}</div>
                <div class="sketch-col-actions">
                    <button onclick="event.stopPropagation();sketchSplitColAt('${row.id}','${col.id}')" title="Split"><i class="fa-solid fa-arrows-left-right"></i></button>
                    <button class="del-col" onclick="event.stopPropagation();sketchDeleteColAt('${row.id}','${col.id}')" title="Delete"><i class="fa-solid fa-xmark"></i></button>
                </div>${zonesHtml}</div>`;
        }).join('');
        html += `<div class="sketch-row ${selectedSketchRow===row.id?'selected-row':''}" data-row-id="${row.id}" onclick="selectSketchRow('${row.id}')">
            <div class="sketch-row-label">Row ${ri+1}</div>
            <div class="sketch-row-actions">
                <button onclick="event.stopPropagation();sketchMoveRowAt('${row.id}',-1)"><i class="fa-solid fa-arrow-up"></i></button>
                <button onclick="event.stopPropagation();sketchMoveRowAt('${row.id}',1)"><i class="fa-solid fa-arrow-down"></i></button>
                <button class="del-row" onclick="event.stopPropagation();sketchDeleteRowAt('${row.id}')"><i class="fa-solid fa-trash"></i></button>
            </div><div class="sketch-cols">${colsHtml}</div></div>`;
    });
    canvas.innerHTML = html;
    updatePreview();
}

function sketchAddRow(cols) {
    const rowId = 'skrow_' + (++sketchRowCounter);
    const numCols = cols || 1;
    const colArr = [];
    for (let i = 0; i < numCols; i++) {
        const colId = 'skcol_' + (++sketchColCounter);
        const zoneId = 'zone_' + (++elementCounter);
        zones[zoneId] = [];
        colArr.push({ id: colId, zones: [{ zoneId }] });
    }
    sketchRows.push({ id: rowId, cols: colArr });
    renderSketchCanvas();
}

function sketchSplitCol() {
    if (!selectedSketchCol) return alert('Click a column first.');
    const row = sketchRows.find(r => r.cols.some(c => c.id === selectedSketchCol));
    if (!row) return;
    sketchSplitColAt(row.id, selectedSketchCol);
}

function sketchSplitColAt(rowId, colId) {
    const row = sketchRows.find(r => r.id === rowId);
    if (!row) return;
    const ci = row.cols.findIndex(c => c.id === colId);
    if (ci === -1) return;
    const newColId = 'skcol_' + (++sketchColCounter);
    const newZoneId = 'zone_' + (++elementCounter);
    zones[newZoneId] = [];
    row.cols.splice(ci + 1, 0, { id: newColId, zones: [{ zoneId: newZoneId }] });
    renderSketchCanvas();
}

function sketchSplit3() {
    if (!selectedSketchCol) return alert('Click a column first.');
    const row = sketchRows.find(r => r.cols.some(c => c.id === selectedSketchCol));
    if (!row) return;
    const ci = row.cols.findIndex(c => c.id === selectedSketchCol);
    if (ci === -1) return;
    row.cols.splice(ci, 1);
    for (let i = 0; i < 3; i++) {
        const nc = 'skcol_' + (++sketchColCounter);
        const nz = 'zone_' + (++elementCounter);
        zones[nz] = [];
        row.cols.splice(ci + i, 0, { id: nc, zones: [{ zoneId: nz }] });
    }
    renderSketchCanvas();
}

function sketchDeleteRow() { if (!selectedSketchRow) return alert('Click a row first.'); sketchDeleteRowAt(selectedSketchRow); }
function sketchDeleteRowAt(rowId) {
    const ri = sketchRows.findIndex(r => r.id === rowId);
    if (ri === -1) return;
    sketchRows[ri].cols.forEach(col => col.zones.forEach(z => delete zones[z.zoneId]));
    sketchRows.splice(ri, 1);
    selectedSketchRow = null;
    renderSketchCanvas();
}

function sketchDeleteCol() { if (!selectedSketchCol) return alert('Click a column first.'); const row = sketchRows.find(r => r.cols.some(c => c.id === selectedSketchCol)); if (row) sketchDeleteColAt(row.id, selectedSketchCol); }
function sketchDeleteColAt(rowId, colId) {
    const row = sketchRows.find(r => r.id === rowId);
    if (!row || row.cols.length <= 1) return alert('Cannot delete last column.');
    const ci = row.cols.findIndex(c => c.id === colId);
    if (ci === -1) return;
    row.cols[ci].zones.forEach(z => delete zones[z.zoneId]);
    row.cols.splice(ci, 1);
    selectedSketchCol = null;
    renderSketchCanvas();
}

function sketchMoveRow(dir) { if (!selectedSketchRow) return; sketchMoveRowAt(selectedSketchRow, dir); }
function sketchMoveRowAt(rowId, dir) {
    const ri = sketchRows.findIndex(r => r.id === rowId);
    if (ri === -1) return;
    const ni = ri + dir;
    if (ni < 0 || ni >= sketchRows.length) return;
    [sketchRows[ri], sketchRows[ni]] = [sketchRows[ni], sketchRows[ri]];
    renderSketchCanvas();
}

function sketchMoveCol(dir) {
    if (!selectedSketchCol || !selectedSketchRow) return;
    const row = sketchRows.find(r => r.id === selectedSketchRow);
    if (!row) return;
    const ci = row.cols.findIndex(c => c.id === selectedSketchCol);
    if (ci === -1) return;
    const ni = ci + dir;
    if (ni < 0 || ni >= row.cols.length) return;
    [row.cols[ci], row.cols[ni]] = [row.cols[ni], row.cols[ci]];
    renderSketchCanvas();
}

function sketchAddPreset(type) {
    if (type === 'hero') { sketchAddRow(1); }
    else if (type === '2equal') { sketchAddRow(2); }
    else if (type === '3equal') { sketchAddRow(3); }
    else if (type === 'sidebar') {
        const rid = 'skrow_'+(++sketchRowCounter);
        const c1='skcol_'+(++sketchColCounter), c2='skcol_'+(++sketchColCounter);
        const z1='zone_'+(++elementCounter), z2='zone_'+(++elementCounter);
        zones[z1]=[]; zones[z2]=[];
        sketchRows.push({id:rid,cols:[{id:c1,zones:[{zoneId:z1}]},{id:c2,zones:[{zoneId:z2}]}]});
    }
    renderSketchCanvas();
}

function sketchClearAll() {
    if (!confirm('Clear all rows?')) return;
    sketchRows = []; zones = {}; selectedSketchRow = null; selectedSketchCol = null; selectedElementId = null;
    renderSketchCanvas(); showPropsEmpty();
}

function selectSketchRow(rowId) {
    selectedSketchRow = rowId; selectedSketchCol = null;
    document.querySelectorAll('.sketch-row').forEach(r => r.classList.remove('selected-row'));
    const el = document.querySelector(`[data-row-id="${rowId}"]`);
    if (el) el.classList.add('selected-row');
}

function selectSketchCol(colId, rowId) {
    selectedSketchCol = colId; selectedSketchRow = rowId;
    document.querySelectorAll('.sketch-col').forEach(c => c.classList.remove('selected-col'));
    const cel = document.querySelector(`[data-col-id="${colId}"]`);
    if (cel) cel.classList.add('selected-col');
}

// =============================================
// DRAG & DROP
// =============================================
document.querySelectorAll('.palette-item').forEach(item => {
    item.addEventListener('dragstart', function(e) { e.dataTransfer.setData('text/plain', this.dataset.type); e.dataTransfer.effectAllowed='copy'; this.style.opacity='0.5'; });
    item.addEventListener('dragend', function() { this.style.opacity='1'; });
});
function handleDragOver(e) { e.preventDefault(); e.dataTransfer.dropEffect='copy'; e.currentTarget.classList.add('dragover'); }
function handleDragLeave(e) { e.currentTarget.classList.remove('dragover'); }
function handleDrop(e) { e.preventDefault(); e.currentTarget.classList.remove('dragover'); const type=e.dataTransfer.getData('text/plain'); if(!type)return; const zoneId=e.currentTarget.dataset.zone; addElementToZone(zoneId,type); }

// =============================================
// ELEMENT CRUD
// =============================================
function addElementToZone(zoneId, type, data) {
    const id = 'el_' + (++elementCounter);
    zones[zoneId] = zones[zoneId] || [];
    zones[zoneId].push({ id, type, data: data || getDefaultData(type) });
    if (currentLayout === 'canvas') renderSketchCanvas(); else renderAllZoneElements();
    selectElement(id); updatePreview();
}
function removeElement(id) {
    for (const z in zones) zones[z] = zones[z].filter(el => el.id !== id);
    if (selectedElementId === id) { selectedElementId = null; showPropsEmpty(); }
    currentLayout === 'canvas' ? renderSketchCanvas() : renderAllZoneElements();
    updatePreview();
}
function moveElement(id, dir) {
    for (const z in zones) {
        const arr = zones[z]; const idx = arr.findIndex(el => el.id === id);
        if (idx === -1) continue; const ni = idx + dir;
        if (ni < 0 || ni >= arr.length) return;
        [arr[idx], arr[ni]] = [arr[ni], arr[idx]];
        currentLayout === 'canvas' ? renderSketchCanvas() : renderAllZoneElements();
        updatePreview(); return;
    }
}
function selectElement(id) {
    selectedElementId = id;
    document.querySelectorAll('.zone-element').forEach(el => el.classList.remove('selected'));
    const domEl = document.querySelector(`[data-element-id="${id}"]`);
    if (domEl) domEl.classList.add('selected');
    showProperties(id);
}
function getElementById(id) { for (const z in zones) { const f = zones[z].find(el => el.id === id); if (f) return f; } return null; }

// =============================================
// RENDER ZONE ELEMENTS
// =============================================
function renderAllZoneElements() { for (const z in zones) renderZoneElements(z); }
function renderZoneElements(zoneId) {
    const container = document.getElementById(zoneId + '_elements');
    const label = document.getElementById(zoneId + '_label');
    const elements = zones[zoneId];
    if (!container) return;
    if (elements.length === 0) { if(label)label.style.display=''; container.innerHTML=''; return; }
    if (label) label.style.display = 'none';
    container.innerHTML = elements.map(el => {
        const summary = getSummary(el.type, el.data); const icon = getIcon(el.type);
        return `<div class="zone-element ${selectedElementId===el.id?'selected':''}" data-element-id="${el.id}" onclick="selectElement('${el.id}')">
            <div class="zone-element-header"><span class="zone-element-type"><i class="${icon}" style="margin-right:4px;"></i> ${el.type.replace(/_/g,' ')}</span>
            <div class="zone-element-actions"><button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',-1)"><i class="fa-solid fa-chevron-up"></i></button><button class="move-btn" onclick="event.stopPropagation();moveElement('${el.id}',1)"><i class="fa-solid fa-chevron-down"></i></button><button onclick="event.stopPropagation();removeElement('${el.id}')"><i class="fa-solid fa-trash"></i></button></div></div><div class="zone-element-summary">${summary}</div></div>`;
    }).join('');
}

function getIcon(type) {
    const m = {content_block:'fa-solid fa-align-left',banner:'fa-solid fa-rectangle-ad',slider:'fa-solid fa-images',description:'fa-solid fa-file-lines',show_more:'fa-solid fa-chevron-down',button_design:'fa-solid fa-hand-pointer',detail_images:'fa-solid fa-images',table:'fa-solid fa-table',box:'fa-regular fa-square',image:'fa-regular fa-image',video:'fa-solid fa-circle-play',link:'fa-solid fa-link',file:'fa-solid fa-file-arrow-up',divider:'fa-solid fa-minus',spacer:'fa-solid fa-arrows-up-down',icon_text:'fa-solid fa-icons',testimonial:'fa-solid fa-quote-left',team_member:'fa-solid fa-user-tie',pricing_table:'fa-solid fa-tag',faq:'fa-solid fa-circle-question',social_links:'fa-solid fa-share-nodes',map_embed:'fa-solid fa-map-location-dot',countdown:'fa-solid fa-clock',code_block:'fa-solid fa-code',raw_html:'fa-solid fa-terminal'};
    return m[type] || 'fa-solid fa-cube';
}
function getSummary(type, data) {
    const s = {content_block:data.title||'Block',banner:data.title||'Banner',slider:(data.images||[]).length+' images',description:(data.content||'').substring(0,40)||'Description',show_more:data.title||'Show More',button_design:data.text||'Button',detail_images:data.title||'Detail+Images',table:(data.columns||[]).length+' cols',box:(data.content||'').substring(0,40)||'Box',image:data.url?'Image':'No image',video:data.url||'No video',link:data.text||'Link',file:data.label||'File',divider:'Divider',spacer:(data.height||40)+'px',icon_text:data.title||'Icon Text',testimonial:data.author||'Testimonial',team_member:data.name||'Team',pricing_table:data.title||'Pricing',faq:'FAQ',social_links:'Social',map_embed:'Map',countdown:data.end_date||'Countdown',code_block:'Code',raw_html:'HTML'};
    return s[type] || type;
}

function getDefaultData(type) {
    const d = {
        content_block:{title:'',content:''},banner:{title:'',subtitle:'',bg_image:'',bg_color:'#003849',text_color:'#ffffff',height:'300'},
        slider:{images:[],autoplay:'0'},description:{content:'',alignment:'left',font_size:'16'},show_more:{title:'Read More',preview:'',full_content:''},
        button_design:{text:'Click Here',url:'/',icon:'',bg_color:'#107eb6',text_color:'#ffffff',size:'medium',style:'rounded',target:'_self'},
        detail_images:{title:'',content:'',images:[]},table:{title:'',columns:['Col 1','Col 2','Col 3'],rows:[['A','B','C'],['D','E','F']]},
        box:{content:'',bg_color:'#1b2a47',text_color:'#ffffff',padding:'20'},image:{url:'',caption:''},video:{url:'',category:''},
        link:{text:'',url:'/',target:'_self'},file:{path:'',label:''},divider:{color:'#dde3ea',thickness:'1',divider_style:'solid'},spacer:{height:'40'},
        icon_text:{icon:'fa-solid fa-star',title:'',content:'',icon_color:'#107eb6',icon_size:'48'},
        testimonial:{quote:'',author:'',role:'',avatar:'',bg_color:'#f8f9fa',text_color:'#333333'},
        team_member:{name:'',role:'',photo:'',bio:'',email:'',phone:''},
        pricing_table:{title:'',price:'',period:'',features:[],bg_color:'#ffffff',text_color:'#333333',highlight:false,button_text:'Get Started',button_url:'/'},
        faq:{items:[{question:'Example?',answer:'Answer here.'}]},
        social_links:{platforms:[{name:'Facebook',url:'',icon:'fa-brands fa-facebook'},{name:'Twitter',url:'',icon:'fa-brands fa-twitter'},{name:'LinkedIn',url:'',icon:'fa-brands fa-linkedin'}],style:'icons'},
        map_embed:{address:'',zoom:'15',height:'300'},
        countdown:{end_date:'',title:'',bg_color:'#003849',text_color:'#ffffff'},
        code_block:{code:'',language:'html'},raw_html:{html:''}
    };
    return d[type] || {};
}

// =============================================
// PROPERTIES PANEL
// =============================================
function showPropsEmpty() { document.getElementById('propsEmpty').style.display=''; document.getElementById('propsContent').style.display='none'; }
function showProperties(id) {
    const el = getElementById(id);
    if (!el) return showPropsEmpty();
    document.getElementById('propsEmpty').style.display='none';
    const pc = document.getElementById('propsContent'); pc.style.display='';
    let h = `<div class="prop-section"><div class="prop-section-title">${el.type.replace(/_/g,' ')} Properties</div></div>`;
    const D = el.data;
    switch(el.type) {
        case 'content_block': h+=pt('Title','title',D.title)+ptx('Content','content',D.content); break;
        case 'banner': h+=pt('Title','title',D.title)+pt('Subtitle','subtitle',D.subtitle)+pf('BG Image','bg_image',D.bg_image)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color)+pn('Height','height',D.height,100,800); break;
        case 'slider': h+=pSliderImgs(D.images||[])+pn('Autoplay ms','autoplay',D.autoplay,0,10000); break;
        case 'description': h+=ptx('Content','content',D.content)+ps('Alignment','alignment',D.alignment,['left','center','right','justify'])+pn('Font Size','font_size',D.font_size,12,32); break;
        case 'show_more': h+=pt('Button Text','title',D.title)+ptx('Preview','preview',D.preview)+ptx('Full Content','full_content',D.full_content); break;
        case 'button_design': h+=pt('Text','text',D.text)+pt('URL','url',D.url)+pt('Icon','icon',D.icon)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color)+ps('Size','size',D.size,['small','medium','large'])+ps('Style','style',D.style,['rounded','pill','square','outline'])+ps('Target','target',D.target,['_self','_blank']); break;
        case 'detail_images': h+=pt('Title','title',D.title)+ptx('Content','content',D.content)+pDetailImgs(D.images||[]); break;
        case 'table': h+=pt('Title','title',D.title)+pTableEditor(D); break;
        case 'box': h+=ptx('Content','content',D.content)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color)+pn('Padding','padding',D.padding,0,100); break;
        case 'image': h+=pf('Image','url',D.url)+pt('Caption','caption',D.caption); break;
        case 'video': h+=pt('Video URL','url',D.url)+pt('Category','category',D.category); break;
        case 'link': h+=pt('Text','text',D.text)+pt('URL','url',D.url)+ps('Target','target',D.target,['_self','_blank']); break;
        case 'file': h+=pf('File','path',D.path)+pt('Label','label',D.label); break;
        case 'divider': h+=pc_('Color','color',D.color)+pn('Thickness','thickness',D.thickness,1,10)+ps('Style','divider_style',D.divider_style,['solid','dashed','dotted']); break;
        case 'spacer': h+=pn('Height','height',D.height,10,300); break;
        case 'icon_text': h+=pt('Icon Class','icon',D.icon)+pt('Title','title',D.title)+ptx('Content','content',D.content)+pc_('Icon Color','icon_color',D.icon_color)+pn('Icon Size','icon_size',D.icon_size,16,96); break;
        case 'testimonial': h+=ptx('Quote','quote',D.quote)+pt('Author','author',D.author)+pt('Role','role',D.role)+pf('Avatar','avatar',D.avatar)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color); break;
        case 'team_member': h+=pt('Name','name',D.name)+pt('Role','role',D.role)+pf('Photo','photo',D.photo)+ptx('Bio','bio',D.bio)+pt('Email','email',D.email)+pt('Phone','phone',D.phone); break;
        case 'pricing_table': h+=pt('Title','title',D.title)+pt('Price','price',D.price)+pt('Period','period',D.period)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color)+pt('Button Text','button_text',D.button_text)+pt('Button URL','button_url',D.button_url); break;
        case 'faq': h+=pFaqItems(D.items||[]); break;
        case 'social_links': h+=ps('Style','style',D.style,['icons','buttons','text']); break;
        case 'map_embed': h+=pt('Address','address',D.address)+pn('Zoom','zoom',D.zoom,1,20)+pn('Height','height',D.height,200,800); break;
        case 'countdown': h+=pt('Title','title',D.title)+pt('End Date','end_date',D.end_date)+pc_('BG Color','bg_color',D.bg_color)+pc_('Text Color','text_color',D.text_color); break;
        case 'code_block': h+=ps('Language','language',D.language,['html','css','javascript','php','python','json'])+ptx('Code','code',D.code); break;
        case 'raw_html': h+=ptx('HTML','html',D.html); break;
    }
    pc.innerHTML = h;
}

function pt(l,k,v){return `<div class="prop-row full"><div><div class="prop-label">${l}</div><input class="prop-input" type="text" value="${esc(v||'')}" onchange="updateProp('${k}',this.value)"></div></div>`;}
function pn(l,k,v,mn,mx){return `<div class="prop-row full"><div><div class="prop-label">${l}</div><input class="prop-input" type="number" value="${esc(v||'')}" min="${mn}" max="${mx}" onchange="updateProp('${k}',this.value)"></div></div>`;}
function ptx(l,k,v){return `<div class="prop-row full"><div><div class="prop-label">${l}</div><textarea class="prop-input" rows="3" onchange="updateProp('${k}',this.value)">${esc(v||'')}</textarea></div></div>`;}
function pc_(l,k,v){return `<div class="prop-row full"><div><div class="prop-label">${l}</div><div class="prop-color-wrap"><input type="color" value="${v||'#000'}" onchange="updateProp('${k}',this.value);this.nextElementSibling.value=this.value;"><input class="prop-input" type="text" value="${esc(v||'')}" onchange="updateProp('${k}',this.value);this.previousElementSibling.value=this.value;"></div></div></div>`;}
function imgUrl(p){return p&&!p.startsWith('http')?'/storage/'+p:p||'';}
function pf(l,k,v){const isImg=v&&/\.(jpg|jpeg|png|gif|webp|svg)$/i.test(v);return `<div class="prop-row full"><div><div class="prop-label">${l}</div><input class="prop-input" type="file" accept="image/*,.pdf,.zip,.doc,.docx" onchange="uploadFile(this,'${k}')">${v?'<div style="font-size:10px;color:var(--primary);margin-top:3px;">'+(isImg?'<img src="'+imgUrl(v)+'" style="max-width:100px;max-height:60px;border-radius:3px;display:block;margin-bottom:4px;">':'')+'<code>'+esc(v)+'</code></div>':''}</div></div>`;}
function ps(l,k,v,opts){let o=opts.map(x=>`<option value="${x}" ${v===x?'selected':''}>${x.replace(/^_/,'')}</option>`).join('');return `<div class="prop-row full"><div><div class="prop-label">${l}</div><select class="prop-input" onchange="updateProp('${k}',this.value)">${o}</select></div></div>`;}

function pSliderImgs(imgs){let items=imgs.map((img,i)=>`<div style="display:flex;gap:6px;align-items:center;margin-bottom:6px;background:var(--bg-input);padding:6px;border-radius:4px;"><img src="${esc(imgUrl(img.url))}" style="width:40px;height:30px;object-fit:cover;border-radius:3px;"><input class="prop-input" style="flex:1;font-size:11px;" value="${esc(img.caption||'')}" placeholder="Caption..." onchange="updateSliderCaption(${i},this.value)"><button type="button" class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px;" onclick="removeSliderImage(${i})"><i class="fa-solid fa-xmark"></i></button></div>`).join('');return `<div class="prop-row full"><div><div class="prop-label">Images</div><input class="prop-input" type="file" accept="image/*" multiple onchange="uploadSliderImages(this)"><div style="margin-top:6px;">${items}</div></div></div>`;}
function pDetailImgs(imgs){let items=imgs.map((img,i)=>`<div style="display:flex;gap:6px;align-items:center;margin-bottom:6px;background:var(--bg-input);padding:6px;border-radius:4px;"><img src="${esc(imgUrl(img.url))}" style="width:40px;height:40px;object-fit:cover;border-radius:3px;"><input class="prop-input" style="flex:1;font-size:11px;" value="${esc(img.title||'')}" placeholder="Title..." onchange="updateDetailImgTitle(${i},this.value)"><button type="button" class="btn btn-danger btn-sm" style="padding:2px 6px;font-size:10px;" onclick="removeDetailImg(${i})"><i class="fa-solid fa-xmark"></i></button></div>`).join('');return `<div class="prop-row full"><div><div class="prop-label">Images</div><input class="prop-input" type="file" accept="image/*" multiple onchange="uploadDetailImages(this)"><div style="margin-top:6px;">${items}</div></div></div>`;}
function pTableEditor(D){let cols=(D.columns||[]).map((c,i)=>`<input class="prop-input" style="font-size:11px;padding:4px 6px;" value="${esc(c)}" onchange="updateTableCol(${i},this.value)">`).join('');let rows=(D.rows||[]).map((row,ri)=>{let cells=row.map((cell,ci)=>`<td><input class="prop-input" style="font-size:11px;padding:4px 6px;border:none;background:transparent;color:#fff;" value="${esc(cell)}" onchange="updateTableCell(${ri},${ci},this.value)"></td>`).join('');return `<tr>${cells}<td><button type="button" class="btn btn-danger btn-sm" style="padding:2px 5px;font-size:10px;" onclick="removeTableRow(${ri})"><i class="fa-solid fa-xmark"></i></button></td></tr>`;}).join('');return `<div class="prop-row full"><div><div class="prop-label">Columns</div><div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:8px;">${cols}<button type="button" class="btn btn-success btn-sm" style="padding:3px 8px;font-size:10px;" onclick="addTableCol()"><i class="fa-solid fa-plus"></i></button></div><div class="prop-label">Rows</div><table style="width:100%;font-size:11px;border-collapse:collapse;"><tbody>${rows}</tbody></table><button type="button" class="btn btn-success btn-sm" style="margin-top:6px;padding:3px 8px;font-size:10px;" onclick="addTableRow()"><i class="fa-solid fa-plus"></i> Row</button></div></div>`;}
function pFaqItems(items){let html=items.map((item,i)=>`<div style="background:var(--bg-input);padding:8px;border-radius:4px;margin-bottom:6px;"><input class="prop-input" style="margin-bottom:4px;font-size:11px;" value="${esc(item.question)}" placeholder="Question..." onchange="updateFaqItem(${i},'question',this.value)"><textarea class="prop-input" style="font-size:11px;min-height:40px;" placeholder="Answer..." onchange="updateFaqItem(${i},'answer',this.value)">${esc(item.answer)}</textarea><button type="button" class="btn btn-danger btn-sm" style="margin-top:4px;padding:2px 6px;font-size:10px;" onclick="removeFaqItem(${i})"><i class="fa-solid fa-trash"></i></button></div>`).join('');return `<div class="prop-row full"><div><div class="prop-label">FAQ Items</div>${html}<button type="button" class="btn btn-success btn-sm" style="margin-top:6px;padding:4px 10px;font-size:11px;" onclick="addFaqItem()"><i class="fa-solid fa-plus"></i> Add</button></div></div>`;}

// =============================================
// PROPERTY UPDATES
// =============================================
function updateProp(k,v){if(!selectedElementId)return;const el=getElementById(selectedElementId);if(!el)return;el.data[k]=v;currentLayout==='canvas'?renderSketchCanvas():renderAllZoneElements();updatePreview();}
function esc(s){return s?String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'):'';}
function uploadFile(input,key){const f=input.files[0];if(!f)return;const fd=new FormData();fd.append('file',f);fetch('{{route("admin.pages.upload_file")}}',{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}}).then(r=>r.json()).then(r=>{if(r.success){updateProp(key,r.url);showProperties(selectedElementId);}});}
function uploadSliderImages(input){const files=Array.from(input.files);const el=getElementById(selectedElementId);if(!el)return;let u=0;files.forEach(f=>{const fd=new FormData();fd.append('file',f);fetch('{{route("admin.pages.upload_file")}}',{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}}).then(r=>r.json()).then(r=>{if(r.success){el.data.images.push({url:r.url,caption:''});u++;if(u===files.length){showProperties(selectedElementId);updatePreview();}}});});}
function updateSliderCaption(i,v){const el=getElementById(selectedElementId);if(el&&el.data.images[i]){el.data.images[i].caption=v;updatePreview();}}
function removeSliderImage(i){const el=getElementById(selectedElementId);if(el){el.data.images.splice(i,1);showProperties(selectedElementId);updatePreview();}}
function uploadDetailImages(input){const files=Array.from(input.files);const el=getElementById(selectedElementId);if(!el)return;let u=0;files.forEach(f=>{const fd=new FormData();fd.append('file',f);fetch('{{route("admin.pages.upload_file")}}',{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}}).then(r=>r.json()).then(r=>{if(r.success){el.data.images.push({url:r.url,title:''});u++;if(u===files.length){showProperties(selectedElementId);updatePreview();}}});});}
function updateDetailImgTitle(i,v){const el=getElementById(selectedElementId);if(el&&el.data.images[i]){el.data.images[i].title=v;updatePreview();}}
function removeDetailImg(i){const el=getElementById(selectedElementId);if(el){el.data.images.splice(i,1);showProperties(selectedElementId);updatePreview();}}
function updateTableCol(i,v){const el=getElementById(selectedElementId);if(el){el.data.columns[i]=v;updatePreview();}}
function updateTableCell(ri,ci,v){const el=getElementById(selectedElementId);if(el&&el.data.rows[ri]){el.data.rows[ri][ci]=v;updatePreview();}}
function addTableCol(){const el=getElementById(selectedElementId);if(!el)return;el.data.columns.push('Col '+(el.data.columns.length+1));el.data.rows.forEach(r=>r.push(''));showProperties(selectedElementId);updatePreview();}
function addTableRow(){const el=getElementById(selectedElementId);if(!el)return;el.data.rows.push(new Array(el.data.columns.length).fill(''));showProperties(selectedElementId);updatePreview();}
function removeTableRow(ri){const el=getElementById(selectedElementId);if(el){el.data.rows.splice(ri,1);showProperties(selectedElementId);updatePreview();}}
function addFaqItem(){const el=getElementById(selectedElementId);if(!el)return;el.data.items.push({question:'',answer:''});showProperties(selectedElementId);updatePreview();}
function updateFaqItem(i,k,v){const el=getElementById(selectedElementId);if(el&&el.data.items[i]){el.data.items[i][k]=v;updatePreview();}}
function removeFaqItem(i){const el=getElementById(selectedElementId);if(el){el.data.items.splice(i,1);showProperties(selectedElementId);updatePreview();}}

// =============================================
// LIVE PREVIEW
// =============================================
function updatePreview(){const pb=document.getElementById('previewBody');if(!pb)return;const all=[];for(const z in zones)zones[z].forEach(el=>all.push(el));if(!all.length){pb.innerHTML='<div class="preview-empty"><i class="fa-solid fa-eye" style="font-size:24px;margin-bottom:8px;display:block;opacity:0.3;"></i>Preview will appear here.</div>';return;}pb.innerHTML=all.map(el=>rpv(el)).join('');}
function rpv(el){const D=el.data;switch(el.type){
case 'content_block':return `<div class="prev-content">${D.title?'<h3>'+esc(D.title)+'</h3>':''}<div>${D.content||''}</div></div>`;
case 'banner':return `<div class="prev-banner" style="background:${D.bg_color||'#003849'};color:${D.text_color||'#fff'};padding:${D.height||300}px 20px;${D.bg_image?'background-image:url('+imgUrl(D.bg_image)+');background-size:cover;background-position:center;':''}">${D.title?'<h2>'+esc(D.title)+'</h2>':''}${D.subtitle?'<p>'+esc(D.subtitle)+'</p>':''}</div>`;
case 'slider':const imgs=D.images||[];return imgs.length?`<div style="display:flex;gap:8px;overflow-x:auto;padding:8px 0;">${imgs.map(i=>`<img src="${esc(imgUrl(i.url))}" style="height:150px;border-radius:4px;object-fit:cover;">`).join('')}</div>`:'';
case 'description':return `<div class="prev-content" style="text-align:${D.alignment||'left'};font-size:${D.font_size||16}px;">${D.content||''}</div>`;
case 'show_more':return `<div class="prev-content"><div>${D.preview||''}</div><div style="margin-top:8px;padding:8px 16px;background:#f0f0f0;border-radius:4px;font-size:12px;color:#666;">[Hidden]</div></div>`;
case 'button_design':return `<div style="padding:8px 0;"><a class="prev-btn" style="background:${D.bg_color||'#107eb6'};color:${D.text_color||'#fff'};border-radius:${D.style==='pill'?'50px':D.style==='square'?'0':'4px'};padding:${D.size==='small'?'6px 16px':D.size==='large'?'14px 32px':'10px 24px'};">${D.icon?'<i class="'+esc(D.icon)+'" style="margin-right:6px;"></i>':''}${esc(D.text||'Click')}</a></div>`;
case 'detail_images':let dh=D.title?'<h3>'+esc(D.title)+'</h3>':'';dh+=D.content?'<div>'+D.content+'</div>':'';if((D.images||[]).length){dh+='<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:8px;margin-top:12px;">';dh+=D.images.map(i=>`<div><img src="${esc(imgUrl(i.url))}" style="width:100%;border-radius:4px;">${i.title?'<div style="font-size:11px;color:#666;margin-top:4px;">'+esc(i.title)+'</div>':''}</div>`).join('');dh+='</div>';}return `<div class="prev-content">${dh}</div>`;
case 'table':let th=D.title?'<h3 style="font-size:16px;margin-bottom:8px;">'+esc(D.title)+'</h3>':'';th+='<table class="prev-table"><thead><tr>';(D.columns||[]).forEach(c=>th+='<th>'+esc(c)+'</th>');th+='</tr></thead><tbody>';(D.rows||[]).forEach(r=>{th+='<tr>';r.forEach(c=>th+='<td>'+esc(c)+'</td>');th+='</tr>';});th+='</tbody></table>';return `<div class="prev-content">${th}</div>`;
case 'box':return `<div class="prev-box" style="background:${D.bg_color||'#1b2a47'};color:${D.text_color||'#fff'};padding:${D.padding||20}px;">${D.content||''}</div>`;
case 'image':return D.url?`<div style="padding:8px 0;"><img class="prev-image" src="${esc(imgUrl(D.url))}" style="max-width:100%;">${D.caption?'<div style="font-size:12px;color:#666;margin-top:4px;">'+esc(D.caption)+'</div>':''}</div>`:'';
case 'video':const vm=(D.url||'').match(/(?:v=|youtu\.be\/|v\/)([a-zA-Z0-9_-]+)/);return vm?`<div style="padding:8px 0;"><iframe src="https://www.youtube.com/embed/${vm[1]}?rel=0" style="width:100%;height:250px;border:none;border-radius:4px;" allowfullscreen></iframe></div>`:'';
case 'link':return `<div style="padding:8px 0;"><a href="${esc(D.url||'#')}" target="${D.target||'_self'}" style="color:#107eb6;text-decoration:underline;">${esc(D.text||D.url||'Link')}</a></div>`;
case 'file':return D.path?`<div style="padding:8px 0;"><a href="${esc(imgUrl(D.path))}" target="_blank" style="color:#107eb6;"><i class="fa-solid fa-download"></i> ${esc(D.label||'Download')}</a></div>`:'';
case 'divider':return `<hr class="prev-divider" style="border-top-color:${D.color||'#ddd'};border-top-width:${D.thickness||1}px;border-top-style:${D.divider_style||'solid'};">`;
case 'spacer':return `<div class="prev-spacer" style="height:${D.height||40}px;"></div>`;
case 'icon_text':return `<div style="padding:12px 0;text-align:center;"><i class="${esc(D.icon||'fa-solid fa-star')}" style="font-size:${D.icon_size||48}px;color:${D.icon_color||'#107eb6'};margin-bottom:8px;display:block;"></i>${D.title?'<h3 style="font-size:18px;margin:0 0 6px;">'+esc(D.title)+'</h3>':''}${D.content?'<p style="font-size:14px;color:#666;margin:0;">'+D.content+'</p>':''}</div>`;
case 'testimonial':return `<div style="padding:20px;background:${D.bg_color||'#f8f9fa'};border-radius:8px;margin:8px 0;"><div style="font-size:16px;font-style:italic;margin-bottom:12px;">"${esc(D.quote||'')}"</div><div style="display:flex;align-items:center;gap:10px;">${D.avatar?'<img src="'+esc(D.avatar)+'" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">':''}<div><strong>${esc(D.author||'')}</strong><div style="font-size:12px;color:#999;">${esc(D.role||'')}</div></div></div></div>`;
case 'team_member':return `<div style="padding:16px;text-align:center;">${D.photo?'<img src="'+esc(D.photo)+'" style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:8px;">':''}<h3 style="margin:0;">${esc(D.name||'')}</h3><div style="color:#107eb6;font-size:13px;">${esc(D.role||'')}</div>${D.bio?'<p style="font-size:13px;color:#666;margin-top:6px;">'+esc(D.bio)+'</p>':''}</div>`;
case 'pricing_table':return `<div style="padding:24px;background:${D.bg_color||'#fff'};border-radius:8px;text-align:center;border:1px solid #eee;">${D.title?'<h3 style="margin:0 0 8px;">'+esc(D.title)+'</h3>':''}${D.price?'<div style="font-size:32px;font-weight:700;margin:8px 0;">'+esc(D.price)+'</div>':''}${D.period?'<div style="font-size:13px;color:#999;">'+esc(D.period)+'</div>':''}${D.button_text?`<a href="${esc(D.button_url||'#')}" style="display:inline-block;padding:10px 24px;background:#107eb6;color:#fff;border-radius:4px;text-decoration:none;margin-top:12px;">${esc(D.button_text)}</a>`:''}</div>`;
case 'faq':return `<div style="padding:8px 0;">${(D.items||[]).map(i=>`<div style="border:1px solid #eee;border-radius:4px;margin-bottom:8px;"><div style="padding:12px 16px;font-weight:600;background:#f9f9f9;border-radius:4px;">${esc(i.question)}</div><div style="padding:12px 16px;font-size:14px;">${i.answer}</div></div>`).join('')}</div>`;
case 'social_links':return `<div style="padding:12px 0;display:flex;gap:12px;">${(D.platforms||[]).map(p=>p.url?`<a href="${esc(p.url)}" target="_blank" style="padding:8px 16px;background:#107eb6;color:#fff;border-radius:4px;text-decoration:none;font-size:13px;"><i class="${esc(p.icon)}"></i> ${esc(p.name)}</a>`:'').join('')}</div>`;
case 'map_embed':return D.address?`<div style="padding:8px 0;"><iframe src="https://maps.google.com/maps?q=${encodeURIComponent(D.address)}&z=${D.zoom||15}&output=embed" style="width:100%;height:${D.height||300}px;border:none;border-radius:4px;" allowfullscreen></iframe></div>`:'';
case 'countdown':return `<div style="padding:24px;background:${D.bg_color||'#003849'};color:${D.text_color||'#fff'};text-align:center;border-radius:8px;"><div style="font-size:24px;font-weight:700;">${esc(D.title||'Coming Soon')}</div></div>`;
case 'code_block':return `<div style="padding:16px;background:#1e1e1e;color:#d4d4d4;border-radius:4px;font-family:monospace;font-size:13px;overflow-x:auto;"><pre style="margin:0;">${esc(D.code||'')}</pre></div>`;
case 'raw_html':return `<div style="padding:8px 0;">${D.html||''}</div>`;
default:return '';
}}

// =============================================
// SERIALIZE
// =============================================
document.getElementById('page-form').addEventListener('submit',function(e){
    const layout=[];
    if(currentLayout==='canvas'){
        sketchRows.forEach(row=>{row.cols.forEach(col=>{col.zones.forEach(z=>{(zones[z.zoneId]||[]).forEach(el=>{layout.push({zone:z.zoneId,row:row.id,col:col.id,type:el.type,...el.data});});});});});
    } else {
        for(const z in zones)zones[z].forEach(el=>{layout.push({zone:z,type:el.type,...el.data});});
    }
    document.getElementById('content_layout_input').value=JSON.stringify(layout);
});

// =============================================
// INIT
// =============================================
@php $layoutJson = json_encode($page->content_layout ?: []); @endphp
const existingBlocks = {!! $layoutJson !!};

selectLayout(document.querySelector('[data-layout="{{ $currentLayout }}"]'));

if (existingBlocks && existingBlocks.length > 0) {
    existingBlocks.forEach(function(block) {
        const zoneId = block.zone || 'zone_0';
        if (!zones[zoneId]) { const keys = Object.keys(zones); if (keys.length) { /* use first available */ } else return; }
        const targetZone = zones[zoneId] ? zoneId : Object.keys(zones)[0];
        if (!targetZone) return;
        const elData = { ...block };
        delete elData.zone; delete elData.type; delete elData.row; delete elData.col;
        addElementToZone(targetZone, block.type, elData);
    });
    selectedElementId = null;
    showPropsEmpty();
    if (currentLayout !== 'canvas') renderAllZoneElements();
    else renderSketchCanvas();
}
</script>
@endsection
