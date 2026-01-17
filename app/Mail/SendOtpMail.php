<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('admin@vegbowl.com', 'Vegbowl'),
            replyTo: [
                new Address('admin@vegbowl.com', 'Vegbowl')
            ],
            subject: 'OTP FOR REGISTRATION'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.otp',
            with: [
                'otp' => $this->otp
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
