<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;

class AdminContactReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public ContactMessage $contactMessage;
    public string $replySubject;
    public string $replyBody;

    /**
     * Create a new message instance.
     */
    public function __construct(ContactMessage $contactMessage, string $replySubject, string $replyBody)
    {
        $this->contactMessage = $contactMessage;
        $this->replySubject = $replySubject;
        $this->replyBody = $replyBody;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->replySubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.admin-contact-reply',
            with: [
                'recipientName' => $this->contactMessage->name,
                'replySubject' => $this->replySubject,
                'replyBody' => $this->replyBody,
                'originalMessage' => $this->contactMessage->message,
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
