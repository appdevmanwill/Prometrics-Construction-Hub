<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InquiryAutoReply extends Mailable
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
            subject: 'We received your ' . strtolower($this->type) . ' - Prometrics Construction Hub',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.inquiry-auto-reply',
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
