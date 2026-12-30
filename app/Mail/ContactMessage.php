<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessage extends Mailable
{
    public function __construct(
        public string $name,
        public string $email,
        public string $message,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->email, $this->name)],
            subject: "Pesan portofolio dari {$this->name}",
        );
    }

    public function content(): Content
    {
        // not "message": Laravel gives every mail view its own $message
        return new Content(text: 'mail.contact-message', with: ['body' => $this->message]);
    }
}
