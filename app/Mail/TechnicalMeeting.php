<?php

namespace App\Mail;

use App\Models\GtrRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Undangan technical meeting GTR (blast manual, Sabtu 28 Nov 2026 · Gelora Mini Soccer Gerung). */
class TechnicalMeeting extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public GtrRegistration $registration)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Undangan Technical Meeting GTR 2026 — Hari Ini 17.00 WITA, Gelora Mini Soccer Gerung',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.technical-meeting',
        );
    }
}
