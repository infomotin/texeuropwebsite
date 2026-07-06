@extends('layouts/admin')

@section('title', 'Edit Custom Field')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Custom Field: {{ $customField->field_label }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Modify properties for the custom field <code>{{ $customField->field_name }}</code> in module <code>{{ $modules[$customField->module] ?? $customField->module }}</code>.</p>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Modify Field Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.custom_fields.update', $customField->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Target Module (Read-only)</label>
                <input type="text" class="form-control" value="{{ $modules[$customField->module] ?? $customField->module }}" disabled style="opacity: 0.6;">
            </div>

            <div class="form-group">
                <label class="form-label">Field Name Key (Read-only)</label>
                <input type="text" class="form-control" value="{{ $customField->field_name }}" disabled style="opacity: 0.6;">
            </div>

            <div class="form-group">
                <label for="field_label" class="form-label">Field Label (Display Name)</label>
                <input type="text" name="field_label" id="field_label" class="form-control" value="{{ old('field_label', $customField->field_label) }}" required>
                @error('field_label')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="field_type" class="form-label">Field Input Type</label>
                <select name="field_type" id="field_type" class="form-control" required>
                    <option value="text" {{ $customField->field_type == 'text' ? 'selected' : '' }}>Text Input</option>
                    <option value="textarea" {{ $customField->field_type == 'textarea' ? 'selected' : '' }}>Textarea (Multi-line)</option>
                    <option value="select" {{ $customField->field_type == 'select' ? 'selected' : '' }}>Dropdown Select</option>
                    <option value="number" {{ $customField->field_type == 'number' ? 'selected' : '' }}>Number</option>
                    <option value="date" {{ $customField->field_type == 'date' ? 'selected' : '' }}>Date picker</option>
                    <option value="boolean" {{ $customField->field_type == 'boolean' ? 'selected' : '' }}>Checkbox (Yes/No)</option>
                    <option value="file" {{ $customField->field_type == 'file' ? 'selected' : '' }}>File/Image Upload</option>
                </select>
                @error('field_type')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="options-group" style="display: {{ $customField->field_type == 'select' ? 'block' : 'none' }};">
                <label for="options" class="form-label">Dropdown Options</label>
                <textarea name="options" id="options" class="form-control" rows="3" placeholder="Option A&#10;Option B&#10;Option C">{{ old('options', $customField->options) }}</textarea>
                <small class="form-text">Enter one option per line.</small>
                @error('options')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="validation_rules" class="form-label">Laravel Validation Rules</label>
                <input type="text" name="validation_rules" id="validation_rules" class="form-control" value="{{ old('validation_rules', $customField->validation_rules) }}" placeholder="e.g. required|string|max:255">
                <small class="form-text">e.g., required, nullable, url, email, integer, etc.</small>
                @error('validation_rules')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="order" class="form-label">Display Order</label>
                <input type="number" name="order" id="order" class="form-control" value="{{ old('order', $customField->order) }}" required>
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
            if (typeSelect.value === 'select') {
                optionsGroup.style.display = 'block';
            } else {
                optionsGroup.style.display = 'none';
            }
        }

        typeSelect.addEventListener('change', toggleOptions);
    });
</script>
@endsection
