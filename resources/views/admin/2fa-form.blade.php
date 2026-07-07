<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Verification | {{ $siteBasic['website_name'] ?: 'TexEurop' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body style="background-color: var(--bg-darker);">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-logo" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;">
                @if(!empty($siteBasic['logo']))
                    <img src="{{ asset('storage/' . $siteBasic['logo']) }}" alt="{{ $siteBasic['website_name'] }}" style="max-height: 50px; max-width: 150px; object-fit: contain;">
                @endif
                <div style="font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">
                    @if(!empty($siteBasic['website_name']))
                        @php
                            $name = $siteBasic['website_name'];
                            $parts = explode(' ', $name, 2);
                            $firstPart = $parts[0] ?? 'TEX';
                            $secondPart = $parts[1] ?? 'EUROP';
                        @endphp
                        {{ $firstPart }}@if($secondPart)<span style="color: #ffffff;"> {{ $secondPart }}</span>@endif
                    @else
                        TEX<span style="color: #ffffff;">EUROP</span>
                    @endif
                </div>
                <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; margin-top: 2px; letter-spacing: 2px;">
                    Two-Factor Authentication
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.login.2fa.verify') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="code">Verification Code</label>
                    <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror"
                           placeholder="Enter 6-digit code" maxlength="6" inputmode="numeric" pattern="[0-9]*"
                           style="font-size:24px;letter-spacing:8px;text-align:center;font-family:monospace" required autofocus>
                    @error('code')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                    @if(session('error'))
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ session('error') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; height: 42px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">
                    <i class="fa-solid fa-shield-check"></i> Verify & Sign In
                </button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('admin.login') }}" style="color: var(--primary); font-size: 12px; text-decoration: none;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
