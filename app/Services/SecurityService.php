<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class SecurityService
{
    public function captchaEnabled(): bool
    {
        return SiteSetting::get('security_captcha_enabled', '0') === '1';
    }

    public function twoFactorEnabled(): bool
    {
        return SiteSetting::get('security_2fa_enabled', '0') === '1';
    }

    public function honeypotEnabled(): bool
    {
        return SiteSetting::get('security_honeypot_enabled', '0') === '1';
    }

    public function ipBlockingEnabled(): bool
    {
        return SiteSetting::get('security_ip_blocking_enabled', '0') === '1';
    }

    public function macBindingEnabled(): bool
    {
        return SiteSetting::get('security_mac_binding_enabled', '0') === '1';
    }

    public function getBlockedIps(): array
    {
        $raw = SiteSetting::get('security_blocked_ips', '');
        if (empty($raw)) return [];
        return array_map('trim', explode("\n", $raw));
    }

    public function isIpBlocked(string $ip): bool
    {
        if (!$this->ipBlockingEnabled()) return false;
        $blocked = $this->getBlockedIps();
        return in_array($ip, $blocked, true);
    }

    /**
     * Generate a math CAPTCHA challenge and return the question.
     */
    public function generateCaptcha(): string
    {
        $num1 = rand(1, 20);
        $num2 = rand(1, 20);
        $ops = ['+', '-'];
        $op = $ops[array_rand($ops)];

        $answer = $op === '+' ? $num1 + $num2 : $num1 - $num2;

        Session::put('captcha_answer', $answer);
        Session::put('captcha_expires', now()->addMinutes(5)->timestamp);

        return "What is $num1 $op $num2?";
    }

    public function verifyCaptcha(string $userAnswer): bool
    {
        $expected = Session::get('captcha_answer');
        $expires = Session::get('captcha_expires');

        if (!$expected || !$expires || now()->timestamp > $expires) {
            return false;
        }

        Session::forget('captcha_answer');
        Session::forget('captcha_expires');

        return (int) $userAnswer === (int) $expected;
    }

    /**
     * Honeypot field name (randomized per session).
     */
    public function getHoneypotFieldName(): string
    {
        $name = Session::get('honeypot_field');
        if (!$name) {
            $name = 'hp_' . substr(md5(rand()), 0, 8);
            Session::put('honeypot_field', $name);
        }
        return $name;
    }

    public function checkHoneypot(array $data): bool
    {
        $field = Session::get('honeypot_field');
        if (!$field) return true; // no honeypot set up
        return empty($data[$field]); // must be empty (bots fill it)
    }

    /**
     * 2FA: generate and store a verification code.
     */
    public function generateTwoFactorCode(int $userId): string
    {
        $code = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
        session([
            '2fa_code_' . $userId => $code,
            '2fa_code_expires_' . $userId => time() + 600,
        ]);
        return $code;
    }

    public function verifyTwoFactorCode(int $userId, string $code): bool
    {
        $expected = session('2fa_code_' . $userId);
        $expires = session('2fa_code_expires_' . $userId);

        if (!$expected || !$expires || time() > $expires) {
            return false;
        }

        if (hash_equals((string) $expected, $code)) {
            session()->forget('2fa_code_' . $userId);
            session()->forget('2fa_code_expires_' . $userId);
            return true;
        }

        return false;
    }

    /**
     * Device fingerprint: generate a fingerprint from browser data.
     */
    public function generateFingerprint(array $data): string
    {
        $raw = ($data['user_agent'] ?? '') . '|' .
               ($data['accept_language'] ?? '') . '|' .
               ($data['accept_encoding'] ?? '') . '|' .
               ($data['screen_resolution'] ?? '');
        return 'fp_' . md5($raw);
    }

    public function getRegisteredFingerprints(int $userId): array
    {
        $raw = SiteSetting::get('device_fingerprints_user_' . $userId, '[]');
        return json_decode($raw, true) ?: [];
    }

    public function registerFingerprint(int $userId, string $fingerprint): void
    {
        $fingerprints = $this->getRegisteredFingerprints($userId);
        if (!in_array($fingerprint, $fingerprints, true)) {
            $fingerprints[] = $fingerprint;
            SiteSetting::set('device_fingerprints_user_' . $userId, json_encode($fingerprints), 'security', 'json');
        }
    }

    public function isFingerprintAllowed(int $userId, string $fingerprint): bool
    {
        if (!$this->macBindingEnabled()) return true;
        $fingerprints = $this->getRegisteredFingerprints($userId);
        if (empty($fingerprints)) return true; // first device auto-allowed
        return in_array($fingerprint, $fingerprints, true);
    }
}
