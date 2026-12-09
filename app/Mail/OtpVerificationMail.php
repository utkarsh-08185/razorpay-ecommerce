<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $purpose;
    public int $ttlMinutes;

    /**
     * Create a new message instance.
     */
    public function __construct(string $otp, string $purpose = 'registration_email', int $ttlMinutes = 5)
    {
        $this->otp = $otp;
        $this->purpose = $purpose;
        $this->ttlMinutes = $ttlMinutes;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match ($this->purpose) {
            'login_email', 'login' => 'Your NexaGlam secure login code',
            'contact_change_email' => 'Verify your new NexaGlam email address',
            default => 'Verify your NexaGlam account',
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-verification',
            with: [
                'otp' => $this->otp,
                'purpose' => $this->purpose,
                'ttlMinutes' => $this->ttlMinutes,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
