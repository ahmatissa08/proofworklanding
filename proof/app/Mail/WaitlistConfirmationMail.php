<?php

namespace App\Mail;

use App\Models\WaitlistEntry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WaitlistConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WaitlistEntry $entry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "You're on the ProofWork waitlist 🎉",
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlView: 'emails.waitlist-confirmation',
            textView: 'emails.waitlist-confirmation-text',
        );
    }
}
