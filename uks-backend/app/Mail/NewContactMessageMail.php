<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;

class NewContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactMessage;

    public function __construct(ContactMessage $contactMessage)
    {
        $this->contactMessage = $contactMessage;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'New Contact Message: ' . $this->contactMessage->subject,
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.new_contact_message',
        );
    }

    public function attachments()
    {
        return [];
    }
}
