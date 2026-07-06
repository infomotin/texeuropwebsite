@extends('layouts/admin')

@section('title', 'Edit Role')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Role: {{ $role->display_name }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Modify access privileges and information for this administrative role.</p>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Role Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="display_name" class="form-label">Role Display Name</label>
                <input type="text" id="display_name" name="display_name" class="form-control" placeholder="e.g. HR Manager" value="{{ old('display_name', $role->display_name) }}" required autofocus>
                @error('display_name')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Role Key Name (Read-only)</label>
                <input type="text" class="form-control" value="{{ $role->name }}" disabled style="opacity: 0.6;">
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Role Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Briefly describe what duties users with this role can execute...">{{ old('description', $role->description) }}</textarea>
                @error('description')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Granular permissions grid -->
            <div style="margin-top: 40px; border-top: 1px solid var(--border-color); padding-top: 30px;">
                <h3 style="font-size: 16px; color: #fff; margin-bottom: 20px;">
                    <i class="fa-solid fa-key" style="color: var(--primary);"></i> Granular Module Permissions
                </h3>
                
                @if($role->name === 'super-admin')
                    <div class="alert alert-success" style="font-size: 13px; margin-bottom: 20px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <strong>Notice:</strong> The Super Administrator role holds full system permissions by default. Access rights cannot be modified.
                    </div>
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; opacity: {{ $role->name === 'super-admin' ? 0.6 : 1 }};">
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
                                               {{ $role->name === 'super-admin' ? 'disabled checked' : '' }}
                                               {{ in_array($perm->id, old('permissions', $activePermissions)) ? 'checked' : '' }}>
                                        <label for="perm_{{ $perm->id }}" style="font-size: 12px; color: var(--text-main); cursor: pointer; user-select: none;">
                                            @php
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
                <button type="submit" class="btn btn-primary" {{ $role->name === 'super-admin' ? 'disabled' : '' }}>
                    <i class="fa-solid fa-floppy-disk"></i> Update Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
