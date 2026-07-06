@extends('layouts/admin')

@section('title', 'Custom Fields Manager')

@section('styles')
<style>
    .module-badge { font-size: 10px; padding: 3px 8px; border-radius: 4px; display: inline-block; }
    .module-badge-post { background: #e8f5e9; color: #2e7d32; }
    .module-badge-slider { background: #e3f2fd; color: #1565c0; }
    .module-badge-page { background: #f3e5f5; color: #7b1fa2; }
    .module-badge-notice { background: #fff3e0; color: #e65100; }
    .module-badge-header { background: #fce4ec; color: #c62828; }
    .module-badge-footer { background: #e0f2f1; color: #00695c; }
    .module-badge-contact { background: #f1f8e9; color: #558b2f; }
    .module-badge-job { background: #fbe9e7; color: #bf360c; }
    .module-badge-plan { background: #ede7f6; color: #4527a0; }
    .module-badge-image { background: #e0f7fa; color: #00838f; }
    .module-badge-video { background: #fff8e1; color: #f57f17; }

    .frontend-hint { font-size: 11px; color: var(--text-muted); margin-top: 2px; font-style: italic; }
    .preset-btn { font-size: 10px; padding: 2px 6px; border-radius: 3px; border: 1px solid var(--border-color); background: transparent; cursor: pointer; margin: 2px; color: var(--text-muted); }
    .preset-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
    .preset-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }
    .field-type-icon { width: 26px; text-align: center; display: inline-block; }
</style>
@endsection

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Custom Fields Manager</h2>
    <p style="color: var(--text-muted); font-size: 14px;">
        Add extra inputs (metadata) to any content module — blog posts, pages, sliders, etc. 
        Fields you define here appear automatically on the create/edit forms of each module.
    </p>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
    <!-- Left Column: Add Field Form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-plus"></i> Add New Field</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.custom_fields.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="module" class="form-label">Where does this field appear?</label>
                    <select name="module" id="module" class="form-control" required>
                        <option value="">-- Select Module --</option>
                        @foreach($modules as $key => $val)
                            <option value="{{ $key }}" {{ old('module') == $key ? 'selected' : '' }}>{{ $val['label'] }}</option>
                        @endforeach
                    </select>
                    <div id="module-description" class="frontend-hint" style="margin-top: 4px;">
                        @if(old('module') && isset($modules[old('module')]))
                            Appears on: {{ $modules[old('module')]['frontend'] }}
                        @endif
                    </div>
                    @error('module')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_name" class="form-label">Internal Key (database column name)</label>
                    <input type="text" name="field_name" id="field_name" class="form-control" placeholder="e.g. author_bio, department" value="{{ old('field_name') }}" required>
                    <small class="form-text">Lowercase letters, numbers, underscores only. Used in Blade templates to output this field's value.</small>
                    @error('field_name')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_label" class="form-label">Display Label (shown to editors)</label>
                    <input type="text" name="field_label" id="field_label" class="form-control" placeholder="e.g. Author Biography, Department Name" value="{{ old('field_label') }}" required>
                    @error('field_label')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_type" class="form-label">Input Type</label>
                    <select name="field_type" id="field_type" class="form-control" required>
                        <option value="text" data-icon="&#xf044;">Text Input (single line)</option>
                        <option value="textarea" data-icon="&#xf036;">Textarea (multi-line)</option>
                        <option value="select" data-icon="&#xf150;">Dropdown / Select</option>
                        <option value="number" data-icon="&#xf1ec;">Number</option>
                        <option value="date" data-icon="&#xf073;">Date picker</option>
                        <option value="boolean" data-icon="&#xf14a;">Checkbox (Yes / No toggle)</option>
                        <option value="file" data-icon="&#xf0ee;">File / Image Upload</option>
                    </select>
                    @error('field_type')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="options-group" style="display: none;">
                    <label for="options" class="form-label">Dropdown Choices</label>
                    <textarea name="options" id="options" class="form-control" rows="3" placeholder="Option A&#10;Option B&#10;Option C">{{ old('options') }}</textarea>
                    <small class="form-text">One choice per line. The editor will pick from these.</small>
                    @error('options')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="validation_rules" class="form-label">Validation Rules (optional)</label>
                    <input type="text" name="validation_rules" id="validation_rules" class="form-control" placeholder="e.g. required|max:255" value="{{ old('validation_rules') }}">
                    <div style="margin-top: 6px;">
                        <span style="font-size: 10px; color: var(--text-muted); display: block; margin-bottom: 3px;">Quick presets (click to fill):</span>
                        <button type="button" class="preset-btn" data-value="">None</button>
                        <button type="button" class="preset-btn" data-value="required">Required</button>
                        <button type="button" class="preset-btn" data-value="required|max:255">Required + Max 255</button>
                        <button type="button" class="preset-btn" data-value="nullable|url">Optional URL</button>
                        <button type="button" class="preset-btn" data-value="nullable|email">Optional Email</button>
                        <button type="button" class="preset-btn" data-value="nullable|integer|min:0">Optional Positive Int</button>
                        <button type="button" class="preset-btn" data-value="nullable|date">Optional Date</button>
                        <button type="button" class="preset-btn" data-value="required|image|mimes:jpg,png,webp|max:2048">Required Image</button>
                    </div>
                    <small class="form-text" style="display: block; margin-top: 4px;">
                        <a href="https://laravel.com/docs/validation#available-validation-rules" target="_blank" style="color: var(--primary);">Laravel validation rules</a> — pipe-separated and lowercase.
                    </small>
                    @error('validation_rules')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="order" class="form-label">Display Order</label>
                    <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}" required>
                    <small class="form-text">Lower numbers appear first on the form.</small>
                    @error('order')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-plus"></i> Save Custom Field
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Fields List -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-list"></i> Existing Fields</span>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($fieldsGrouped->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No custom fields yet. Create one on the left.</p>
            @else
                @foreach($fieldsGrouped as $modName => $fields)
                    <div style="background-color: var(--bg-card); padding: 10px 20px; border-bottom: 1px solid var(--border-color);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <span style="font-weight: 600; font-size: 13px; color: var(--primary); text-transform: uppercase;">
                                    <span class="module-badge module-badge-{{ $modName }}">{{ $modules[$modName]['label'] ?? ucfirst($modName) }}</span>
                                </span>
                                <div class="frontend-hint">
                                    <i class="fa-solid fa-location-dot"></i> {{ $modules[$modName]['frontend'] ?? '' }}
                                </div>
                            </div>
                            <span class="badge badge-info" style="font-size: 9px;">{{ $fields->count() }} field(s)</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table" style="margin-bottom: 15px;">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Key</th>
                                    <th>Type</th>
                                    <th>Validation</th>
                                    <th style="width: 60px; text-align: center;">Order</th>
                                    <th style="width: 100px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fields as $field)
                                <tr>
                                    <td><strong>{{ $field->field_label }}</strong></td>
                                    <td><code>{{ $field->field_name }}</code></td>
                                    <td>
                                        @php
                                            $typeIcons = ['text' => 'fa-solid fa-i-cursor', 'textarea' => 'fa-solid fa-align-left', 'select' => 'fa-solid fa-caret-down', 'number' => 'fa-solid fa-hashtag', 'date' => 'fa-solid fa-calendar', 'boolean' => 'fa-solid fa-toggle-on', 'file' => 'fa-solid fa-upload'];
                                            $icon = $typeIcons[$field->field_type] ?? 'fa-solid fa-question';
                                        @endphp
                                        <span class="badge badge-info" style="font-size: 10px;">
                                            <i class="{{ $icon }}" style="margin-right: 2px;"></i> {{ $field->field_type }}
                                        </span>
                                    </td>
                                    <td><code style="font-size: 10px;">{{ $field->validation_rules ?: '—' }}</code></td>
                                    <td style="text-align: center;">{{ $field->order }}</td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; justify-content: flex-end; gap: 6px;">
                                            <a href="{{ route('admin.custom_fields.edit', $field->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;" title="Edit Field">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('admin.custom_fields.destroy', $field->id) }}" method="POST" onsubmit="return confirm('Delete this field? This also removes its values from all existing records.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;" title="Delete Field">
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
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show/hide dropdown options
        const typeSelect = document.getElementById('field_type');
        const optionsGroup = document.getElementById('options-group');

        function toggleOptions() {
            optionsGroup.style.display = typeSelect.value === 'select' ? 'block' : 'none';
        }
        typeSelect.addEventListener('change', toggleOptions);
        toggleOptions();

        // Show module frontend description on selection
        const moduleSelect = document.getElementById('module');
        const moduleDesc = document.getElementById('module-description');
        const modules = @json($modules);

        moduleSelect.addEventListener('change', function() {
            const val = this.value;
            if (val && modules[val]) {
                moduleDesc.innerHTML = '<i class="fa-solid fa-location-dot"></i> Appears on: ' + modules[val].frontend;
            } else {
                moduleDesc.innerHTML = '';
            }
        });

        // Validation preset buttons
        const ruleInput = document.getElementById('validation_rules');
        document.querySelectorAll('.preset-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                ruleInput.value = this.getAttribute('data-value');
                document.querySelectorAll('.preset-btn').forEach(function(b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
    });
</script>
@endsection
