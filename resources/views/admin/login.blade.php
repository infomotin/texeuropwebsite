<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | {{ $siteBasic['website_name'] ?: 'TexEurop' }} Control Panel</title>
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
                    Control Panel Access
                </div>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                @honeypot

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="admin@texeurop.com" required autofocus>
                    @error('email')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="........" required>
                    @error('password')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                @if($captchaQuestion ?? false)
                    <div class="form-group">
                        <label for="captcha">
                            <i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> {{ $captchaQuestion }}
                        </label>
                        <input type="text" id="captcha" name="captcha" class="form-control @error('captcha') is-invalid @enderror"
                               placeholder="Your answer" inputmode="numeric" pattern="[0-9]*" required>
                        @error('captcha')
                            <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-bottom: 25px;">
                    <input type="checkbox" id="remember" name="remember" style="accent-color: var(--primary); cursor: pointer;">
                    <label for="remember" style="font-size: 12px; color: var(--text-muted); cursor: pointer; user-select: none;">Remember this device</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; height: 42px; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </button>
            </form>

            <div style="text-align: center; margin-top: 30px; font-size: 11px; color: var(--text-muted);">
                {{ $siteBasic['website_name'] ?: 'TexEurop' }} Admin System v{{ \App\Models\SiteSetting::get('app_version', '1.0.0') }}
            </div>
        </div>
    </div>
</body>
</html>
