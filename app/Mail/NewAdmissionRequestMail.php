<?php

namespace App\Mail;

use App\Models\AdmissionRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewAdmissionRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $request;

    /**
     * Create a new message instance.
     */
    public function __construct(AdmissionRequest $request)
    {
        $this->request = $request;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Admission Request - ' . $this->request->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new-admission-request',
            with: [
                'name' => $this->request->name,
                'email' => $this->request->email,
                'gender' => $this->request->gender,
                'dob' => $this->request->dob,
                'address' => $this->request->address,
                'guardian_name' => $this->request->guardian_name,
                'guardian_contact' => $this->request->guardian_contact,
                'created_at' => $this->request->created_at,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
