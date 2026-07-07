@extends('layouts/admin')

@section('title', 'Verify Password Reset OTP')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">
        <i class="fa-solid fa-shield-halved" style="color: var(--accent);"></i> 2-Step Verification Required
    </h2>
    <p style="color: var(--text-muted); font-size: 14px;">
        Confirm password change action for <strong style="color: #fff;">{{ $user->name }}</strong>
    </p>
</div>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <div class="card-header" style="background: #1a273f; border-bottom: 1px solid var(--border-color);">
        <span class="card-title">Enter Verification Code</span>
    </div>
    <div class="card-body" style="padding: 25px;">
        <div class="alert alert-info" style="font-size: 13px; margin-bottom: 20px; background: rgba(16, 126, 182, 0.1); border-color: rgba(16, 126, 182, 0.2); color: #9fe2ff;">
            <i class="fa-solid fa-paper-plane"></i> A 6-digit OTP code has been sent to your administrator email address (<strong style="color: #fff;">{{ auth()->user()->email }}</strong>). Please verify the code below to complete this action.
        </div>

        <form action="{{ route('admin.users.reset-password.verify.submit', $user->id) }}" method="POST">
            @csrf

            <div class="form-group" style="text-align: center; margin-bottom: 25px;">
                <label for="code" class="form-label" style="display: block; margin-bottom: 10px; font-weight: 600; text-align: left; color: #a0aec0;">Verification Code (OTP)</label>
                <input type="text" id="code" name="code" class="form-control" placeholder="000000" maxlength="6" pattern="\d{6}" required autofocus style="background: #121b2d; border: 1px solid var(--border-color); color: #fff; padding: 12px; border-radius: 4px; font-size: 20px; text-align: center; letter-spacing: 6px; font-weight: 700; width: 100%; max-width: 250px; margin: 0 auto; display: block;">
                @error('code')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 8px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: space-between; align-items: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                <a href="{{ route('admin.users.reset-password', $user->id) }}" style="color: var(--text-muted); font-size: 13px; text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Back to config</a>
                <button type="submit" class="btn btn-primary" style="background-color: var(--accent); border: none; padding: 10px 20px; border-radius: 4px; font-weight: 600; cursor: pointer; color: #fff;">
                    <i class="fa-solid fa-circle-check"></i> Verify & Confirm
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
