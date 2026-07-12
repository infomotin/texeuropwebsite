@extends('layouts.admin')

@section('title', isset($record) ? 'Edit ' . $config['singular'] : 'Create ' . $config['singular'])

@section('content')
<div style="max-width: 800px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;">
                <i class="fa-solid fa-database" style="color: var(--primary);"></i>
                {{ isset($record) ? 'Edit ' . $config['singular'] : 'Create ' . $config['singular'] }}
            </h2>
            <p style="color: var(--text-muted); font-size: 14px;">
                {{ $config['title'] ?? 'DPP Entity' }} Management
            </p>
        </div>
        <a href="{{ route('admin.dpp-crud.index', $entity) }}" class="btn btn-secondary" style="background: var(--border-color);">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ isset($record) ? 'Edit' : 'Create' }} {{ $config['singular'] }}</span>
        </div>
        <div class="card-body">
            <form action="{{ isset($record) ? route('admin.dpp-crud.update', [$entity, $record->id]) : route('admin.dpp-crud.store', $entity) }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($record)) @method('PUT') @endif

                @foreach($config['rules'] as $field => $rule)
                    @php
                        $label = ucfirst(str_replace('_', ' ', $field));
                        $type = 'text';
                        $options = null;
                        $required = str_contains($rule, 'required');
                        
                        // Check for extra_fields config
                        $extra = $config['extra_fields'][$field] ?? null;
                        if ($extra) {
                            $type = $extra['type'] ?? 'text';
                            $options = $extra['options'] ?? null;
                            $label = $extra['label'] ?? $label;
                        }
                        
                        // Auto-detect type from rule
                        if (!$extra) {
                            if (str_contains($rule, 'email')) $type = 'email';
                            elseif (str_contains($rule, 'select') || str_contains($rule, 'in:')) $type = 'select';
                            elseif (str_contains($rule, 'exists:')) $type = 'select_model';
                            elseif (str_contains($rule, 'date')) $type = 'date';
                            elseif (str_contains($rule, 'textarea')) $type = 'textarea';
                            elseif (str_contains($rule, 'file')) $type = 'file';
                        }
                        
                        $value = old($field, $record->$field ?? '');
                    @endphp

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="form-label" for="{{ $field }}">
                            {{ $label }}
                            @if($required) <span style="color: var(--danger);">*</span> @endif
                        </label>

                        @if($type === 'select' && $options)
                            <select name="{{ $field }}" id="{{ $field }}" class="form-control" {{ $required ? 'required' : '' }}>
                                <option value="">— Select —</option>
                                @foreach($options as $opt)
                                    <option value="{{ $opt }}" {{ $value == $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                                @endforeach
                            </select>

                        @elseif($type === 'select_model')
                            @php
                                $modelClass = $extra['model'] ?? null;
                                $display = $extra['display'] ?? 'name';
                                $items = $modelClass ? $modelClass::orderBy($display)->get() : collect();
                            @endphp
                            <select name="{{ $field }}" id="{{ $field }}" class="form-control" {{ $required ? 'required' : '' }}>
                                <option value="">— Select —</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ $value == $item->id ? 'selected' : '' }}>
                                        {{ $item->$display }}
                                    </option>
                                @endforeach
                            </select>

                        @elseif($type === 'textarea')
                            <textarea name="{{ $field }}" id="{{ $field }}" class="form-control" rows="3" {{ $required ? 'required' : '' }}>{{ $value }}</textarea>

                        @elseif($type === 'file')
                            <input type="file" name="{{ $field }}" id="{{ $field }}" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if($value)
                                <div style="margin-top: 5px; font-size: 12px;">
                                    <a href="{{ asset('storage/' . $value) }}" target="_blank" style="color: var(--primary);">
                                        <i class="fa-solid fa-file"></i> View current file
                                    </a>
                                </div>
                            @endif

                        @else
                            <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" class="form-control" 
                                   value="{{ $value }}" {{ $required ? 'required' : '' }}>
                        @endif

                        @error($field) 
                            <div style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> 
                        @enderror
                    </div>
                @endforeach

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('admin.dpp-crud.index', $entity) }}" class="btn btn-secondary" style="background: var(--border-color);">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> {{ isset($record) ? 'Save Changes' : 'Create ' . $config['singular'] }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection