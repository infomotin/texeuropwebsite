@extends('layouts/admin')

@section('title', 'Edit Custom Field')

@section('styles')
<style>
    .preset-btn { font-size: 10px; padding: 2px 6px; border-radius: 3px; border: 1px solid var(--border-color); background: transparent; cursor: pointer; margin: 2px; color: var(--text-muted); }
    .preset-btn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
    .preset-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }
    .frontend-hint { font-size: 11px; color: var(--text-muted); margin-top: 2px; font-style: italic; }
</style>
@endsection

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Custom Field</h2>
    <p style="color: var(--text-muted); font-size: 14px;">
        Modify <code>{{ $customField->field_name }}</code> in module <strong>{{ $modules[$customField->module]['label'] ?? $customField->module }}</strong>.
        <span class="frontend-hint" style="display: inline; margin-left: 8px;">
            <i class="fa-solid fa-location-dot"></i> Appears on: {{ $modules[$customField->module]['frontend'] ?? '' }}
        </span>
    </p>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-pen-to-square"></i> Modify Field Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.custom_fields.update', $customField->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Module (read-only)</label>
                <input type="text" class="form-control" value="{{ $modules[$customField->module]['label'] ?? $customField->module }}" disabled style="opacity: 0.6;">
            </div>

            <div class="form-group">
                <label class="form-label">Internal Key (read-only)</label>
                <input type="text" class="form-control" value="{{ $customField->field_name }}" disabled style="opacity: 0.6;">
                <small class="form-text">Used in Blade templates via <code>{{ '$model->custom_fields' }}['{{ $customField->field_name }}']</code></small>
            </div>

            <div class="form-group">
                <label for="field_label" class="form-label">Display Label (shown to editors)</label>
                <input type="text" name="field_label" id="field_label" class="form-control" value="{{ old('field_label', $customField->field_label) }}" required>
                @error('field_label')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="field_type" class="form-label">Input Type</label>
                <select name="field_type" id="field_type" class="form-control" required>
                    <option value="text" {{ $customField->field_type == 'text' ? 'selected' : '' }}>Text Input (single line)</option>
                    <option value="textarea" {{ $customField->field_type == 'textarea' ? 'selected' : '' }}>Textarea (multi-line)</option>
                    <option value="select" {{ $customField->field_type == 'select' ? 'selected' : '' }}>Dropdown / Select</option>
                    <option value="number" {{ $customField->field_type == 'number' ? 'selected' : '' }}>Number</option>
                    <option value="date" {{ $customField->field_type == 'date' ? 'selected' : '' }}>Date picker</option>
                    <option value="boolean" {{ $customField->field_type == 'boolean' ? 'selected' : '' }}>Checkbox (Yes / No toggle)</option>
                    <option value="file" {{ $customField->field_type == 'file' ? 'selected' : '' }}>File / Image Upload</option>
                </select>
                @error('field_type')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="options-group" style="display: {{ $customField->field_type == 'select' ? 'block' : 'none' }};">
                <label for="options" class="form-label">Dropdown Choices</label>
                <textarea name="options" id="options" class="form-control" rows="3" placeholder="One choice per line">{{ old('options', $customField->options) }}</textarea>
                <small class="form-text">One choice per line. Editors will pick from these.</small>
                @error('options')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="validation_rules" class="form-label">Validation Rules (optional)</label>
                <input type="text" name="validation_rules" id="validation_rules" class="form-control" value="{{ old('validation_rules', $customField->validation_rules) }}" placeholder="e.g. required|max:255">
                <div style="margin-top: 6px;">
                    <span style="font-size: 10px; color: var(--text-muted); display: block; margin-bottom: 3px;">Quick presets:</span>
                    <button type="button" class="preset-btn" data-value="">None</button>
                    <button type="button" class="preset-btn" data-value="required">Required</button>
                    <button type="button" class="preset-btn" data-value="required|max:255">Required + Max 255</button>
                    <button type="button" class="preset-btn" data-value="nullable|url">Optional URL</button>
                    <button type="button" class="preset-btn" data-value="nullable|email">Optional Email</button>
                    <button type="button" class="preset-btn" data-value="nullable|integer|min:0">Optional Positive Int</button>
                    <button type="button" class="preset-btn" data-value="nullable|date">Optional Date</button>
                    <button type="button" class="preset-btn" data-value="required|image|mimes:jpg,png,webp|max:2048">Required Image</button>
                </div>
                @error('validation_rules')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="order" class="form-label">Display Order</label>
                <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $customField->order) }}" required>
                <small class="form-text">Lower numbers appear first on the form.</small>
                @error('order')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px;">
                <a href="{{ route('admin.custom_fields.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Update Field
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('field_type');
        const optionsGroup = document.getElementById('options-group');

        function toggleOptions() {
            optionsGroup.style.display = typeSelect.value === 'select' ? 'block' : 'none';
        }
        typeSelect.addEventListener('change', toggleOptions);

        // Validation preset buttons
        const ruleInput = document.getElementById('validation_rules');
        document.querySelectorAll('.preset-btn').forEach(function(btn) {
            if (ruleInput.value === btn.getAttribute('data-value')) {
                btn.classList.add('active');
            }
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
