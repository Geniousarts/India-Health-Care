<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestMail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laravel Test Email',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '
                <h2>Email Working ✅</h2>
                <p>This is a test email sent from Laravel.</p>
            ',
        );
    }
}
