<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeSubscriberMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailAddress;

    public function __construct(string $emailAddress)
    {
        $this->emailAddress = $emailAddress;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to TexEurop Newsletter!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome_subscriber',
        );
    }
}
