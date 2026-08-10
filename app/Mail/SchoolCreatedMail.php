<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SchoolCreatedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $schoolName;
    public $schoolEmail;
    public $schoolPassword;
    public $loginUrl;
    /**
     * Create a new message instance.
     */
    public function __construct($schoolName, $schoolEmail, $schoolPassword)
    {
        $this->schoolName = $schoolName;
        $this->schoolEmail = $schoolEmail;
        $this->schoolPassword = $schoolPassword;
        $this->loginUrl = url('/admin/login');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🏫 New School Created - ' . $this->schoolName,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.school-created',
            with: [
                'schoolName' => $this->schoolName,
                'schoolEmail' => $this->schoolEmail,
                'schoolPassword' => $this->schoolPassword,
                'loginUrl' => $this->loginUrl,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
