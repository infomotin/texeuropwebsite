@extends('layouts/admin')

@section('title', 'Reset Password')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">
        <i class="fa-solid fa-key" style="color: var(--danger);"></i> Reset Password
    </h2>
    <p style="color: var(--text-muted); font-size: 14px;">
        Reset the password for <strong style="color: #fff;">{{ $user->name }}</strong> ({{ $user->email }})
    </p>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">New Password Configuration</span>
    </div>
    <div class="card-body">
        <div class="alert alert-warning" style="font-size: 12px; margin-bottom: 20px;">
            <i class="fa-solid fa-triangle-exclamation"></i> <strong>Warning:</strong> This will immediately invalidate the user's current password. The user will need to use the new password to log in.
        </div>

        <!-- User Info -->
        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 25px;">
            <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 18px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size: 15px; font-weight: 600; color: #fff;">{{ $user->name }}</div>
                <div style="font-size: 12px; color: var(--text-muted);">{{ $user->email }}</div>
            </div>
        </div>

        <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="password" class="form-label">New Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required autofocus>
                @error('password')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to reset this user\'s password?');">
                    <i class="fa-solid fa-key"></i> Reset Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
