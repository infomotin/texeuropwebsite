<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserActivity;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    protected SecurityService $security;

    public function __construct(SecurityService $security)
    {
        $this->security = $security;
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // Generate CAPTCHA if enabled (honeypot is rendered by @honeypot blade directive)
        $captchaQuestion = null;
        if ($this->security->captchaEnabled()) {
            $captchaQuestion = $this->security->generateCaptcha();
        }

        return view('admin.login', compact('captchaQuestion'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check CAPTCHA (honeypot is handled by Spatie middleware)
        if ($this->security->captchaEnabled()) {
            $request->validate(['captcha' => 'required|string']);
            if (!$this->security->verifyCaptcha($request->input('captcha', ''))) {
                return back()->withErrors(['captcha' => 'Incorrect answer. Please try again.'])->onlyInput('email');
            }
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->isBanned()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been suspended by an administrator.',
                ]);
            }

            // Check device fingerprint (MAC binding)
            if ($this->security->macBindingEnabled()) {
                $fingerprint = $this->security->generateFingerprint([
                    'user_agent' => $request->userAgent(),
                    'accept_language' => $request->header('accept-language'),
                    'accept_encoding' => $request->header('accept-encoding'),
                    'screen_resolution' => $request->input('screen_resolution', ''),
                ]);

                if (!$this->security->isFingerprintAllowed($user->id, $fingerprint)) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'This device is not authorized. Please contact an administrator.',
                    ]);
                }

                $this->security->registerFingerprint($user->id, $fingerprint);
            }

            // Check 2FA
            if ($this->security->twoFactorEnabled()) {
                $code = $this->security->generateTwoFactorCode($user->id);

                // Log the code
                Log::channel('request_log')->info('2FA code for ' . $user->email . ': ' . $code);

                // Send OTP email
                try {
                    \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\LoginOtpMail($user, $code));
                } catch (\Exception $e) {
                    Log::warning("Failed to send 2FA login OTP email to {$user->email}: " . $e->getMessage());
                }

                // Store user ID in session for 2FA step
                session()->put('2fa_user_id', $user->id);
                session()->put('2fa_remember', $request->boolean('remember'));

                // Log the user out temporarily to require 2FA
                Auth::logout();

                return redirect()->route('admin.login.2fa')
                    ->with('success', 'A verification code has been sent to your email.');
            }

            $request->session()->regenerate();
            $user->update(['last_login_at' => now()]);
            UserActivity::log($user, 'login', 'auth', 'Logged in successfully');

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show 2FA verification form.
     */
    public function showTwoFactorForm()
    {
        if (!session()->has('2fa_user_id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.2fa-form');
    }

    /**
     * Verify 2FA code and complete login.
     */
    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('admin.login')->withErrors(['email' => 'Session expired. Please login again.']);
        }

        if (!$this->security->verifyTwoFactorCode($userId, $request->code)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'code' => 'Invalid or expired verification code.',
            ]);
        }

        // Log the user in
        Auth::loginUsingId($userId, session('2fa_remember', false));

        $user = Auth::user();
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        UserActivity::log($user, 'login', 'auth', 'Logged in successfully (2FA)');

        session()->forget(['2fa_user_id', '2fa_remember']);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            UserActivity::log($user, 'logout', 'auth', 'Logged out');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }
}
