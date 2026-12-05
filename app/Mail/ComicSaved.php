<?php

namespace App\Mail;

use App\Models\Comic;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComicSaved extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Comic $comic, public bool $wasUpdated = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ($this->wasUpdated ? 'Comic updated: ' : 'New comic: ').$this->comic->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.comic-saved',
        );
    }
}
