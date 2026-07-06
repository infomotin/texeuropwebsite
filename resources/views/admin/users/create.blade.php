@extends('layouts/admin')

@section('title', 'Add New User')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Create New User</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Set up a new administrative account with role assignment and access privileges.</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">User Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. John Smith" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="e.g. john@texeurop.com" value="{{ old('email') }}" required>
                @error('email')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                    @error('password')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                </div>
            </div>

            <!-- Role Assignment -->
            <div style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <h3 style="font-size: 15px; color: #fff; margin-bottom: 15px;">
                    <i class="fa-solid fa-user-shield" style="color: var(--primary);"></i> Assign Roles
                </h3>
                <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 15px;">Select one or more roles to grant module access.</p>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px;">
                    @foreach($roles as $role)
                        <label style="display: flex; align-items: center; gap: 10px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 6px; padding: 12px; cursor: pointer; transition: border-color 0.2s;">
                            <input type="checkbox" 
                                   name="roles[]" 
                                   value="{{ $role->id }}"
                                   style="accent-color: var(--primary); width: 16px; height: 16px;"
                                   {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                            <div>
                                <div style="font-size: 13px; font-weight: 600; color: #fff;">{{ $role->display_name }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $role->name }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 8px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
