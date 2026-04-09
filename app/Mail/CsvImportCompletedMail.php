<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CsvImportCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public int $imported,
        public array $errors,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Importação de usuários concluída',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.csv-import-completed',
        );
    }
}
