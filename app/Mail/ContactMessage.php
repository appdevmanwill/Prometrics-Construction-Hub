<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Inquiry $inquiry,
        public string $type = 'Website Inquiry'
    )
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->inquiry->email],
            subject: 'PCH ' . $this->type . ': ' . ($this->inquiry->subject ?: 'New Website Message'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact-message',
            with: [
                'inquiry' => $this->inquiry,
                'type' => $this->type,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
