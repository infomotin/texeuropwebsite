@extends('layouts/admin')

@section('title', 'Add New Role')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Create Administrative Role</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Establish a new role and grant granular permissions to access control modules.</p>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Role Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="display_name" class="form-label">Role Display Name</label>
                <input type="text" id="display_name" name="display_name" class="form-control" placeholder="e.g. HR Manager" value="{{ old('display_name') }}" required autofocus>
                @error('display_name')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Role Key Name (Slug)</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. hr-manager" value="{{ old('name') }}" required>
                <small class="form-text">System identifier. Use only lowercase letters, numbers, and dashes.</small>
                @error('name')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Role Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Briefly describe what duties users with this role can execute...">{{ old('description') }}</textarea>
                @error('description')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Granular permissions grid -->
            <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 30px;">
                <h3 style="font-size: 16px; color: #fff; margin-bottom: 20px;"><i class="fa-solid fa-key" style="color: var(--primary);"></i> Granular Module Permissions</h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                    @foreach($permissions as $moduleName => $modulePerms)
                        <div style="background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: 6px; padding: 15px;">
                            <div style="font-weight: 600; color: var(--primary); font-size: 13px; text-transform: uppercase; margin-bottom: 12px; border-bottom: 1px solid var(--border-color); padding-bottom: 5px;">
                                {{ ucfirst(str_replace('_', ' ', $moduleName)) }}
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                @foreach($modulePerms as $perm)
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="checkbox" 
                                               id="perm_{{ $perm->id }}" 
                                               name="permissions[]" 
                                               value="{{ $perm->id }}"
                                               style="accent-color: var(--primary); cursor: pointer;"
                                               {{ is_array(old('permissions')) && in_array($perm->id, old('permissions')) ? 'checked' : '' }}>
                                        <label for="perm_{{ $perm->id }}" style="font-size: 12px; color: var(--text-main); cursor: pointer; user-select: none;">
                                            @php
                                                // Extract action prefix e.g. "view-posts" -> "view"
                                                $action = explode('-', $perm->name)[0];
                                            @endphp
                                            {{ ucfirst($action) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Create Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const displayInput = document.getElementById('display_name');

        displayInput.addEventListener('input', function() {
            if (!nameInput.value || nameInput.dataset.edited !== 'true') {
                nameInput.value = displayInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
            }
        });

        nameInput.addEventListener('change', function() {
            nameInput.dataset.edited = 'true';
        });
    });
</script>
@endsection
