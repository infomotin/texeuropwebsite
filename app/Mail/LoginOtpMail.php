<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $otpCode;

    public function __construct(User $user, string $code)
    {
        $this->user = $user;
        $this->otpCode = $code;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your One-Time Verification Code - TexEurop Group',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login_otp',
        );
    }
}
