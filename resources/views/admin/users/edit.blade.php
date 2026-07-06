@extends('layouts/admin')

@section('title', 'Edit User')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit User: {{ $user->name }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Update account details, manage role assignments, and control access privileges.</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">User Configuration</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
                @error('name')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role Assignment -->
            <div style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <h3 style="font-size: 15px; color: #fff; margin-bottom: 15px;">
                    <i class="fa-solid fa-user-shield" style="color: var(--primary);"></i> Assign Roles
                </h3>

                @if($user->hasRole('super-admin'))
                    <div class="alert alert-success" style="font-size: 12px; margin-bottom: 15px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <strong>Notice:</strong> This is the Super Administrator account. Role assignments cannot be modified.
                    </div>
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; opacity: {{ $user->hasRole('super-admin') ? 0.6 : 1 }};">
                    @foreach($roles as $role)
                        <label style="display: flex; align-items: center; gap: 10px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 6px; padding: 12px; cursor: pointer; transition: border-color 0.2s;">
                            <input type="checkbox" 
                                   name="roles[]" 
                                   value="{{ $role->id }}"
                                   style="accent-color: var(--primary); width: 16px; height: 16px;"
                                   {{ $user->hasRole('super-admin') ? 'disabled checked' : '' }}
                                   {{ in_array($role->id, old('roles', $activeRoles)) ? 'checked' : '' }}>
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

            <!-- User Info -->
            <div style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <h3 style="font-size: 15px; color: #fff; margin-bottom: 15px;">
                    <i class="fa-solid fa-circle-info" style="color: var(--primary);"></i> Account Info
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 13px;">
                    <div>
                        <span style="color: var(--text-muted);">User ID:</span>
                        <strong style="color: #fff;">#{{ $user->id }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--text-muted);">Email Verified:</span>
                        <strong style="color: {{ $user->email_verified_at ? 'var(--success)' : 'var(--danger)' }};">
                            {{ $user->email_verified_at ? $user->email_verified_at->format('d M Y') : 'Not verified' }}
                        </strong>
                    </div>
                    <div>
                        <span style="color: var(--text-muted);">Last Login:</span>
                        <strong style="color: #fff;">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never logged in' }}</strong>
                    </div>
                    <div>
                        <span style="color: var(--text-muted);">Status:</span>
                        @if($user->isBanned())
                            <span class="badge badge-danger" style="font-size: 10px;">Banned</span>
                        @else
                            <span class="badge badge-success" style="font-size: 10px;">Active</span>
                        @endif
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary" {{ $user->hasRole('super-admin') ? '' : '' }}>
                    <i class="fa-solid fa-floppy-disk"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
