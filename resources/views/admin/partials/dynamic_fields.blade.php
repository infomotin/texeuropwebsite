@php
    $fields = \App\Models\CustomFieldDefinition::where('module', $module)->orderBy('order')->get();
    $values = $model && is_array($model->custom_fields) ? $model->custom_fields : [];
@endphp

@if($fields->isNotEmpty())
    <div style="border-top: 1px solid var(--border-color); margin-top: 30px; padding-top: 20px;">
        <h4 style="color: var(--primary); font-size: 14px; font-weight: 600; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
            <i class="fa-solid fa-gears"></i> Custom Fields (Dynamic metadata)
        </h4>
        
        @foreach($fields as $field)
            @php
                $fieldName = "custom_fields[{$field->field_name}]";
                $fieldValue = old("custom_fields.{$field->field_name}", $values[$field->field_name] ?? '');
            @endphp
            
            <div class="form-group">
                <label for="custom_field_{{ $field->field_name }}" class="form-label">
                    {{ $field->field_label }}
                    @if(str_contains($field->validation_rules, 'required'))
                        <span style="color: var(--danger);">*</span>
                    @endif
                </label>
                
                @if($field->field_type === 'text')
                    <input type="text" 
                           id="custom_field_{{ $field->field_name }}" 
                           name="{{ $fieldName }}" 
                           value="{{ $fieldValue }}" 
                           class="form-control"
                           placeholder="Enter {{ strtolower($field->field_label) }}">
                           
                @elseif($field->field_type === 'number')
                    <input type="number" 
                           id="custom_field_{{ $field->field_name }}" 
                           name="{{ $fieldName }}" 
                           value="{{ $fieldValue }}" 
                           class="form-control"
                           placeholder="Enter {{ strtolower($field->field_label) }}">
                           
                @elseif($field->field_type === 'date')
                    <input type="date" 
                           id="custom_field_{{ $field->field_name }}" 
                           name="{{ $fieldName }}" 
                           value="{{ $fieldValue }}" 
                           class="form-control">
                           
                @elseif($field->field_type === 'textarea')
                    <textarea id="custom_field_{{ $field->field_name }}" 
                              name="{{ $fieldName }}" 
                              class="form-control" 
                              rows="4" 
                              placeholder="Enter {{ strtolower($field->field_label) }}">{{ $fieldValue }}</textarea>
                              
                @elseif($field->field_type === 'select')
                    <select id="custom_field_{{ $field->field_name }}" 
                            name="{{ $fieldName }}" 
                            class="form-control">
                        <option value="">-- Select Option --</option>
                        @foreach($field->options_array as $opt)
                            <option value="{{ $opt }}" {{ $fieldValue == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    
                @elseif($field->field_type === 'boolean')
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="hidden" name="{{ $fieldName }}" value="0">
                        <input type="checkbox" 
                               id="custom_field_{{ $field->field_name }}" 
                               name="{{ $fieldName }}" 
                               value="1" 
                               {{ $fieldValue ? 'checked' : '' }}
                               style="accent-color: var(--primary); cursor: pointer; width: 18px; height: 18px;">
                        <span style="font-size: 13px; color: var(--text-muted);">Enable / Yes</span>
                    </div>
                    
                @elseif($field->field_type === 'file')
                    @if($fieldValue)
                        <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 15px; background: var(--bg-card); padding: 8px; border-radius: 4px; border: 1px solid var(--border-color);">
                            @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $fieldValue))
                                <img src="{{ asset('storage/' . $fieldValue) }}" style="max-height: 50px; border-radius: 4px;">
                            @else
                                <i class="fa-solid fa-file" style="font-size: 24px; color: var(--secondary);"></i>
                            @endif
                            <div style="font-size: 11px; word-break: break-all;">
                                <a href="{{ asset('storage/' . $fieldValue) }}" target="_blank" style="color: var(--primary); text-decoration: underline;">
                                    View Uploaded File
                                </a>
                            </div>
                        </div>
                    @endif
                    <input type="file" 
                           id="custom_field_{{ $field->field_name }}" 
                           name="{{ $fieldName }}" 
                           class="form-control">
                    <small class="form-text">Choose file to upload (replaces existing file if selected).</small>
                @endif
                
                @error("custom_fields.{$field->field_name}")
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </div>
@endif
