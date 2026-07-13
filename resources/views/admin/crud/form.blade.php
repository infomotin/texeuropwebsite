@extends('layouts/admin')

@section('title', ($record ? 'Edit' : 'Create') . ' ' . $config['singular'])

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">{{ $record ? 'Edit' : 'Create' }} {{ $config['singular'] }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Fill out the fields to publish content to this module.</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">{{ $config['singular'] }} Details</span>
    </div>
    <div class="card-body">
        <form action="{{ $record ? route('admin.crud.update', [$module, $record->id]) : route('admin.crud.store', $module) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($record)
                @method('PUT')
            @endif

            @foreach($config['fields'] as $key => $fieldConf)
                @php
                    $label = $fieldConf['label'] ?? ucwords(str_replace(['_', '[', ']'], [' ', ' ', ' '], $key));
                    $isRequired = str_contains($fieldConf['rules'], 'required');
                    
                    // Resolve value
                    $val = '';
                    if (str_contains($key, '[')) {
                        // Array field, e.g. content_json[copyright] -> content_json.copyright
                        preg_match('/^([a-zA-Z0-9_]+)\[([a-zA-Z0-9_]+)\]$/', $key, $matches);
                        if (count($matches) === 3) {
                            $parent = $matches[1];
                            $child = $matches[2];
                            $dotNotation = "{$parent}.{$child}";
                            $val = old($dotNotation, $record->$parent[$child] ?? '');
                        }
                    } else {
                        $val = old($key, $record->$key ?? '');
                    }
                    
                    // Convert arrays to newline-separated string for textarea display
                    if (is_array($val)) {
                        $val = implode("\n", $val);
                    }
                    
                    $isDisabled = !empty($fieldConf['disabled']);
                @endphp

                <div class="form-group">
                    <label class="form-label" for="field_{{ $key }}">
                        {{ $label }}
                        @if($isRequired && !$isDisabled)
                            <span style="color: var(--danger);">*</span>
                        @endif
                    </label>

                    @if($fieldConf['type'] === 'text')
                        <input type="text" id="field_{{ $key }}" name="{{ $key }}" class="form-control" value="{{ $val }}" placeholder="Enter {{ strtolower($label) }}" {{ $isDisabled ? 'disabled' : '' }}>
                        
                    @elseif($fieldConf['type'] === 'number')
                        <input type="number" id="field_{{ $key }}" name="{{ $key }}" class="form-control" value="{{ $val }}" placeholder="Enter {{ strtolower($label) }}" {{ $isDisabled ? 'disabled' : '' }}>
                        
                    @elseif($fieldConf['type'] === 'date')
                        <input type="date" id="field_{{ $key }}" name="{{ $key }}" class="form-control" value="{{ $val ? ($val instanceof \Carbon\Carbon ? $val->format('Y-m-d') : substr($val, 0, 10)) : '' }}" {{ $isDisabled ? 'disabled' : '' }}>
                        
                    @elseif($fieldConf['type'] === 'textarea')
                        <textarea id="field_{{ $key }}" name="{{ $key }}" class="form-control" rows="6" placeholder="Enter {{ strtolower($label) }}" {{ $isDisabled ? 'disabled' : '' }}>{{ $val }}</textarea>
                        
                    @elseif($fieldConf['type'] === 'select')
                        <select id="field_{{ $key }}" name="{{ $key }}" class="form-control" {{ $isDisabled ? 'disabled' : '' }}>
                            @foreach($fieldConf['options'] as $opt)
                                <option value="{{ $opt }}" {{ $val == $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                            @endforeach
                        </select>

                    @elseif($fieldConf['type'] === 'select_model')
                        @php
                            $modelClass = $fieldConf['model'];
                            $displayField = $fieldConf['display'] ?? 'name';
                            $options = $modelClass::orderBy($displayField)->get();
                        @endphp
                        <select id="field_{{ $key }}" name="{{ $key }}" class="form-control" {{ $isDisabled ? 'disabled' : '' }}>
                            <option value="">-- Select {{ $label }} --</option>
                            @foreach($options as $option)
                                <option value="{{ $option->id }}" {{ $val == $option->id ? 'selected' : '' }}>{{ $option->$displayField }}</option>
                            @endforeach
                        </select>
                        
                    @elseif($fieldConf['type'] === 'file')
                        @if($val)
                            <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 15px; background: var(--bg-card); padding: 8px; border-radius: 4px; border: 1px solid var(--border-color);">
                                @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $val))
                                    <img src="{{ asset('storage/' . $val) }}" style="max-height: 50px; border-radius: 4px;">
                                @else
                                    <i class="fa-solid fa-file" style="font-size: 24px; color: var(--secondary);"></i>
                                @endif
                                <div style="font-size: 11px;">
                                    <a href="{{ asset('storage/' . $val) }}" target="_blank" style="color: var(--primary); text-decoration: underline;">
                                        View Uploaded File
                                    </a>
                                </div>
                            </div>
                        @endif
                        <input type="file" id="field_{{ $key }}" name="{{ $key }}" class="form-control" {{ $isDisabled ? 'disabled' : '' }}>
                    @endif

                    @php
                        // Format errors mapping: e.g. content_json[copyright] -> content_json.copyright
                        $errorKey = str_replace(['[', ']'], ['.', ''], $key);
                    @endphp
                    @error($errorKey)
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach

            <!-- Inject Custom Dynamic Metadata Fields -->
            @include('admin.partials.dynamic_fields', ['module' => $module, 'model' => $record])

            <!-- Inject Translation Tabs Component -->
            @include('admin.partials.translations', ['module' => $module, 'model' => $record])

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.crud.index', $module) }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $record ? 'Save Changes' : 'Publish Content' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
