<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    // 1. LÉPÉS: Létrehozunk egy publikus változót a kódnak
    public $code;

    /**
     * Create a new message instance.
     */
    // 2. LÉPÉS: Megmondjuk a konstruktornak, hogy fogadja be a kódot
    public function __construct($code)
    {
        $this->code = $code;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // 3. LÉPÉS: Beállítjuk a levél tárgyát (amit a user lát a Gmailben)
            subject: 'Regisztráció megerősítése - A kódod',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // 4. LÉPÉS: Megadjuk a pontos HTML sablont, amit csináltunk
            view: 'emails.verification',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return []; // Itt nem küldünk csatolmányt, úgyhogy marad üresen
    }
}
