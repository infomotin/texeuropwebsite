@extends('layouts/admin')

@section('title', 'Dynamic Form Builder Settings')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Form Field Configuration</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Configure custom form fields for content modules dynamically without altering code. Custom fields are saved as metadata.</p>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
    <!-- Left Column: Add Field Form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Add Custom Field</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.custom_fields.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="module" class="form-label">Target Module</label>
                    <select name="module" id="module" class="form-control" required>
                        <option value="">-- Select Module --</option>
                        @foreach($modules as $key => $val)
                            <option value="{{ $key }}" {{ old('module') == $key ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                    @error('module')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_name" class="form-label">Field Name (Unique Key)</label>
                    <input type="text" name="field_name" id="field_name" class="form-control" placeholder="e.g. author_bio, read_time" value="{{ old('field_name') }}" required>
                    <small class="form-text">Lowercase letters, numbers, and underscores only.</small>
                    @error('field_name')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_label" class="form-label">Field Label (Display Name)</label>
                    <input type="text" name="field_label" id="field_label" class="form-control" placeholder="e.g. Author Biography" value="{{ old('field_label') }}" required>
                    @error('field_label')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="field_type" class="form-label">Field Input Type</label>
                    <select name="field_type" id="field_type" class="form-control" required>
                        <option value="text">Text Input</option>
                        <option value="textarea">Textarea (Multi-line)</option>
                        <option value="select">Dropdown Select</option>
                        <option value="number">Number</option>
                        <option value="date">Date picker</option>
                        <option value="boolean">Checkbox (Yes/No)</option>
                        <option value="file">File/Image Upload</option>
                    </select>
                    @error('field_type')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="options-group" style="display: none;">
                    <label for="options" class="form-label">Dropdown Options</label>
                    <textarea name="options" id="options" class="form-control" rows="3" placeholder="Option A&#10;Option B&#10;Option C">{{ old('options') }}</textarea>
                    <small class="form-text">Enter one option per line.</small>
                    @error('options')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="validation_rules" class="form-label">Laravel Validation Rules</label>
                    <input type="text" name="validation_rules" id="validation_rules" class="form-control" placeholder="e.g. required|string|max:255" value="{{ old('validation_rules') }}">
                    <small class="form-text">e.g., required, nullable, url, email, integer, etc.</small>
                    @error('validation_rules')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="order" class="form-label">Display Order</label>
                    <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}" required>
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
            <span class="card-title">Existing Custom Fields</span>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($fieldsGrouped->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No custom fields configured yet. Create one on the left.</p>
            @else
                @foreach($fieldsGrouped as $modName => $fields)
                    <div style="background-color: var(--bg-card); padding: 10px 20px; font-weight: 600; font-size: 13px; color: var(--primary); text-transform: uppercase; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                        <span>{{ $modules[$modName] ?? ucfirst($modName) }} Fields</span>
                        <span class="badge badge-info" style="font-size: 9px;">{{ $fields->count() }} field(s)</span>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table" style="margin-bottom: 15px;">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Key (DB Name)</th>
                                    <th>Type</th>
                                    <th>Validation</th>
                                    <th style="width: 100px; text-align: center;">Order</th>
                                    <th style="width: 120px; text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fields as $field)
                                <tr>
                                    <td><strong>{{ $field->field_label }}</strong></td>
                                    <td><code>{{ $field->field_name }}</code></td>
                                    <td>
                                        <span class="badge badge-info" style="font-size: 10px;">{{ $field->field_type }}</span>
                                    </td>
                                    <td><code>{{ $field->validation_rules ?: 'none' }}</code></td>
                                    <td style="text-align: center;">{{ $field->order }}</td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                            <a href="{{ route('admin.custom_fields.edit', $field->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;" title="Edit Field">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('admin.custom_fields.destroy', $field->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this custom field? This will delete associated metadata values in records.');">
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
        toggleOptions(); // run on page load
    });
</script>
@endsection
