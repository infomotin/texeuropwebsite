@extends('layouts/admin')

@section('title', 'Section Manager')

@section('styles')
<style>
.sortable-ghost { opacity: 0.4; background: var(--bg-card); }
.sortable-drag { box-shadow: 0 8px 25px rgba(0,0,0,0.3); }
.section-row { transition: all 0.2s; cursor: grab; }
.section-row:hover { background: rgba(36,202,161,0.03); }
.section-row:active { cursor: grabbing; }
.toggle-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
.toggle-switch input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: var(--border-color); border-radius: 12px; transition: 0.3s; }
.toggle-slider:before { content: ''; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: 0.3s; }
.toggle-switch input:checked + .toggle-slider { background: var(--primary); }
.toggle-switch input:checked + .toggle-slider:before { transform: translateX(20px); }
.drag-handle { color: var(--text-muted); font-size: 16px; cursor: grab; }
.drag-handle:active { cursor: grabbing; }
.section-preview { display: flex; align-items: center; gap: 12px; }
.section-icon { width: 36px; height: 36px; background: var(--bg-card); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px; color: var(--primary); flex-shrink: 0; }
.section-meta { display: flex; gap: 8px; align-items: center; }
.section-key { font-size: 10px; color: var(--text-muted); background: var(--bg-card); padding: 2px 6px; border-radius: 3px; font-family: monospace; }
.badge-active { background: rgba(36,202,161,0.15); color: var(--primary); }
.badge-inactive { background: rgba(255,77,77,0.15); color: var(--danger); }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Section Manager</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Drag and drop to reorder homepage sections. Toggle visibility on/off.</p>
    </div>
    <button onclick="document.getElementById('addSectionModal').classList.add('active')" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add Section
    </button>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Homepage Sections ({{ $sections->count() }} total)</span>
        <span style="font-size: 12px; color: var(--text-muted);"><i class="fa-solid fa-arrows-up-down"></i> Drag rows to reorder</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($sections->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No sections found. Add a section to start building the homepage.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;"></th>
                            <th>Section</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Background</th>
                            <th>Padding</th>
                            <th style="width: 120px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sectionsList">
                        @foreach($sections as $section)
                        <tr class="section-row" data-id="{{ $section->id }}">
                            <td>
                                <span class="drag-handle"><i class="fa-solid fa-grip-vertical"></i></span>
                            </td>
                            <td>
                                <div class="section-preview">
                                    <div class="section-icon"><i class="fa-solid fa-layer-group"></i></div>
                                    <div>
                                        <strong style="color: #fff;">{{ $section->title }}</strong>
                                        <div class="section-key">{{ $section->key }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.sections.toggle', $section->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <label class="toggle-switch">
                                        <input type="checkbox" {{ $section->is_active ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="toggle-slider"></span>
                                    </label>
                                </form>
                            </td>
                            <td><span style="color: var(--text-muted); font-size: 13px;">#{{ $section->sort_order }}</span></td>
                            <td>
                                <span style="font-size: 12px; color: var(--text-muted);">
                                    {{ $section->bg_type === 'alt' ? 'Alternate BG' : ($section->bg_type === 'dark' ? 'Dark BG' : 'Default') }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 12px; color: var(--text-muted);">{{ $section->padding_top }}px / {{ $section->padding_bottom }}px</span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                    <button onclick="editSection({{ $section }})" class="btn btn-warning btn-sm" style="padding: 4px 8px;" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.sections.destroy', $section->id) }}" method="POST" onsubmit="return confirm('Delete this section?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal-overlay" id="addSectionModal">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid var(--border-color);">
            <h3 style="font-weight: 600; color: #fff;">Add New Section</h3>
            <button onclick="document.getElementById('addSectionModal').classList.remove('active')" style="background: none; border: none; color: var(--text-muted); font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form action="{{ route('admin.sections.store') }}" method="POST" style="padding: 20px;">
            @csrf
            <div class="form-group">
                <label class="form-label">Section Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Hero Slider" required>
            </div>
            <div class="form-group">
                <label class="form-label">Section Key (slug)</label>
                <input type="text" name="key" class="form-control" placeholder="e.g. hero_slider" required pattern="[a-z_]+">
                <div class="form-text">Lowercase, underscores only. Unique identifier.</div>
            </div>
            <div class="form-group">
                <label class="form-label">Background Style</label>
                <select name="bg_type" class="form-control">
                    <option value="default">Default</option>
                    <option value="alt">Alternate Background</option>
                    <option value="dark">Dark Section</option>
                </select>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Padding Top (px)</label>
                    <input type="number" name="padding_top" class="form-control" value="80">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Padding Bottom (px)</label>
                    <input type="number" name="padding_bottom" class="form-control" value="80">
                </div>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('addSectionModal').classList.remove('active')" class="btn btn-secondary" style="background: var(--border-color);">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Section</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal-overlay" id="editSectionModal">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-bottom: 1px solid var(--border-color);">
            <h3 style="font-weight: 600; color: #fff;">Edit Section</h3>
            <button onclick="document.getElementById('editSectionModal').classList.remove('active')" style="background: none; border: none; color: var(--text-muted); font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form id="editSectionForm" method="POST" style="padding: 20px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Section Title</label>
                <input type="text" name="title" id="editTitle" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Background Style</label>
                <select name="bg_type" id="editBgType" class="form-control">
                    <option value="default">Default</option>
                    <option value="alt">Alternate Background</option>
                    <option value="dark">Dark Section</option>
                </select>
            </div>
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Padding Top (px)</label>
                    <input type="number" name="padding_top" id="editPaddingTop" class="form-control">
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Padding Bottom (px)</label>
                    <input type="number" name="padding_bottom" id="editPaddingBottom" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="is_active" id="editIsActive" class="form-control">
                    <option value="1">Active (Visible)</option>
                    <option value="0">Inactive (Hidden)</option>
                </select>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('editSectionModal').classList.remove('active')" class="btn btn-secondary" style="background: var(--border-color);">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
function editSection(section) {
    document.getElementById('editSectionForm').action = '/admin/sections/' + section.id;
    document.getElementById('editTitle').value = section.title;
    document.getElementById('editBgType').value = section.bg_type;
    document.getElementById('editPaddingTop').value = section.padding_top;
    document.getElementById('editPaddingBottom').value = section.padding_bottom;
    document.getElementById('editIsActive').value = section.is_active ? '1' : '0';
    document.getElementById('editSectionModal').classList.add('active');
}

document.addEventListener('DOMContentLoaded', function() {
    var el = document.getElementById('sectionsList');
    if (el) {
        new Sortable(el, {
            handle: '.drag-handle',
            animation: 200,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            onEnd: function() {
                var order = [];
                el.querySelectorAll('.section-row').forEach(function(row) {
                    order.push(row.getAttribute('data-id'));
                });
                fetch('{{ route("admin.sections.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ order: order })
                }).then(function(response) {
                    return response.json();
                }).then(function(data) {
                    if (data.success) {
                        // Reload to update order numbers
                        location.reload();
                    }
                });
            }
        });
    }
});
</script>
@endsection
